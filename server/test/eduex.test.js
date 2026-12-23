import assert from 'node:assert/strict';
import { createServer } from 'node:http';
import { after, test } from 'node:test';
import { startServer } from './helpers/startServer.js';

/* Tests with EduEx, the Laravel dashboard. This small server answers in its place */
const both = (text) => ({ bn: text, en: text });
const eduex = {
    isWorking: true,
    requests: 0,
    content: {
        courseCategories: [{ id: 'robotics', icon: 'fa-solid fa-robot', name: both('Robotics') }],
        blogCategories: [{ id: 'news', icon: 'fa-solid fa-newspaper', name: both('News') }],
        courses: [{ id: 3, title: 'Robots', category: 'robotics', type: 'video', price: 700, oldPrice: 900 }],
        mentors: [{ id: 'mentor-9', name: both('Mentor Nine') }],
        posts: [{ id: 'from-eduex', category: 'news', author: 'mentor-9', courseId: 3 }],
    },
};
const eduexServer = createServer((request, response) => {
    eduex.requests += 1;
    response.statusCode = eduex.isWorking ? 200 : 500;
    response.end(JSON.stringify(eduex.content));
}).listen(0, '127.0.0.1');
await new Promise((resolve) => eduexServer.once('listening', resolve));
after(() => eduexServer.close());

process.env.EDUEX_URL = `http://127.0.0.1:${eduexServer.address().port}/`;
process.env.DASHBOARD_KEY = 'only-for-the-tests-0123456789abcdef';
const { address, openBrowser } = await startServer('projuktir-pathshala-test-eduex');
const waitForNewContent = () => new Promise((resolve) => setTimeout(resolve, 5100));

test('without content from EduEx the API answers 503', async () => {
    eduex.isWorking = false;
    assert.equal((await openBrowser()('GET', '/content')).status, 503);
    eduex.isWorking = true;
});

test('the courses, posts, mentors and categories come from EduEx', async () => {
    const { status, data } = await openBrowser()('GET', '/content');

    assert.equal(status, 200);
    assert.deepEqual(data.courses, eduex.content.courses);
    assert.deepEqual(data.posts, eduex.content.posts);
    assert.deepEqual(data.mentors, eduex.content.mentors);
    assert.deepEqual(data.sections.courseCategories, eduex.content.courseCategories);
    assert.deepEqual(data.sections.blogCategories, eduex.content.blogCategories);
    assert.ok(data.sections.categoryDetails.some(({ id }) => id === 'robotics'));
});

test('nothing points to a course that EduEx does not have', async () => {
    const { reviews, stories, seminars } = (await openBrowser()('GET', '/content')).data;

    assert.ok(reviews.length > 0);
    for (const { courseId } of [...reviews, ...stories, ...seminars])
        assert.ok([3, undefined].includes(courseId));
});

test('a comment needs a post of EduEx', async () => {
    const send = openBrowser();
    const comment = { name: 'Test Student', message: 'A good post' };

    assert.equal((await send('POST', '/comments', { ...comment, post: 'from-eduex' })).status, 201);
    assert.equal((await send('POST', '/comments', { ...comment, post: 'ai-future' })).status, 404);
});

test('an order has the price of EduEx', async () => {
    const { readItems } = await import('../src/utils/prices.js');

    const [item] = await readItems([{ courseId: 3, mode: 'recorded' }]);
    assert.deepEqual([item.title, item.price, item.oldPrice], ['Robots', 700, 900]);
    await assert.rejects(readItems([{ courseId: 1, mode: 'recorded' }]), { status: 400 });
});

test('the sitemap has the pages of EduEx', async () => {
    const sitemap = await (await fetch(`${address}/sitemap.xml`)).text();
    assert.ok(sitemap.includes('/blog/from-eduex</loc>'));
    assert.ok(sitemap.includes('/mentors/mentor-9</loc>'));
    assert.equal(sitemap.includes('/courses/1</loc>'), false);
});

test('a change is on the website, and the last content stays when EduEx stops', async () => {
    const send = openBrowser();
    const getTitle = async () => (await send('GET', '/content')).data.courses[0].title;

    eduex.content.courses[0].title = 'New title';
    await waitForNewContent();
    const before = eduex.requests;
    assert.deepEqual(await Promise.all([getTitle(), getTitle(), getTitle()]), Array(3).fill('New title'));
    assert.equal(eduex.requests, before + 1);

    eduex.isWorking = false;
    await waitForNewContent();
    assert.equal(await getTitle(), 'New title');
});

test('EduEx changes the website with the secret key', async () => {
    const send = (method, path, key, body) =>
        fetch(`${address}/api/admin${path}`, {
            method,
            headers: { 'Content-Type': 'application/json', 'X-Dashboard-Key': key },
            body: body && JSON.stringify(body),
        });
    const key = process.env.DASHBOARD_KEY;

    assert.equal((await send('GET', '/sections/homeLinkText', 'wrong key')).status, 401);
    const content = { bn: 'হোম পেজ', en: 'Home page' };
    assert.equal((await send('PUT', '/sections/homeLinkText', key, { content })).status, 200);
    assert.deepEqual((await openBrowser()('GET', '/content')).data.sections.homeLinkText, content);

    const { fixedLists } = await (await send('GET', '/sections/aboutUs', key)).json();
    assert.deepEqual(fixedLists, ['photos', 'badges']);

    // A story of a course that is not in EduEx is not on the website
    const story = { title: both('Story'), image: '/images/logo.png' };
    assert.equal((await send('POST', '/stories', key, { ...story, courseId: 999 })).status, 201);
    assert.equal((await send('POST', '/stories', key, { ...story, courseId: 3 })).status, 201);
    const { stories } = (await openBrowser()('GET', '/content')).data;
    assert.ok(stories.some(({ courseId }) => courseId === 3));
    assert.ok(!stories.some(({ courseId }) => courseId === 999));
});
