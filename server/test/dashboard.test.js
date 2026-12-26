import assert from 'node:assert/strict';
import { createServer } from 'node:http';
import { after, test } from 'node:test';
import mongoose from 'mongoose';
import { startServer } from './helpers/startServer.js';

/* Students and teachers sign in here and go on to their dashboard in EduEx. This small server answers in its place */
const KEY = 'only-for-the-tests-0123456789abcdef';
const both = (text) => ({ bn: text, en: text });
const eduex = { isWorking: true, accounts: {}, asked: [], emails: [] };
const content = {
    courseCategories: [{ id: 'design', icon: 'fa-solid fa-pen', name: both('Graphic Design') }],
    blogCategories: [],
    courses: [{ id: 26, title: 'Logo Design', category: 'design', type: 'live', price: 700, oldPrice: 900 }],
    mentors: [{ id: 'm', name: both('M') }],
    posts: [{ id: 'p', category: 'x', author: 'm', courseId: 26 }],
};
const eduexServer = createServer(async (request, response) => {
    const answer = (status, data) => response.writeHead(status).end(JSON.stringify(data));
    if (request.url === '/api/site-content') return answer(200, content);
    if (!eduex.isWorking) return answer(500, {});
    if (request.headers['x-dashboard-key'] !== KEY) return answer(401, {});

    const chunks = [];
    for await (const chunk of request) chunks.push(chunk);
    const body = JSON.parse(Buffer.concat(chunks));
    if (request.url === '/api/site/mail/reset-password') return answer(200, eduex.emails.push(body) && {});
    const id = request.url.split('/').at(-1);
    eduex.asked.push(body);

    if (!eduex.accounts[id] && !body.isNew) return answer(404, {});
    if (body.email === 'used.email@gmail.com') return answer(409, {});
    eduex.accounts[id] ??= { status: body.role === 'teacher' ? 'pending' : 'active', reason: '' };
    const { status } = eduex.accounts[id];
    return answer(200, { ...eduex.accounts[id], address: status === 'active' ? `https://dashboard.test/${id}` : null });
}).listen(0, '127.0.0.1');
await new Promise((resolve) => eduexServer.once('listening', resolve));
after(() => eduexServer.close());

process.env.EDUEX_URL = `http://127.0.0.1:${eduexServer.address().port}`;
process.env.DASHBOARD_KEY = KEY;
const { openBrowser } = await startServer('projuktir-pathshala-test-dashboard');

let phone = 1711223300;
const account = (role, email) => ({
    role,
    name: `Test ${role}`,
    email,
    phone: `0${(phone += 1)}`,
    password: 'test-password',
    ...(role === 'teacher' && { subject: 'design', experience: '1 – 3 years' }),
});

test('a student goes on to the dashboard, with the courses that are paid', async () => {
    assert.equal((await openBrowser()('POST', '/account/dashboard')).status, 401);

    const student = openBrowser();
    const { data } = await student('POST', '/account/sign-up', account('student', 'student.one@gmail.com'));
    assert.equal(data.user.status, 'active');
    const order = (number, status, courseId) => ({
        number, status, user: data.user.id, name: 'x', phone: 'x', email: 'x', total: 0,
        items: [{ courseId, title: 'x', mode: 'online', price: 0 }],
    });
    await mongoose.models.Order.create([order('1', 'confirmed', 26), order('2', 'pending', 3), order('3', 'confirmed', 26)]);

    const answer = await student('POST', '/account/dashboard');
    assert.equal(answer.data.address, `https://dashboard.test/${data.user.id}`);
    const { password, passwordHash, ...sent } = eduex.asked.at(-1);
    assert.equal(password ?? passwordHash, undefined);
    assert.deepEqual([sent.role, sent.isNew, sent.courses], ['student', true, [26]]);
    await student('POST', '/account/dashboard');
    assert.equal(eduex.asked.at(-1).isNew, false);
});

test('a teacher waits until the admin approves', async () => {
    const teacher = openBrowser();
    const { data } = await teacher('POST', '/account/sign-up', account('teacher', 'teacher.one@gmail.com'));
    assert.equal(data.user.status, 'pending');
    assert.equal(eduex.asked.at(-1).subject, 'Graphic Design');
    assert.deepEqual((await teacher('POST', '/account/dashboard')).data, { status: 'pending', reason: '', address: null });

    eduex.accounts[data.user.id].status = 'active';
    assert.ok((await teacher('POST', '/account/dashboard')).data.address);
    assert.equal((await teacher('GET', '/account')).data.user.status, 'active');

    delete eduex.accounts[data.user.id]; // the admin deleted it
    assert.equal((await teacher('POST', '/account/dashboard')).data.status, 'rejected');
});

test('an email of the dashboard can not be taken over', async () => {
    const teacher = await openBrowser()('POST', '/account/sign-up', account('teacher', 'used.email@gmail.com'));
    assert.equal(teacher.status, 409);
    assert.ok(teacher.data.fields.email);
    assert.equal(await mongoose.models.User.countDocuments({ email: 'used.email@gmail.com' }), 0);

    const student = openBrowser();
    assert.equal((await student('POST', '/account/sign-up', account('student', 'used.email@gmail.com'))).status, 201);
    assert.equal((await student('POST', '/account/dashboard')).status, 409); // still has the website
});

test('an application is sent later when the dashboard was off', async () => {
    const late = openBrowser();
    eduex.isWorking = false;
    const { status, data } = await late('POST', '/account/sign-up', account('teacher', 'late.teacher@gmail.com'));
    assert.equal(status, 201);
    assert.equal((await late('POST', '/account/dashboard')).status, 503);
    eduex.isWorking = true;
    assert.equal((await late('POST', '/account/dashboard')).data.status, 'pending');
    assert.ok(eduex.accounts[data.user.id]);
});

test('a forgotten password: a link by email, once and only for an hour', async () => {
    const send = openBrowser();
    const old = openBrowser();
    const email = 'forgot@gmail.com';
    await old('POST', '/account/sign-up', account('student', email));
    const askLink = async (address = email) => {
        const { status, data } = await send('POST', '/account/forgot-password', { email: address, language: 'bn' });
        return { status, data, secret: eduex.emails.at(-1)?.link.split('#')[1] };
    };
    const change = (secret, password = 'new-password') => send('POST', '/account/reset-password', { secret, password });
    const canSignIn = async (password) =>
        (await openBrowser()('POST', '/account/sign-in', { login: email, password })).status === 200;

    // The same answer without an account, and no email
    const unknown = await askLink('nobody@gmail.com');
    const first = await askLink(' FORGOT@gmail.com ');
    assert.deepEqual([unknown.status, unknown.data], [first.status, first.data]);
    assert.equal(eduex.emails.length, 1);
    assert.equal(eduex.emails[0].email, email);
    assert.equal(eduex.emails[0].language, 'bn');
    assert.match(eduex.emails[0].link, /^https?:\/\/[^/]+\/sign-in\?mode=reset#[\w-]{43}$/);
    const saved = await mongoose.models.User.findOne({ email }).select('+resetHash').lean();
    assert.ok(!JSON.stringify(saved).includes(first.secret)); // only its hash is in the database

    // Only the newest link, and only with a good password
    const { secret } = await askLink();
    assert.equal((await change(first.secret)).status, 410);
    assert.equal((await change(secret, 'short')).status, 400);
    for (const wrong of [undefined, null, '', { $ne: null }, 'x'.repeat(43)]) {
        assert.equal((await change(wrong)).status, 410);
    }
    assert.ok(await canSignIn('test-password'));

    await new Promise((resolve) => setTimeout(resolve, 1100)); // a cookie knows only whole seconds
    const changed = await change(secret);
    assert.equal(changed.status, 200);
    assert.equal((await send('GET', '/account')).data.user.email, email); // signed in
    assert.equal((await old('GET', '/account')).data.user, null); // everybody else is signed out
    assert.ok(await canSignIn('new-password'));
    assert.ok(!(await canSignIn('test-password')));
    assert.equal((await change(secret)).status, 410); // used

    const late = await askLink();
    await mongoose.models.User.updateOne({ email }, { resetUntil: new Date(Date.now() - 1000) });
    assert.equal((await change(late.secret)).status, 410);
});

test('a visitor hears it when the email can not be sent', async () => {
    eduex.isWorking = false;
    const { status } = await openBrowser()('POST', '/account/forgot-password', { email: 'forgot@gmail.com' });
    eduex.isWorking = true;
    assert.equal(status, 503);
});
