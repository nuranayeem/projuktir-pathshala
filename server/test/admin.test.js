import assert from 'node:assert/strict';
import { test } from 'node:test';
import mongoose from 'mongoose';
import { catalog } from '../src/content/catalog.js';
import { checkContent } from '../src/content/checkContent.js';
import * as defaults from '../src/content/defaults.js';
import { layout, seoSections } from '../src/content/layout.js';
import { openApi } from '../src/docs/openapi.js';
import { startServer } from './helpers/startServer.js';

/* Tests of the API of the dashboard */
const { address, openBrowser } = await startServer('projuktir-pathshala-test-admin');
const admin = openBrowser();
const text = (value) => ({ bn: value, en: value });

const account = {
    role: 'student',
    name: 'Test Admin',
    email: 'admin.person@gmail.com',
    phone: '01711223344',
    password: 'test-password',
};

await admin('POST', '/account/sign-up', account);
await mongoose.models.User.updateOne({ email: account.email }, { role: 'admin' });

async function getSiteContent() {
    return (await openBrowser()('GET', '/content')).data;
}

test('only an admin can use it', async () => {
    const paths = ['/summary', '/sections', '/sections/hero', '/courses', '/messages', '/users', '/nothing'];
    const visitor = openBrowser();
    const student = openBrowser();
    await student('POST', '/account/sign-up', { ...account, email: 'another.one@gmail.com', phone: '01722334455' });

    for (const path of paths) {
        assert.equal((await visitor('GET', `/admin${path}`)).status, 401);
        assert.equal((await student('GET', `/admin${path}`)).status, 403);
    }
    assert.equal((await visitor('PUT', '/admin/sections/hero', { content: {} })).status, 401);
    assert.equal((await student('DELETE', '/admin/courses/1')).status, 403);
    assert.equal((await admin('GET', '/admin/summary')).data.students, 1);
    assert.equal((await admin('GET', '/admin/nothing')).status, 404);
});

test('every section is once in the menu of the dashboard and follows its own rules', async () => {
    const ids = catalog.flatMap((page) => page.sections.map((section) => section.id));
    assert.deepEqual([...ids].sort(), Object.keys(defaults).sort());

    for (const [id, content] of Object.entries(defaults)) {
        assert.deepEqual(checkContent(id, content, content), {}, id);
    }
});

test('every section is in the layout, with an SEO form for the pages', async () => {
    const parts = layout.flatMap((group) => group.parts.filter((part) => !part.list));
    assert.ok(parts.every((part) => part.name));
    const ids = new Set([...parts.map((part) => part.id), ...seoSections]);
    assert.deepEqual([...ids].sort(), Object.keys(defaults).sort());

    const { groups } = (await admin('GET', '/admin/layout')).data;
    assert.equal(groups[0].id, 'header');
    assert.equal(groups.at(-1).id, 'footer');
    assert.ok(groups.every((group) => group.status === 'live' && group.changedAt === null));

    for (const { id } of groups.filter((group) => group.hasSeo)) {
        const { data } = await admin('GET', `/admin/seo/${id}`);
        assert.ok(data.title.en, id);
    }
});

test('a page or section can be hidden, deleted and brought back', async () => {
    const save = (place, status) => admin('PUT', `/admin/layout/${place}`, { status });
    const getSitemap = async () => (await fetch(`${address}/sitemap.xml`)).text();
    assert.match(await getSitemap(), /\/blog\/ai-future</);

    assert.equal((await save('home.hero', 'hidden')).status, 200);
    assert.equal((await save('blog', 'deleted')).status, 200);
    const { places } = await getSiteContent();
    assert.deepEqual(places.hidden.sort(), ['blog', 'home.hero', 'home.latestBlog']);
    assert.deepEqual(places.hiddenLinks, ['/blog']);
    assert.doesNotMatch(await getSitemap(), /\/blog/);

    const { groups } = (await admin('GET', '/admin/layout')).data;
    const hero = groups.find(({ id }) => id === 'home').parts.find(({ id }) => id === 'hero');
    assert.equal(hero.status, 'hidden');
    assert.ok(hero.changedAt);

    await save('home.hero', 'live');
    await save('blog', 'live');
    assert.deepEqual((await getSiteContent()).places.hidden, []);

    for (const place of ['home', 'courses', 'signIn', 'header.logo', 'nothing', 'home.nothing']) {
        assert.equal((await save(place, 'hidden')).status, 404, place);
    }
    assert.equal((await save('blog', 'gone')).status, 400);
    assert.equal((await openBrowser()('PUT', '/admin/layout/blog', { status: 'hidden' })).status, 401);
});

test('the title, description and picture for Google', async () => {
    const seo = { title: text('About'), description: text('Who we are'), image: '/uploads/a.png' };
    assert.equal((await admin('PUT', '/admin/seo/about', seo)).status, 200);
    let content = await getSiteContent();
    assert.deepEqual(content.sections.aboutPage, { ...defaults.aboutPage, pageTitle: seo.title });
    assert.deepEqual(content.places.seo.about, { description: seo.description, image: seo.image });

    await admin('PUT', '/admin/seo/about', { title: seo.title, description: text(''), image: '' });
    assert.equal((await getSiteContent()).places.seo.about, undefined);

    assert.equal((await admin('PUT', '/admin/seo/home', { title: seo.title, description: text('') })).status, 400);
    await admin('PUT', '/admin/seo/home', seo);
    content = await getSiteContent();
    assert.deepEqual(content.sections.siteTitle, seo.title);
    assert.deepEqual(content.sections.siteDescription, seo.description);

    const wrong = [
        [{ ...seo, title: text('') }, 'title.bn'],
        [{ ...seo, title: 'one' }, 'title'],
        [{ ...seo, description: { bn: 'শুধু বাংলা', en: '' } }, 'description.en'],
        [{ ...seo, image: 'javascript:alert(1)' }, 'image'],
    ];
    for (const [body, field] of wrong) {
        const { status, data } = await admin('PUT', '/admin/seo/about', body);
        assert.equal(status, 400);
        assert.ok(field in data.fields, field);
    }
    assert.equal((await admin('GET', '/admin/seo/courseDetails')).status, 404);
    await mongoose.models.Section.deleteMany({});
    await mongoose.models.Place.deleteMany({});
});

test('every section can be opened and saved', async () => {
    for (const id of Object.keys(defaults)) {
        const { data } = await admin('GET', `/admin/sections/${id}`);
        const saved = await admin('PUT', `/admin/sections/${id}`, { content: data.content });
        assert.equal(saved.status, 200, id);
        assert.deepEqual((await admin('GET', `/admin/sections/${id}`)).data.content, data.content);
    }
    await mongoose.models.Section.deleteMany({});
});

test('a changed section is on the website, and the first content can come back', async () => {
    const { content } = (await admin('GET', '/admin/sections/hero')).data;
    const changed = { ...content, title: text('New title'), cards: content.cards.slice(0, 2) };
    assert.equal((await admin('PUT', '/admin/sections/hero', { content: changed })).status, 200);

    const { hero, faq } = (await getSiteContent()).sections;
    assert.equal(hero.title.en, 'New title');
    assert.equal(hero.cards.length, 2);
    assert.deepEqual(faq, defaults.faq);

    const { pages } = (await admin('GET', '/admin/sections')).data;
    const changedIds = pages.flatMap((page) => page.sections.filter((item) => item.changedAt));
    assert.deepEqual(
        changedIds.map((item) => item.id),
        ['hero']
    );

    await admin('DELETE', '/admin/sections/hero');
    assert.deepEqual((await getSiteContent()).sections.hero, defaults.hero);
});

test('a field that is new in the code is added to saved content', async () => {
    const { text: removed, ...old } = defaults.faq;
    await mongoose.models.Section.create({ _id: 'faq', content: old });
    assert.deepEqual((await getSiteContent()).sections.faq.text, removed);
    await admin('DELETE', '/admin/sections/faq');
});

test('wrong content can not break the website', async () => {
    const { faq, footer, hero, logo, mission, signInPage, aboutUs, tickerItems } = defaults;
    const wrong = [
        ['faq', undefined, 'content'],
        ['faq', 'text', 'content'],
        ['faq', { ...faq, title: 'one language' }, 'title'],
        ['faq', { ...faq, title: { bn: 'শুধু বাংলা' } }, 'title'],
        ['faq', { ...faq, items: [] }, 'items'],
        ['faq', { ...faq, items: [{ question: text('?') }] }, 'items.0.answer'],
        ['faq', { ...faq, html: 'x' }, 'html'],
        ['hero', { ...hero, typingWords: null }, 'typingWords'],
        ['hero', { ...hero, typingWords: { bn: [], en: ['Mentors'] } }, 'typingWords.bn'],
        ['tickerItems', [{ ...tickerItems[0], icon: '<script>' }], '0.icon'],
        ['logo', { ...logo, image: 'javascript:alert(1)' }, 'image'],
        ['footer', { ...footer, madeBy: { ...footer.madeBy, link: 'javascript:alert(1)' } }, 'madeBy.link'],
        ['mission', { ...mission, cards: [{ ...mission.cards[0], color: 'pink' }] }, 'cards.0.color'],
        ['signInPage', { ...signInPage, tabs: signInPage.tabs.slice(1) }, 'tabs'],
        ['aboutUs', { ...aboutUs, photos: aboutUs.photos.slice(1) }, 'photos'],
    ];
    for (const [id, content, field] of wrong) {
        const { status, data } = await admin('PUT', `/admin/sections/${id}`, { content });
        assert.equal(status, 400, `${id} ${field}`);
        assert.deepEqual(Object.keys(data.fields), [field]);
    }
    assert.equal((await admin('GET', '/admin/sections/toString')).status, 404);
    assert.equal(await mongoose.models.Section.countDocuments(), 0);
});

test('a new course category needs its details, and a used one can not go away', async () => {
    const { courseCategories, categoryDetails } = defaults;
    const save = (id, content) => admin('PUT', `/admin/sections/${id}`, { content });
    const withNew = [...courseCategories, { ...courseCategories[0], id: 'game' }];

    assert.equal((await save('courseCategories', withNew)).status, 409);
    const details = [...categoryDetails, { ...categoryDetails[0], id: 'game' }];
    assert.equal((await save('categoryDetails', details)).status, 200);
    assert.equal((await save('courseCategories', withNew)).status, 200);
    assert.equal((await admin('PUT', '/admin/courses/1', { category: 'game' })).status, 200);

    const without = await save('courseCategories', courseCategories);
    assert.deepEqual(Object.keys(without.data.fields), ['game']);
    assert.equal((await admin('DELETE', '/admin/sections/courseCategories')).status, 409);

    await admin('PUT', '/admin/courses/1', { category: courseCategories[0].id });
    await admin('DELETE', '/admin/sections/courseCategories');
    assert.equal((await admin('DELETE', '/admin/sections/categoryDetails')).status, 200);
});

test('courses: add, change, order and delete', async () => {
    const { items } = (await admin('GET', '/admin/courses')).data;
    const { id, order, addedOrder, ...fields } = items[0];

    const added = await admin('POST', '/admin/courses', { ...fields, title: 'Game Design' });
    assert.equal(added.status, 201);
    assert.equal(added.data.item.id, 21);
    assert.equal(added.data.item.order, 21);

    const details = { description: text('Own text') };
    const video = 'https://youtu.be/dQw4w9WgXcQ';
    const changed = await admin('PUT', '/admin/courses/21', { price: 500, details, video });
    assert.equal(changed.data.item.title, 'Game Design');
    const shown = (await getSiteContent()).courses.at(-1);
    assert.deepEqual([shown.price, shown.details, shown.video], [500, details, video]);

    await admin('PUT', '/admin/courses/21', { video: null });
    assert.equal('video' in (await getSiteContent()).courses.at(-1), false);

    const ids = [21, ...items.map((item) => item.id)];
    assert.equal((await admin('POST', '/admin/courses/order', { ids })).status, 200);
    assert.equal((await getSiteContent()).courses[0].id, 21);
    assert.equal((await admin('POST', '/admin/courses/order', { ids: [1, 2] })).status, 400);

    assert.equal((await admin('DELETE', '/admin/courses/21')).status, 200);
    assert.equal((await admin('GET', '/admin/courses/21')).status, 404);
    assert.equal((await admin('GET', '/admin/courses/abc')).status, 404);
});

test('a course can keep the number it has in EduEx', async () => {
    const { id, order, addedOrder, ...fields } = (await admin('GET', '/admin/courses/1')).data.item;

    assert.equal((await admin('POST', '/admin/courses', { ...fields, id: 40 })).data.item.id, 40);
    assert.equal((await admin('POST', '/admin/courses', { ...fields, id: 40 })).status, 409);
    for (const wrongId of [0, -1, 1.5, '41', null]) {
        assert.equal((await admin('POST', '/admin/courses', { ...fields, id: wrongId })).status, 400);
    }
    assert.equal((await admin('DELETE', '/admin/courses/40')).status, 200);
});

test('wrong items are not saved', async () => {
    const wrong = [
        ['PUT', '/courses/1', { price: 'free' }, 'price'],
        ['PUT', '/courses/1', { category: 'nothing' }, 'category'],
        ['PUT', '/courses/1', { title: null }, 'title'],
        ['PUT', '/courses/1', { image: 'javascript:alert(1)' }, 'image'],
        ['PUT', '/courses/1', { colour: 'red' }, 'colour'],
        ['PUT', '/courses/1', { $set: { price: 1 } }, '$set'],
        ['PUT', '/posts/ai-future', { author: 'nobody' }, 'author'],
        ['PUT', '/seminars/ai-automation', { courseId: 999 }, 'courseId'],
        ['PUT', '/seminars/ai-automation', { date: 'tomorrow' }, 'date'],
        ['POST', '/posts', { id: 'Wrong Id' }, 'id'],
    ];
    for (const [method, path, body, field] of wrong) {
        const { status, data } = await admin(method, `/admin${path}`, body);
        assert.equal(status, 400, field);
        assert.deepEqual(Object.keys(data.fields), [field]);
    }
    const used = await admin('POST', '/admin/posts', { id: 'ai-future' });
    assert.equal(used.status, 409);
});

test('what is used somewhere else can not be deleted', async () => {
    assert.equal((await admin('DELETE', '/admin/courses/1')).status, 409);
    assert.equal((await admin('DELETE', '/admin/mentors/hasan')).status, 409);

    const { Comment } = mongoose.models;
    assert.equal((await admin('DELETE', '/admin/posts/ai-future')).status, 200);
    assert.equal(await Comment.countDocuments({ post: 'ai-future' }), 0);
});

test('every list can be read, and every item can be saved as it is', async () => {
    for (const list of ['courses', 'posts', 'mentors', 'reviews', 'stories', 'offers', 'seminars']) {
        for (const item of (await admin('GET', `/admin/${list}`)).data.items) {
            const saved = await admin('PUT', `/admin/${list}/${item.id}`, item);
            assert.deepEqual([saved.status, saved.data.item], [200, item]);
        }
    }
});

test('pictures: upload, show and delete', async () => {
    const makeForm = (type, size = 10) => {
        const form = new FormData();
        form.append('file', new File([new Uint8Array(size)], '../ছবি.html', { type }));
        return form;
    };
    const { status, data } = await admin('POST', '/admin/media', makeForm('image/png'));
    const { id, url, name, kind } = data.item;
    assert.equal(status, 201);
    assert.match(url, /^\/uploads\/[0-9a-f]{24}\.png$/);
    assert.deepEqual([kind, name.includes('ছবি')], ['image', true]);

    const file = await fetch(address + url);
    assert.deepEqual([file.status, file.headers.get('content-type')], [200, 'image/png']);
    assert.equal(file.headers.get('x-content-type-options'), 'nosniff');

    await admin('PUT', '/admin/sections/logo', { content: { ...defaults.logo, image: url } });
    assert.equal((await admin('DELETE', `/admin/media/${id}`)).status, 409);
    await admin('DELETE', '/admin/sections/logo');
    assert.equal((await admin('DELETE', `/admin/media/${id}`)).status, 200);
    assert.equal((await fetch(address + url)).status, 404);

    assert.equal((await admin('POST', '/admin/media', makeForm('image/svg+xml'))).status, 400);
    assert.equal((await admin('POST', '/admin/media', makeForm('text/html'))).status, 400);
    assert.equal((await admin('POST', '/admin/media', makeForm('image/png', 6_000_000))).status, 413);
    assert.equal((await admin('POST', '/admin/media', new FormData())).status, 400);
    assert.equal((await openBrowser()('POST', '/admin/media', makeForm('image/png'))).status, 401);
    assert.equal((await admin('GET', '/admin/media')).data.total, 0);
});

test('messages, registrations, subscribers, comments and teachers', async () => {
    const visitor = openBrowser();
    const form = { name: 'Rahim', phone: '01733333333', subject: 'Seminar', message: 'Hello there' };
    await visitor('POST', '/messages', form);

    const { items } = (await admin('GET', '/admin/messages?isRead=false')).data;
    assert.deepEqual([items.length, items[0].name], [1, 'Rahim']);
    await admin('PUT', `/admin/messages/${items[0].id}`, { isRead: true });
    assert.equal((await admin('GET', '/admin/summary')).data.newMessages, 0);
    assert.equal((await admin('GET', '/admin/messages?isRead=wrong')).status, 400);
    assert.equal((await admin('DELETE', `/admin/messages/${items[0].id}`)).status, 200);

    await visitor('POST', '/subscribers', { email: 'reader@example.com' });
    assert.equal((await admin('GET', '/admin/subscribers')).data.items[0].email, 'reader@example.com');
    assert.equal((await admin('GET', '/admin/registrations?seminar=ai-automation')).data.total, 0);

    const comment = { post: 'remote-job', name: 'Karim', message: 'A question' };
    const { id } = (await visitor('POST', '/comments', comment)).data.comment;
    const answer = { mentor: 'hasan', message: 'An answer' };
    const reply = await admin('POST', `/admin/comments/${id}/reply`, answer);
    assert.equal(reply.data.item.replyTo, id);
    assert.equal((await admin('POST', `/admin/comments/${reply.data.item.id}/reply`, answer)).status, 404);
    const { comments } = (await visitor('GET', '/comments?post=remote-job')).data;
    assert.equal(comments.at(-1).mentor, 'hasan');
    await admin('DELETE', `/admin/comments/${id}`);
    assert.equal(
        (await visitor('GET', '/comments?post=remote-job')).data.comments.length,
        comments.length - 2
    );

    const teacher = {
        role: 'teacher',
        email: 'teacher.one@gmail.com',
        phone: '01744556677',
        subject: 'x',
        experience: 'x',
    };
    await openBrowser()('POST', '/account/sign-up', { ...account, ...teacher });
    const users = await admin('GET', '/admin/users?role=teacher&status=pending');
    assert.equal(JSON.stringify(users.data).includes('password'), false);
    const accepted = await admin('PUT', `/admin/users/${users.data.items[0].id}`, { status: 'active' });
    assert.equal(accepted.data.item.status, 'active');
});

test('only the dashboard may use the API from another website', async () => {
    const ask = (origin) =>
        fetch(`${address}/api/admin/courses/1`, { method: 'OPTIONS', headers: { origin } });

    const dashboard = await ask('http://dashboard.test');
    assert.equal(dashboard.status, 204);
    assert.equal(dashboard.headers.get('access-control-allow-origin'), 'http://dashboard.test');
    assert.equal(dashboard.headers.get('access-control-allow-credentials'), 'true');
    assert.equal((await ask('http://other.test')).headers.get('access-control-allow-origin'), null);
});

test('the API page has every address of the dashboard', async () => {
    const { adminRoutes } = await import('../src/routes/adminRoutes.js');
    const toText = (method, path) => `${method} ${path}`;
    const described = Object.entries(openApi.paths)
        .filter(([path]) => path.startsWith('/admin'))
        .flatMap(([path, methods]) => Object.keys(methods).map((method) => toText(method, path)));

    const lists = ['courses', 'posts', 'mentors', 'reviews', 'stories', 'offers', 'seminars'];
    const real = adminRoutes.stack
        .filter((layer) => layer.route)
        .flatMap(({ route }) =>
            Object.keys(route.methods)
                .filter((method) => method !== '_all')
                .map((method) => toText(method, `/admin${route.path.replace(':id', '{id}')}`))
        )
        .flatMap((text) =>
            text.includes(':list') ? lists.map((list) => text.replace(':list', list)) : text
        );

    assert.deepEqual(described.sort(), real.sort());
    assert.equal((await openBrowser()('GET', '/docs/openapi.json')).data.openapi, '3.1.0');
    assert.match(await (await fetch(`${address}/api/docs/`)).text(), /swagger-ui/);
});

test('the examples of the API page work', async () => {
    for (const list of ['courses', 'mentors', 'posts', 'reviews', 'stories', 'offers', 'seminars']) {
        const getExample = (path, method) =>
            openApi.paths[path][method].requestBody.content['application/json'].example;

        const added = await admin('POST', `/admin/${list}`, getExample(`/admin/${list}`, 'post'));
        assert.equal(added.status, 201, list);
        const path = `/admin/${list}/${added.data.item.id}`;
        assert.equal((await admin('PUT', path, getExample(`/admin/${list}/{id}`, 'put'))).status, 200, list);
        assert.equal((await admin('DELETE', path)).status, 200, list);
    }
});
