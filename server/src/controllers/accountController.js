import { config } from '../config/env.js';
import { messages } from '../constants/messages.js';
import { User } from '../models/User.js';
import { ApiError } from '../utils/ApiError.js';
import { checkForm, email, gmail, isGmail, oneOf, phone, realPhone, text } from '../utils/checkForm.js';
import { hasDashboard, openDashboard } from '../utils/dashboard.js';
import { readLanguage, sendSignedIn, sendWelcome } from '../utils/emails.js';
import { checkPassword, hashPassword, isPasswordCorrect } from '../utils/password.js';
import { changePassword, sendResetLink } from '../utils/passwordReset.js';
import { endSession, findSignedInUser, startSession } from '../utils/session.js';

/* GET /api/account: who is signed in. user is null when nobody is */
export async function getAccount(request, response) {
    const user = await findSignedInUser(request);
    response.json({ user: user && user.toPublic() });
}

/* POST /api/account/sign-up */
export async function signUp(request, response) {
    const { role } = checkForm(request.body, { role: oneOf(['student', 'teacher']) });
    const isTeacher = role === 'teacher';

    const form = checkForm(request.body, {
        name: text(3, 60),
        email: gmail,
        phone: realPhone,
        ...(isTeacher && { subject: text(1, 40), experience: text(1, 40) }),
    });

    const passwordError = checkPassword(request.body.password);
    if (passwordError) {
        throw new ApiError(400, messages.wrongFields, { password: passwordError });
    }

    await checkNotUsed(form);

    const user = await saveUser({
        ...form,
        role,
        status: isTeacher ? 'pending' : 'active',
        passwordHash: await hashPassword(request.body.password),
    });

    if (isTeacher && hasDashboard) await applyAsTeacher(user);

    startSession(response, user, true);
    sendWelcome(request, user);
    response.status(201).json({ user: user.toPublic() });
}

/* POST /api/account/sign-in  { login: email or phone, password, isRemembered } */
export async function signIn(request, response) {
    const login = String(request.body?.login ?? '').trim();
    const field = login.includes('@') ? 'email' : 'phone';
    const { value } = field === 'email' ? email(login) : phone(login);

    const user = value ? await User.findOne({ [field]: value }).select('+passwordHash') : null;
    const isCorrect = await isPasswordCorrect(request.body?.password, user?.passwordHash);

    if (!isCorrect) {
        if (field === 'email' && !isGmail(login)) {
            throw new ApiError(400, messages.wrongFields, { login: messages.gmail });
        }
        throw new ApiError(401, messages.wrongLogin, { password: messages.wrongLogin });
    }
    // An old account. The team keeps its own addresses
    if (user.role !== 'admin' && !isGmail(user.email)) {
        throw new ApiError(403, messages.gmailOnly, { login: messages.gmailOnly });
    }

    startSession(response, user, request.body.isRemembered === true);
    sendSignedIn(request, user);
    response.json({ user: user.toPublic() });
}

/* POST /api/account/forgot-password  { email }: sends a link to choose a new password.
   The answer is the same without such an account */
export async function forgotPassword(request, response) {
    const form = checkForm(request.body, { email: gmail });
    await sendResetLink(form.email, readLanguage(request));
    response.json({});
}

/* POST /api/account/reset-password  { secret, password }: secret is the end of the link in the email */
export async function resetPassword(request, response) {
    const passwordError = checkPassword(request.body?.password);
    if (passwordError) throw new ApiError(400, messages.wrongFields, { password: passwordError });

    const user = await changePassword(request.body.secret, request.body.password);
    if (!user) throw new ApiError(410, messages.oldLink);

    startSession(response, user, false);
    sendSignedIn(request, user);
    response.json({ user: user.toPublic() });
}

/* POST /api/account/sign-out */
export function signOut(request, response) {
    endSession(response);
    response.json({ user: null });
}

/* POST /api/account/dashboard: { status, reason, address }, see utils/dashboard.js.
   The visitor goes to the address and is signed in there */
export async function getDashboard(request, response) {
    const { user } = request;
    response.set('Cache-Control', 'no-store');

    if (user.role === 'admin' && hasDashboard) {
        return response.json({ status: 'active', reason: '', address: `${config.eduexUrl}/ppi-admin` });
    }
    if (user.role === 'admin' || !hasDashboard) {
        return response.json({ status: user.status, reason: '', address: null });
    }
    response.json(await openDashboard(user));
}

/* The admin sees the application in EduEx. When EduEx does not answer, the account is there and the
   application goes out when the teacher opens /dashboard */
async function applyAsTeacher(user) {
    try {
        await openDashboard(user);
    } catch (error) {
        if (error.status === 503) return;
        await user.deleteOne(); // the email is used in EduEx: choose another one
        throw error;
    }
}

/* One email and one phone number can have only one account */
async function checkNotUsed(form) {
    const [sameEmail, samePhone] = await Promise.all([
        User.exists({ email: form.email }),
        User.exists({ phone: form.phone }),
    ]);
    const errors = {
        ...(sameEmail && { email: messages.emailUsed }),
        ...(samePhone && { phone: messages.phoneUsed }),
    };

    if (sameEmail || samePhone) {
        throw new ApiError(409, messages.wrongFields, errors);
    }
}

/* Two people can send the same email at the same moment: then the database says no */
async function saveUser(fields) {
    try {
        return await User.create(fields);
    } catch (error) {
        if (error.code !== 11000) throw error;

        const field = Object.keys(error.keyPattern)[0];
        throw new ApiError(409, messages.wrongFields, { [field]: messages[`${field}Used`] });
    }
}
