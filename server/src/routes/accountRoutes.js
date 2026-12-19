import { Router } from 'express';
import { endSession, findSignedInUser, startSession } from '../middleware/account.js';
import { ApiError } from '../middleware/errors.js';
import { limit } from '../middleware/limit.js';
import { messages } from '../messages.js';
import { User } from '../models/User.js';
import { checkForm, email, oneOf, phone, text } from '../utils/checkForm.js';
import { checkPassword, hashPassword, isPasswordCorrect } from '../utils/password.js';

export const accountRoutes = Router();

/* GET /api/account: who is signed in. user is null when nobody is */
accountRoutes.get('/', async (request, response) => {
    const user = await findSignedInUser(request);
    response.json({ user: user && user.toPublic() });
});

/* POST /api/account/sign-up */
accountRoutes.post('/sign-up', limit(10, 60), async (request, response) => {
    const { role } = checkForm(request.body, { role: oneOf(['student', 'teacher']) });
    const isTeacher = role === 'teacher';

    const form = checkForm(request.body, {
        name: text(3, 60),
        email,
        phone,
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

    startSession(response, user, true);
    response.status(201).json({ user: user.toPublic() });
});

/* POST /api/account/sign-in  { login: email or phone, password, isRemembered } */
accountRoutes.post('/sign-in', limit(10, 15), async (request, response) => {
    const login = String(request.body?.login ?? '').trim();
    const field = login.includes('@') ? 'email' : 'phone';
    const { value } = field === 'email' ? email(login) : phone(login);

    const user = value ? await User.findOne({ [field]: value }).select('+passwordHash') : null;
    const isCorrect = await isPasswordCorrect(request.body?.password, user?.passwordHash);

    if (!isCorrect) {
        throw new ApiError(401, messages.wrongLogin, { password: messages.wrongLogin });
    }

    startSession(response, user, request.body.isRemembered === true);
    response.json({ user: user.toPublic() });
});

/* POST /api/account/sign-out */
accountRoutes.post('/sign-out', (request, response) => {
    endSession(response);
    response.json({ user: null });
});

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
