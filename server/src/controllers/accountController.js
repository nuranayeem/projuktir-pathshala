import { config } from '../config/env.js';
import { messages } from '../constants/messages.js';
import { User } from '../models/User.js';
import { ApiError } from '../utils/ApiError.js';
import { checkForm, email, oneOf, phone, realEmail, realPhone, text } from '../utils/checkForm.js';
import { askDashboard, hasDashboard, openDashboard } from '../utils/dashboard.js';
import { confirmEmail, sendEmailCheck } from '../utils/emailCheck.js';
import { readLanguage, sendSignedIn, sendWelcome } from '../utils/emails.js';
import { oneAtATime } from '../utils/oneAtATime.js';
import { BCRYPT, checkPassword, hashPassword, isPasswordCorrect } from '../utils/password.js';
import { changePassword, sendResetLink } from '../utils/passwordReset.js';
import { endSession, findSignedInUser, startSession } from '../utils/session.js';

/* GET /api/account: who is signed in. user is null when nobody is */
export async function getAccount(request, response) {
    const user = await findSignedInUser(request);
    response.json({ user: user && user.toPublic() });
}

/* GET /api/account/photo: { photo }, the address of the picture in the dashboard, or null. The header asks for it
   after the page is there, so a slow dashboard keeps nobody waiting */
export async function getPhoto(request, response) {
    const { user } = request;
    response.set('Cache-Control', 'no-store');
    if (!hasDashboard || user.role === 'admin') return response.json({ photo: null });
    const { photo } = await askDashboard(`/api/site/accounts/${user.id}/photo`, {});
    response.json({ photo: photo ?? null });
}

/* POST /api/account/sign-up */
export async function signUp(request, response) {
    const { role } = checkForm(request.body, { role: oneOf(['student', 'teacher']) });
    const isTeacher = role === 'teacher';

    const form = checkForm(request.body, {
        name: text(3, 60),
        email: realEmail,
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
        mustVerifyEmail: isTeacher && hasDashboard, // EduEx sends the emails
        passwordHash: await hashPassword(request.body.password),
    });

    if (hasDashboard) await addToDashboard(user);

    startSession(response, user, true);
    if (user.mustVerifyEmail) {
        // The page after this one has a button to send it again
        sendEmailCheck(user, readLanguage(request)).catch((error) => console.error('The link was not sent:', error.message));
    } else {
        sendWelcome(request, user);
    }
    response.status(201).json({ user: user.toPublic() });
}

/* POST /api/account/sign-in  { login: email or phone, password, isRemembered }
   Gives { user }, or { user: null, address } for a teacher who only has an account in EduEx: the browser goes there */
export async function signIn(request, response) {
    const login = String(request.body?.login ?? '').trim();
    const field = login.includes('@') ? 'email' : 'phone';
    const { value } = field === 'email' ? email(login) : phone(login);

    const user = value ? await User.findOne({ [field]: value }).select('+passwordHash') : null;
    const isCorrect = await isPasswordCorrect(request.body?.password, user?.passwordHash);

    if (!isCorrect) {
        const added = field === 'email' && value && !user && (await signInToDashboard(request, value));
        if (added?.user) startSession(response, added.user, request.body.isRemembered === true);
        if (added) return response.set('Cache-Control', 'no-store').json({ ...added, user: added.user?.toPublic() ?? null });
        throw new ApiError(401, messages.wrongLogin, { password: messages.wrongLogin });
    }

    startSession(response, user, request.body.isRemembered === true);
    if (!user.mustVerifyEmail) sendSignedIn(request, user);
    response.json({ user: user.toPublic() });
}

/* POST /api/account/forgot-password  { email }: sends a link to choose a new password.
   The answer is the same without such an account */
export async function forgotPassword(request, response) {
    const form = checkForm(request.body, { email: realEmail });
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

/* POST /api/account/verify-email  { secret }: the end of the link in the email to a new teacher. Signs in too */
export async function verifyEmail(request, response) {
    const user = await confirmEmail(request.body?.secret);
    if (!user) throw new ApiError(410, messages.oldLink);

    startSession(response, user, false);
    sendWelcome(request, user);
    response.json({ user: user.toPublic() });
}

/* POST /api/account/verify-email/send  { email }: sends a new link. Another email address takes the place of the
   first one: somebody who made a mistake would never get the link */
export async function askVerifyEmail(request, response) {
    const { user } = request;
    if (!user.mustVerifyEmail) return response.json({ user: user.toPublic() });

    const form = checkForm(request.body, { email: realEmail });
    if (form.email !== user.email) {
        if (await User.exists({ email: form.email })) {
            throw new ApiError(409, messages.wrongFields, { email: messages.emailUsed });
        }
        user.email = form.email;
        await openDashboard(user); // 409 when somebody has it there. Saves the user
    }
    await sendEmailCheck(user, readLanguage(request));
    response.json({ user: user.toPublic() });
}

/* POST /api/account/from-dashboard: { user }. Who is signed in as a student in EduEx, but not here: signed in there
   at /ppi-admin, or the cookie from here is too old. Both have the same address, so the browser sends us the cookies
   of EduEx, and EduEx says who it is. user is null when it is nobody, or no student */
export async function signInFromDashboard(request, response) {
    response.set('Cache-Control', 'no-store');
    let user = await findSignedInUser(request);
    if (!user && hasDashboard && request.headers.cookie) {
        user = await oneAtATime(`from dashboard ${request.headers.cookie}`, () => findInDashboard(request.headers.cookie));
        if (user) startSession(response, user, false);
    }
    response.json({ user: user?.toPublic() ?? null });
}

async function findInDashboard(cookie) {
    const ask = (body) => askDashboard('/api/site/session', body, { Cookie: cookie });
    const { account, user } = await ask({});
    if (account) return User.findById(account);
    if (!user || !BCRYPT.test(user.passwordHash)) return null;
    return addStudent(user, user.passwordHash, async ({ id }) => (await ask({ account: id })).account === id);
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
    if (user.mustVerifyEmail) return response.json({ status: 'unverified', reason: '', address: null });
    if (user.role === 'admin' || !hasDashboard) {
        return response.json({ status: user.status, reason: '', address: null });
    }
    response.json(await openDashboard(user, request.body?.page));
}

/* The admin adds teachers and students in EduEx too. They have no account here, so EduEx checks the password.
   Never for who has one: an old password that EduEx still has would work again.
   A student gets an account here now: without one nobody can buy a course.
   Gives { user }, or { address } that signs them in there, or null when the password is wrong there too */
async function signInToDashboard(request, address) {
    const password = request.body?.password;
    if (!hasDashboard || typeof password !== 'string' || !password || password.length > 255) return null;

    const answer = await askDashboard('/api/site/sign-in', { email: address, password });
    if (answer.status === 'active') sendSignedIn(request, answer.user);
    const user = answer.status === 'active' && answer.user.role === 'student' && (await linkStudent(answer.user, address, password));
    if (user) return { user };
    return answer.address ? { address: answer.address } : null;
}

async function linkStudent(student, address, password) {
    return addStudent({ ...student, email: address }, await hashPassword(password), async ({ id }) => {
        const answer = await askDashboard('/api/site/sign-in', { email: address, password, account: id });
        return answer.status === 'active';
    });
}

/* The account here belongs to the user that EduEx has already. From now on the password is only here.
   link  tells EduEx the new account, and gives false when it says no
   Gives null when it did not work: the student still gets into the dashboard */
async function addStudent({ name, email: address, phone: number }, passwordHash, link) {
    const { value: mobile } = phone(String(number ?? ''));
    const isFree = mobile && !(await User.exists({ phone: mobile }));
    let user;
    try {
        user = await User.create({
            name,
            email: address.toLowerCase(),
            ...(isFree && { phone: mobile }), // the admin does not have to give one
            isInDashboard: true,
            passwordHash,
        });
        if (await link(user)) return user;
    } catch (error) {
        console.error('The student got no account on the website:', error.message);
    }
    await user?.deleteOne();
    return null;
}

/* The admin sees the new student, or the application of the teacher, in EduEx. When EduEx does not answer, the
   account is there and EduEx gets it when the visitor opens /dashboard */
async function addToDashboard(user) {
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
