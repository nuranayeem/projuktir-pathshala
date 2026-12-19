import assert from 'node:assert/strict';
import { after, before, test } from 'node:test';
import mongoose from 'mongoose';

/* Tests of the API. They use their own database, which is emptied at the start and at the end. */
const TEST_DATABASE = 'projuktir-pathshala-test';
process.env.NODE_ENV = 'test';
process.env.MONGODB_URI = process.env.TEST_MONGODB_URI || `mongodb://127.0.0.1:27017/${TEST_DATABASE}`;
process.env.JWT_SECRET = 'only for the tests';

const { app } = await import('../src/app.js');
const { closeDatabase, connectDatabase } = await import('../src/config/database.js');
const { fillDatabase } = await import('../src/seed/fillDatabase.js');

let server;
let address;

async function emptyDatabase() {
    assert.equal(mongoose.connection.name, TEST_DATABASE); // never another database
    await Promise.all(Object.values(mongoose.models).map((model) => model.deleteMany({})));
}

before(async () => {
    await connectDatabase();
    await emptyDatabase();
    await fillDatabase();
    server = app.listen(0);
    await new Promise((resolve) => server.once('listening', resolve));
    address = `http://127.0.0.1:${server.address().port}/api`;
});

after(async () => {
    await new Promise((resolve) => server.close(resolve));
    await emptyDatabase();
    await closeDatabase();
});

/* A browser that remembers its cookies */
function openBrowser() {
    const cookies = new Map();

    return async function send(method, path, body) {
        const response = await fetch(address + path, {
            method,
            headers: {
                'Content-Type': 'application/json',
                Cookie: [...cookies].map(([name, value]) => `${name}=${value}`).join('; '),
            },
            body: body && JSON.stringify(body),
        });
        for (const cookie of response.headers.getSetCookie()) {
            const [name, value] = cookie.split(';')[0].split('=');
            cookies.set(name, value);
        }
        return { status: response.status, data: await response.json(), headers: response.headers };
    };
}

const student = {
    role: 'student',
    name: 'Test Student',
    email: 'Student@Example.com',
    phone: '+880 1711-111111',
    password: 'test-password',
};

test('content has everything the pages show', async () => {
    const { status, data } = await openBrowser()('GET', '/content');

    assert.equal(status, 200);
    assert.deepEqual(
        Object.entries(data).map(([name, list]) => [name, list.length]),
        [['courses', 20], ['posts', 9], ['mentors', 4], ['reviews', 18], ['stories', 12], ['offers', 14], ['seminars', 6]]
    );
    assert.equal(data.courses[2].id, 3);
    assert.equal('_id' in data.courses[2], false);
    assert.equal('order' in data.courses[2], false);
});

test('filling the database again changes nothing', async () => {
    const results = await fillDatabase();
    assert.ok(results.every((result) => !result.isEmpty));
});

test('sign up, sign out and sign in', async () => {
    const send = openBrowser();

    const signUp = await send('POST', '/account/sign-up', student);
    assert.equal(signUp.status, 201);
    assert.equal(signUp.data.user.email, 'student@example.com');
    assert.equal(signUp.data.user.phone, '01711111111');
    assert.equal(JSON.stringify(signUp.data).includes('password'), false);
    assert.match(signUp.headers.getSetCookie()[0], /HttpOnly; SameSite=Lax/);
    assert.equal((await send('GET', '/account')).data.user.name, 'Test Student');

    await send('POST', '/account/sign-out');
    assert.equal((await send('GET', '/account')).data.user, null);

    const { password } = student;
    for (const login of ['student@example.com', '01711111111', '০১৭১১-১১১১১১']) {
        assert.equal((await send('POST', '/account/sign-in', { login, password })).status, 200);
    }
});

test('the password is saved only as a hash', async () => {
    const user = await mongoose.models.User.findOne({ phone: '01711111111' }).select('+passwordHash');
    assert.match(user.passwordHash, /^\$2[aby]\$12\$/);
});

test('a wrong password and an unknown email give the same answer', async () => {
    const send = openBrowser();
    const wrong = await send('POST', '/account/sign-in', { login: 'student@example.com', password: 'wrong-one' });
    const unknown = await send('POST', '/account/sign-in', { login: 'nobody@example.com', password: 'wrong-one' });

    assert.equal(wrong.status, 401);
    assert.deepEqual(wrong.data, unknown.data);
});

test('database commands in place of a text do not work', async () => {
    const send = openBrowser();
    const signIn = await send('POST', '/account/sign-in', { login: { $ne: '' }, password: { $ne: '' } });
    assert.equal(signIn.status, 401);

    const message = await send('POST', '/messages', { name: { $gt: '' }, phone: ['01711111111'] });
    assert.equal(message.status, 400);
});

test('one email and one phone number have one account', async () => {
    const same = await openBrowser()('POST', '/account/sign-up', student);
    assert.equal(same.status, 409);
    assert.deepEqual(Object.keys(same.data.fields), ['email', 'phone']);
});

test('two sign ups at the same moment make one account', async () => {
    const person = { ...student, email: 'twice@example.com', phone: '01722222222' };
    const answers = await Promise.all([1, 2].map(() => openBrowser()('POST', '/account/sign-up', person)));
    assert.deepEqual(answers.map((answer) => answer.status).sort(), [201, 409]);
});

test('nobody can make an admin account', async () => {
    const person = { ...student, email: 'admin@example.com', phone: '01733333333' };
    assert.equal((await openBrowser()('POST', '/account/sign-up', { ...person, role: 'admin' })).status, 400);

    const tricky = await openBrowser()('POST', '/account/sign-up', { ...person, status: 'x', isAdmin: true });
    assert.equal(tricky.data.user.role, 'student');
});

test('a teacher waits for our team', async () => {
    const teacher = { ...student, role: 'teacher', email: 'teacher@example.com', phone: '01744444444' };
    const wrong = await openBrowser()('POST', '/account/sign-up', teacher);
    assert.deepEqual(Object.keys(wrong.data.fields), ['subject', 'experience']);

    const right = { ...teacher, subject: 'design', experience: '1 – 3 years' };
    const { data } = await openBrowser()('POST', '/account/sign-up', right);
    assert.equal(data.user.status, 'pending');
});

test('a false account cookie does not work', async () => {
    const response = await fetch(`${address}/account`, { headers: { Cookie: 'account=abc.def.ghi' } });
    assert.deepEqual(await response.json(), { user: null });
});

test('comments: write, like, and only the writer can delete', async () => {
    const writer = openBrowser();
    const other = openBrowser();
    const path = '/comments?post=ai-future';
    assert.equal((await writer('GET', path)).data.comments.length, 5);

    const written = await writer('POST', '/comments', {
        post: 'ai-future',
        name: 'Rahim',
        email: 'rahim@example.com',
        message: 'Good <b>post</b>',
    });
    assert.equal(written.status, 201);
    const { id } = written.data.comment;
    assert.equal(written.data.comment.isMine, true);

    const seen = (await other('GET', path)).data.comments.at(-1);
    assert.equal(seen.id, id);
    assert.equal(seen.isMine, false);
    assert.equal('email' in seen || 'visitor' in seen || 'likedBy' in seen, false);

    await other('PUT', `/comments/${id}/like`, { isLiked: true });
    const twice = await other('PUT', `/comments/${id}/like`, { isLiked: true });
    assert.equal(twice.data.comment.likes, 1);
    const back = await other('PUT', `/comments/${id}/like`, { isLiked: false });
    assert.equal(back.data.comment.likes, 0);

    assert.equal((await other('DELETE', `/comments/${id}`)).status, 404);
    assert.equal((await openBrowser()('DELETE', `/comments/${id}`)).status, 404);
    assert.equal((await writer('DELETE', `/comments/${id}`)).status, 200);
    assert.equal((await writer('GET', path)).data.comments.length, 5);
});

test('wrong comments are not saved', async () => {
    const send = openBrowser();
    const empty = await send('POST', '/comments', { post: 'ai-future', name: '', message: '' });
    assert.deepEqual(Object.keys(empty.data.fields), ['name', 'message']);

    const unknownPost = await send('POST', '/comments', { post: 'nothing', name: 'Rahim', message: 'Hello' });
    assert.equal(unknownPost.status, 404);
    assert.equal((await send('DELETE', '/comments/wrong-id')).status, 404);
});

test('contact messages and subscribers are saved', async () => {
    const send = openBrowser();
    const form = { name: 'Rahim', phone: '০১৭৩৩৬৬২৪৩৫', email: '', subject: 'Free seminar', message: 'Hello there' };
    assert.equal((await send('POST', '/messages', form)).status, 201);
    const saved = await mongoose.models.Message.findOne();
    assert.equal(saved.phone, '01733662435');

    for (const email of ['a@example.com', 'A@example.com']) {
        assert.equal((await send('POST', '/subscribers', { email })).status, 201);
    }
    assert.equal(await mongoose.models.Subscriber.countDocuments(), 1);
    assert.equal((await send('POST', '/subscribers', { email: 'wrong' })).status, 400);
});

test('seminar registrations are saved until the seminar starts', async () => {
    const send = openBrowser();
    const { Seminar, Registration } = mongoose.models;
    await Seminar.updateOne({ _id: 'web-development' }, { date: new Date(Date.now() + 60_000) });
    await Seminar.updateOne({ _id: 'video-editing' }, { date: new Date(Date.now() - 60_000) });

    const form = { seminar: 'web-development', name: 'Rahim', phone: '০১৭৩৩৬৬২৪৩৫', email: '' };
    assert.equal((await send('POST', '/registrations', form)).status, 201);
    assert.equal((await send('POST', '/registrations', { ...form, phone: '+8801733662435' })).status, 201);
    assert.equal(await Registration.countDocuments(), 1);

    const wrong = await send('POST', '/registrations', { ...form, name: '', phone: '123' });
    assert.deepEqual(Object.keys(wrong.data.fields), ['name', 'phone']);
    assert.equal((await send('POST', '/registrations', { ...form, seminar: 'video-editing' })).status, 409);
    assert.equal((await send('POST', '/registrations', { ...form, seminar: 'nothing' })).status, 404);
});

test('Google finds every seminar in the sitemap', async () => {
    const site = address.replace('/api', '');
    const sitemap = await (await fetch(`${site}/sitemap.xml`)).text();
    assert.equal(sitemap.match(/\/seminars\//g).length, 6);
    assert.match(await (await fetch(`${site}/robots.txt`)).text(), /Sitemap: https?:.*\/sitemap\.xml/);
});

test('unknown addresses and wrong JSON give a clean answer', async () => {
    assert.equal((await openBrowser()('GET', '/nothing')).status, 404);

    const response = await fetch(`${address}/messages`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: '{wrong',
    });
    assert.equal(response.status, 400);
});
