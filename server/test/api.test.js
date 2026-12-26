import assert from 'node:assert/strict';
import { test } from 'node:test';
import mongoose from 'mongoose';
import { fillDatabase } from '../src/seed/fillDatabase.js';
import { startServer } from './helpers/startServer.js';

/* Tests of the API of the website */
const { address, openBrowser } = await startServer('projuktir-pathshala-test');

const student = {
    role: 'student',
    name: 'Test Student',
    email: 'Student.One@Gmail.com',
    phone: '+880 1711-223344',
    password: 'test-password',
};

test('content has everything the pages show', async () => {
    const { status, data } = await openBrowser()('GET', '/content');
    const { sections, places, ...lists } = data;

    assert.equal(status, 200);
    assert.equal(sections.footer.linkColumns.length, 2);
    assert.deepEqual(places, { hidden: [], hiddenLinks: [], seo: {} });
    assert.deepEqual(
        Object.entries(lists).map(([name, list]) => [name, list.length]),
        [
            ['courses', 20],
            ['posts', 9],
            ['mentors', 4],
            ['reviews', 18],
            ['stories', 12],
            ['offers', 14],
            ['seminars', 6],
        ]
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
    assert.equal(signUp.data.user.email, 'student.one@gmail.com');
    assert.equal(signUp.data.user.phone, '01711223344');
    assert.equal(JSON.stringify(signUp.data).includes('password'), false);
    assert.match(signUp.headers.getSetCookie()[0], /HttpOnly; SameSite=Lax/);
    assert.equal((await send('GET', '/account')).data.user.name, 'Test Student');

    await send('POST', '/account/sign-out');
    assert.equal((await send('GET', '/account')).data.user, null);

    const { password } = student;
    for (const login of ['student.one@gmail.com', '01711223344', '০১৭১১-২২৩৩৪৪']) {
        assert.equal((await send('POST', '/account/sign-in', { login, password })).status, 200);
    }
});

test('the password is saved only as a hash', async () => {
    const user = await mongoose.models.User.findOne({ phone: '01711223344' }).select('+passwordHash');
    assert.match(user.passwordHash, /^\$2[aby]\$12\$/);
});

test('a wrong password and an unknown email give the same answer', async () => {
    const send = openBrowser();
    const wrong = await send('POST', '/account/sign-in', {
        login: 'student.one@gmail.com',
        password: 'wrong-one',
    });
    const unknown = await send('POST', '/account/sign-in', {
        login: 'nobody@gmail.com',
        password: 'wrong-one',
    });

    assert.equal(wrong.status, 401);
    assert.deepEqual(wrong.data, unknown.data);
});

test('database commands in place of a text do not work', async () => {
    const send = openBrowser();
    const signIn = await send('POST', '/account/sign-in', { login: { $ne: '' }, password: { $ne: '' } });
    assert.equal(signIn.status, 401);

    const message = await send('POST', '/messages', { name: { $gt: '' }, phone: ['01711223344'] });
    assert.equal(message.status, 400);
});

test('one email and one phone number have one account', async () => {
    const same = await openBrowser()('POST', '/account/sign-up', student);
    assert.equal(same.status, 409);
    assert.deepEqual(Object.keys(same.data.fields), ['email', 'phone']);
});

test('two sign ups at the same moment make one account', async () => {
    const person = { ...student, email: 'twice.person@gmail.com', phone: '01722334455' };
    const answers = await Promise.all([1, 2].map(() => openBrowser()('POST', '/account/sign-up', person)));
    assert.deepEqual(answers.map((answer) => answer.status).sort(), [201, 409]);
});

test('nobody can make an admin account', async () => {
    const person = { ...student, email: 'admin.person@gmail.com', phone: '01733445566' };
    assert.equal((await openBrowser()('POST', '/account/sign-up', { ...person, role: 'admin' })).status, 400);

    const tricky = await openBrowser()('POST', '/account/sign-up', { ...person, status: 'x', isAdmin: true });
    assert.equal(tricky.data.user.role, 'student');
});

test('a teacher waits for our team', async () => {
    const teacher = { ...student, role: 'teacher', email: 'teacher.one@gmail.com', phone: '01744556677' };
    const wrong = await openBrowser()('POST', '/account/sign-up', teacher);
    assert.deepEqual(Object.keys(wrong.data.fields), ['subject', 'experience']);

    const right = { ...teacher, subject: 'design', experience: '1 – 3 years' };
    const { data } = await openBrowser()('POST', '/account/sign-up', right);
    assert.equal(data.user.status, 'pending');
});

test('a false account cookie does not work', async () => {
    const response = await fetch(`${address}/api/account`, {
        headers: { Cookie: 'account=abc.def.ghi' },
    });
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
    const form = {
        name: 'Rahim',
        phone: '০১৭৩৩৬৬২৪৩৫',
        email: '',
        subject: 'Free seminar',
        message: 'Hello there',
    };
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
    const sitemap = await (await fetch(`${address}/sitemap.xml`)).text();
    assert.equal(sitemap.match(/\/seminars\//g).length, 6);
    assert.match(await (await fetch(`${address}/robots.txt`)).text(), /Sitemap: https?:.*\/sitemap\.xml/);
});

test('unknown addresses and wrong JSON give a clean answer', async () => {
    assert.equal((await openBrowser()('GET', '/nothing')).status, 404);

    const response = await fetch(`${address}/api/messages`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: '{wrong',
    });
    assert.equal(response.status, 400);
});

test('without the database the API answers 503', async () => {
    await mongoose.disconnect();
    try {
        const response = await fetch(`${address}/api/content`);
        assert.equal(response.status, 503);
        assert.equal(response.headers.get('retry-after'), '60');
        assert.ok((await response.json()).message.bn);
    } finally {
        const { connectDatabase } = await import('../src/config/database.js');
        await connectDatabase();
    }
    assert.equal((await fetch(`${address}/api/content`)).status, 200);
});

test('an account needs a real Gmail address and mobile number', async () => {
    const { checkForm, gmail, realPhone } = await import('../src/utils/checkForm.js');
    const isGood = (rule, value) => {
        try {
            return Boolean(checkForm({ value }, { value: rule }).value);
        } catch {
            return false;
        }
    };
    for (const good of ['rahim.uddin@gmail.com', ' Rahim2026@Gmail.com ', 'r.a.h.i.m.u@gmail.com']) {
        assert.ok(isGood(gmail, good), good);
    }
    const fake = ['a@mailinator.com', 'rahim@yahoo.com', 'rahimuddin@gmail.co', 'rahimuddin@gmail.com.bd', 'short@gmail.com'];
    fake.push('rahim..uddin@gmail.com', '.rahimuddin@gmail.com', 'rahimuddin.@gmail.com', 'rahimuddin+1@gmail.com', `${'a'.repeat(31)}@gmail.com`);
    for (const wrong of fake) assert.ok(!isGood(gmail, wrong), wrong);

    for (const good of ['01733662435', '+8801733662435', '০১৭৩৩-৬৬২৪৩৫']) assert.ok(isGood(realPhone, good), good);
    for (const wrong of ['01711111111', '01700000000', '01712345678', '01987654321', '01233662435', '0173366243']) {
        assert.ok(!isGood(realPhone, wrong), wrong);
    }

    // An old account with another address does not get in, also not by its phone number
    const { User } = mongoose.models;
    const old = { ...student, email: 'old.student@gmail.com', phone: '01755667788' };
    assert.equal((await openBrowser()('POST', '/account/sign-up', old)).status, 201);
    await User.updateOne({ email: old.email }, { email: 'old@mailinator.com' });
    for (const login of ['old@mailinator.com', old.phone]) {
        const signIn = await openBrowser()('POST', '/account/sign-in', { login, password: old.password });
        assert.equal(signIn.status, 403, login);
    }
    const unknown = await openBrowser()('POST', '/account/sign-in', { login: 'x@yahoo.com', password: 'whatever' });
    assert.equal(unknown.status, 400);
    await User.updateOne({ email: 'old@mailinator.com' }, { role: 'admin' }); // the team
    const team = await openBrowser()('POST', '/account/sign-in', { login: 'old@mailinator.com', password: old.password });
    assert.equal(team.status, 200);
});
