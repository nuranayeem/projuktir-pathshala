import { catalog } from '../content/catalog.js';
import { hideablePlaces, layout } from '../content/layout.js';
import * as defaults from '../content/defaults.js';
import { Comment } from '../models/Comment.js';
import { Course } from '../models/Course.js';
import { Media } from '../models/Media.js';
import { Mentor } from '../models/Mentor.js';
import { Message } from '../models/Message.js';
import { Offer } from '../models/Offer.js';
import { Order } from '../models/Order.js';
import { Post } from '../models/Post.js';
import { Registration } from '../models/Registration.js';
import { Review } from '../models/Review.js';
import { Seminar } from '../models/Seminar.js';
import { Story } from '../models/Story.js';
import { Subscriber } from '../models/Subscriber.js';
import { courses } from '../seed/data/courses.js';
import { mentors } from '../seed/data/mentors.js';
import { seasonalOffers } from '../seed/data/offers.js';
import { blogPosts } from '../seed/data/posts.js';
import { studentReviews } from '../seed/data/reviews.js';
import { seminars } from '../seed/data/seminars.js';
import { studentStories } from '../seed/data/stories.js';

/* The description of the API for http://localhost:5000/api/docs (OpenAPI).
   The fields come from the models and the sections from the catalog, so they are always right.
   A new address has to be written here: a test finds the ones that are missing. */

const INTRODUCTION = `
**Try it here:** open an account on the website, run \`npm run make-admin -- <email>\`, then send
\`POST /account/sign-in\` below. The browser keeps the cookie, so all other requests work after that.

**From the dashboard:** send every request with \`credentials: 'include'\`. The address of the
dashboard must be in \`DASHBOARD_URL\` (normally \`http://localhost:5174\`).

**Texts** have two languages: \`{ "bn": "হোম", "en": "Home" }\`.

**Errors** look like \`{ message: { bn, en }, fields: { "cards.0.title": { bn, en } } }\`.
Every address can answer \`503\` while the database is not connected: try again after \`Retry-After\` seconds.

The rules for the content, with examples: \`docs/dashboard-api.md\`.

[Download for Postman, Insomnia or a code generator](/api/docs/openapi.json)
`;

const twoLanguages = {
    type: 'object',
    required: ['bn', 'en'],
    properties: { bn: { type: 'string' }, en: { type: 'string' } },
};

/* The fields of a model, as the API sends them: "id" in place of "_id" */
function getSchema(model, hidden = []) {
    const { properties, required } = simplify(model.schema.toJSONSchema());
    const { _id, __v, ...fields } = properties;
    hidden.forEach((name) => delete fields[name]);

    return {
        type: 'object',
        required: ['id', ...required.filter((name) => name !== '_id')],
        properties: { id: _id, ...fields },
    };
}

/* ["string", "null"] becomes "string": a field that is not in "required" is optional */
function simplify(schema) {
    if (Array.isArray(schema)) return schema.filter((item) => item !== null).map(simplify);
    if (typeof schema !== 'object') return schema;

    const entries = Object.entries(schema).map(([name, value]) => [
        name,
        name === 'type' && Array.isArray(value) ? value[0] : simplify(value),
    ]);
    return Object.fromEntries(entries);
}

const json = (schema, example) => ({ 'application/json': { schema, ...(example && { example }) } });
const use = (name) => ({ $ref: `#/components/schemas/${name}` });
const object = (properties) => ({ type: 'object', required: Object.keys(properties), properties });
const list = (items) => ({ type: 'array', items });
const error = (description) => ({ description, content: json(use('Error')) });
const string = { type: 'string' };
const number = { type: 'integer' };

const ERRORS = {
    400: error('Wrong data, see "fields"'),
    401: error('Not signed in'),
    403: error('Not an admin'),
    404: error('Not found'),
    409: error('The id is already used, or the item is used somewhere else'),
    413: error('The file is too big'),
    503: error('The database is not connected. Try again after the Retry-After seconds'),
};

/* One request. path: the parameters in the address, query: the ones after "?" */
function request(tag, summary, { path = {}, query = {}, body, answer = {}, errors = [], status = 200 } = {}) {
    const makeParameters = (place, schemas) =>
        Object.entries(schemas).map(([name, { description, example, ...schema }]) => ({
            name,
            in: place,
            required: place === 'path',
            description,
            example,
            schema,
        }));
    const isAdmin = tag !== 'Account' && tag !== 'Website';
    const codes = [...errors, ...(isAdmin ? [401, 403] : []), 503];

    return {
        tags: [tag],
        summary,
        parameters: [...makeParameters('path', path), ...makeParameters('query', query)],
        ...(body && { requestBody: { required: true, content: body } }),
        ...(isAdmin && { security: [{ cookie: [] }] }),
        responses: {
            [status]: { description: 'OK', content: json(answer) },
            ...Object.fromEntries(codes.map((code) => [code, ERRORS[code]])),
        },
    };
}

/* Courses, posts, mentors … have the same requests */
const LISTS = {
    courses: [Course, courses, { price: 4990 }],
    posts: [Post, blogPosts, { minutes: 5 }],
    mentors: [Mentor, mentors, { color: 'blue' }],
    reviews: [Review, studentReviews, { courseId: 1 }],
    stories: [Story, studentStories, { video: 'https://youtu.be/M7lc1UVf-VE' }],
    offers: [Offer, seasonalOffers, { discount: 40 }],
    seminars: [Seminar, seminars, { date: '2027-01-10T20:30:00+06:00' }],
};

function makeListPaths(name) {
    const [model, [first], change] = LISTS[name];
    const tag = `List: ${name}`;
    const schema = getSchema(model);
    const { id: idSchema, ...fields } = schema.properties;
    const hasOwnId = model.schema.path('_id').instance === 'String'; // it is the address of the page
    const path = { id: { ...idSchema, example: first.id } };
    const { id, ...firstFields } = first;

    const newItem = {
        type: 'object',
        required: schema.required.filter((field) => field !== 'id' || hasOwnId),
        properties: hasOwnId ? schema.properties : fields,
    };
    const example = hasOwnId ? { id: `new-${id}`, ...firstFields } : firstFields;

    return {
        [`/admin/${name}`]: {
            get: request(tag, 'All items in their order', { answer: object({ items: list(schema) }) }),
            post: request(tag, 'Add an item at the end of the list', {
                body: json(newItem, example),
                answer: object({ item: schema }),
                errors: [400, 409],
                status: 201,
            }),
        },
        [`/admin/${name}/order`]: {
            post: request(tag, 'Save a new order: all ids, the first one comes first', {
                body: json(object({ ids: list(idSchema) })),
                errors: [400],
            }),
        },
        [`/admin/${name}/{id}`]: {
            get: request(tag, 'One item', { path, answer: object({ item: schema }), errors: [404] }),
            put: request(tag, 'Change only the sent fields. null makes an optional field empty', {
                path,
                body: json({ type: 'object', properties: fields }, change),
                answer: object({ item: schema }),
                errors: [400, 404],
            }),
            delete: request(tag, 'Delete, when nothing else uses it', { path, errors: [404, 409] }),
        },
    };
}

const objectId = { type: 'string', pattern: '^[a-f0-9]{24}$' };
const page = { ...number, description: '50 items on a page, the newest first' };
const pages = (schema) => object({ items: list(schema), total: number, page: number, pages: number });

const sectionId = {
    id: {
        type: 'string',
        enum: catalog.flatMap(({ sections }) => sections.map(({ id }) => id)),
        example: 'hero',
    },
};
const seoPage = {
    id: { type: 'string', enum: layout.filter(({ title }) => title).map(({ id }) => id), example: 'about' },
};
const section = object({ id: string, content: {} });

/* What visitors send: the list, and deleting one */
function makeInboxPaths(name, schema, query = {}) {
    return {
        [`/admin/${name}`]: {
            get: request('Inbox', `All ${name}`, { query: { ...query, page }, answer: pages(schema) }),
        },
        [`/admin/${name}/{id}`]: {
            delete: request('Inbox', `Delete one of the ${name}`, { path: { id: objectId }, errors: [404] }),
        },
    };
}

const inboxKind = { type: 'string', enum: ['contact', 'seminar', 'newsletter', 'comment'] };
const inboxItem = object({
    kind: inboxKind,
    id: objectId,
    time: { type: 'string', format: 'date-time' },
    isRead: { type: 'boolean' },
    ...{ name: string, phone: string, email: string, subject: string, message: string, post: string },
    seminar: twoLanguages,
    seminarDate: { type: 'string', format: 'date-time' },
});
inboxItem.required = ['kind', 'id', 'time', 'isRead']; // the others depend on the form
const unread = object({ ...Object.fromEntries([...inboxKind.enum, 'all'].map((kind) => [kind, { type: 'integer' }])) });
const inboxPath = { kind: inboxKind, id: objectId };
const inboxOfAll = {
    '/admin/inbox': {
        get: request('Inbox', 'What visitors sent with any form, in one list', {
            query: {
                kind: inboxKind,
                unread: { type: 'boolean' },
                search: string,
                limit: { type: 'integer', enum: [20, 50, 100], default: 20 },
                page,
            },
            answer: pages(inboxItem),
        }),
    },
    '/admin/inbox/unread': { get: request('Inbox', 'How many are not read yet', { answer: unread }) },
    '/admin/inbox/{kind}/{id}': {
        get: request('Inbox', 'One of them', { path: inboxPath, answer: object({ item: inboxItem }), errors: [404] }),
        put: request('Inbox', 'Mark it as read or not read', {
            path: inboxPath,
            body: json(object({ isRead: { type: 'boolean' } }), { isRead: true }),
            errors: [404],
        }),
        delete: request('Inbox', 'Delete it. A comment leaves the website too', { path: inboxPath, errors: [404] }),
    },
};

const orderStatus = { type: 'string', enum: ['pending', 'confirmed', 'cancelled'] };
const orders = {
    '/admin/orders': {
        get: request('Orders', 'All orders', {
            query: {
                status: orderStatus,
                search: { type: 'string', description: 'Order ID, name, phone, email or course' },
                sort: { type: 'string', enum: ['newest', 'oldest', 'total'] },
                limit: { type: 'integer', enum: [20, 50, 100], default: 50 },
                page,
            },
            answer: pages(getSchema(Order)),
        }),
    },
    '/admin/orders/{id}': {
        put: request('Orders', '"confirmed" when the payment is there, "cancelled" when it is not', {
            path: { id: objectId },
            body: json(object({ status: orderStatus }), { status: 'confirmed' }),
            answer: object({
                item: getSchema(Order),
                before: orderStatus,
                courses: { type: 'array', items: { type: 'integer' } },
            }),
            errors: [400, 404, 409],
        }),
    },
    '/admin/payments/bkash/check': {
        post: request('Orders', 'Signs in at bKash with an account, for "Save and check the connection" in the dashboard', {
            body: json(
                object({
                    mode: { type: 'string', enum: ['sandbox', 'live'] },
                    ...{ appKey: string, appSecret: string, username: string, password: string },
                })
            ),
            answer: object({ problem: { type: 'string', nullable: true, description: 'null when bKash accepts it' } }),
            errors: [400],
        }),
    },
};

const inbox = {
    ...inboxOfAll,
    ...makeInboxPaths('messages', getSchema(Message), { isRead: { type: 'boolean' } }),
    ...makeInboxPaths('registrations', getSchema(Registration), { seminar: string }),
    ...makeInboxPaths('subscribers', getSchema(Subscriber)),
    ...makeInboxPaths('comments', getSchema(Comment, ['visitor', 'likedBy']), { post: string }),
};
inbox['/admin/messages/{id}'].put = request('Inbox', 'Mark a message as read', {
    path: { id: objectId },
    body: json(object({ isRead: { type: 'boolean' } }), { isRead: true }),
    answer: object({ item: getSchema(Message) }),
    errors: [404],
});

export const openApi = {
    openapi: '3.1.0',
    info: { title: 'Projuktir Pathshala API', version: '1.0.0', description: INTRODUCTION },
    servers: [{ url: '/api' }],
    tags: [
        { name: 'Account', description: 'Sign in here first' },
        { name: 'Sections', description: 'Texts, links, pictures and videos from the header to the footer' },
        { name: 'Media', description: 'Upload pictures and videos' },
        ...Object.keys(LISTS).map((name) => ({ name: `List: ${name}` })),
        { name: 'Orders', description: 'Courses that students bought' },
        { name: 'Inbox', description: 'What visitors send, and the accounts' },
        { name: 'Website', description: 'What the website itself uses' },
    ],
    components: {
        securitySchemes: { cookie: { type: 'apiKey', in: 'cookie', name: 'account' } },
        schemas: {
            Error: {
                type: 'object',
                required: ['message'],
                properties: {
                    message: twoLanguages,
                    fields: { type: 'object', additionalProperties: twoLanguages },
                },
            },
            User: object({
                id: string,
                name: string,
                email: string,
                phone: string,
                role: { type: 'string', enum: ['student', 'teacher', 'admin'] },
                status: { type: 'string', enum: ['active', 'pending', 'rejected'] },
                subject: string,
                wishlist: { type: 'array', items: { type: 'integer' } },
            }),
        },
    },
    paths: {
        '/account/sign-in': {
            post: request('Account', 'Sign in by email or mobile number', {
                body: json(object({ login: string, password: string, isRemembered: { type: 'boolean' } })),
                answer: object({ user: use('User'), address: string }),
                errors: [401, 403],
            }),
        },
        '/account': {
            get: request('Account', 'Who is signed in. "user" is null when nobody is', {
                answer: object({ user: use('User') }),
            }),
        },
        '/account/photo': {
            get: request('Account', 'The picture of the person in the dashboard, or null', {
                answer: object({ photo: { ...string, nullable: true } }),
                errors: [401],
            }),
        },
        '/account/from-dashboard': {
            post: request('Account', 'Sign in who is signed in as a student in the dashboard. "user" is null when nobody is', {
                answer: object({ user: use('User') }),
                errors: [503],
            }),
        },
        '/account/sign-out': { post: request('Account', 'Sign out') },
        '/account/wishlist/{courseId}': {
            put: request('Account', 'Add a course to the wishlist of the student', {
                path: { courseId: { type: 'integer' } },
                answer: object({ user: use('User') }),
                errors: [401, 403, 404],
            }),
            delete: request('Account', 'Take a course out of the wishlist', {
                path: { courseId: { type: 'integer' } },
                answer: object({ user: use('User') }),
                errors: [401, 404],
            }),
        },

        '/admin/sections': {
            get: request('Sections', 'All pages with their sections: the menu of the dashboard', {
                answer: object({
                    pages: list(
                        object({
                            id: string,
                            name: twoLanguages,
                            sections: list(object({ id: string, name: twoLanguages, changedAt: string })),
                        })
                    ),
                }),
            }),
        },
        '/admin/layout': {
            get: request('Sections', 'The header, every page with its sections and the footer, in their order'),
        },
        '/admin/layout/{id}': {
            put: request('Sections', 'Hide, delete or bring back a page or a section', {
                path: { id: { type: 'string', enum: hideablePlaces, example: 'home.hero' } },
                body: json(object({ status: { type: 'string', enum: ['live', 'hidden', 'deleted'] } }), {
                    status: 'hidden',
                }),
                errors: [400, 404],
            }),
        },
        '/admin/seo/{id}': {
            get: request('Sections', 'What Google and Facebook show for a page', { path: seoPage, errors: [404] }),
            put: request('Sections', 'Save it. The description is optional, except for the home page', {
                path: seoPage,
                body: json(object({ title: twoLanguages, description: twoLanguages, image: string })),
                errors: [400, 404],
            }),
        },
        '/admin/sections/{id}': {
            get: request('Sections', 'One section, with its first content', {
                path: sectionId,
                answer: object({ id: string, content: {}, firstContent: {} }),
                errors: [404],
            }),
            put: request('Sections', 'Save the whole section', {
                path: sectionId,
                body: json(object({ content: {} }), { content: defaults.hero }),
                answer: section,
                errors: [400, 404, 409],
            }),
            delete: request('Sections', 'Bring the first content back', {
                path: sectionId,
                answer: section,
                errors: [404, 409],
            }),
        },

        '/admin/media': {
            get: request('Media', 'The uploaded files', {
                query: { kind: { type: 'string', enum: ['image', 'video'] }, page },
                answer: pages(getSchema(Media)),
            }),
            post: request(
                'Media',
                'Upload a picture (5 MB) or a video (100 MB). Save its "url" in the content',
                {
                    body: {
                        'multipart/form-data': {
                            schema: object({ file: { type: 'string', format: 'binary' } }),
                        },
                    },
                    answer: object({ item: getSchema(Media) }),
                    errors: [400, 413],
                    status: 201,
                }
            ),
        },
        '/admin/media/{id}': {
            delete: request('Media', 'Delete a file that the website does not show', {
                path: { id: objectId },
                errors: [404, 409],
            }),
        },

        ...Object.assign({}, ...Object.keys(LISTS).map(makeListPaths)),

        ...orders,

        '/admin/summary': {
            get: request('Inbox', 'Numbers for the first page of the dashboard', {
                answer: object({
                    pendingOrders: number,
                    newMessages: number,
                    pendingTeachers: number,
                    students: number,
                    registrations: number,
                    subscribers: number,
                    comments: number,
                }),
            }),
        },
        ...inbox,
        '/admin/comments/{id}/reply': {
            post: request('Inbox', 'Answer a comment in the name of a mentor', {
                path: { id: objectId },
                body: json(object({ mentor: string, message: string }), {
                    mentor: 'hasan',
                    message: 'ধন্যবাদ!',
                }),
                answer: object({ item: getSchema(Comment, ['visitor', 'likedBy']) }),
                errors: [400, 404],
                status: 201,
            }),
        },
        '/admin/users': {
            get: request('Inbox', 'All accounts', {
                query: {
                    role: { type: 'string', enum: ['student', 'teacher', 'admin'] },
                    status: { type: 'string', enum: ['active', 'pending', 'rejected'] },
                    page,
                },
                answer: pages(use('User')),
            }),
        },
        '/admin/users/{id}': {
            put: request('Inbox', 'Accept a teacher ("active"), or not ("pending")', {
                path: { id: objectId },
                body: json(object({ status: { type: 'string', enum: ['active', 'pending'] } })),
                answer: object({ item: use('User') }),
                errors: [400, 404],
            }),
        },
        '/admin/users/{id}/account': {
            put: request('Inbox', 'The account was changed in EduEx: only the fields that are new', {
                path: { id: objectId },
                body: json(object({ name: string, email: string, phone: string, passwordHash: string })),
                answer: object({ user: use('User') }),
                errors: [400, 404, 409],
            }),
            delete: request('Inbox', 'The account was deleted in EduEx. The orders stay', {
                path: { id: objectId },
                errors: [404],
            }),
        },
        '/admin/users/{id}/check-password': {
            post: request('Inbox', 'Is this the password of the account?', {
                path: { id: objectId },
                body: json(object({ password: string })),
                answer: object({ isRight: { type: 'boolean' } }),
            }),
        },
        '/admin/users/{id}/courses/{courseId}': {
            put: request('Inbox', 'Close or open one course of a student. Gives the orders that changed', {
                path: { id: objectId, courseId: { type: 'integer' } },
                body: json(object({ isOpen: { type: 'boolean' }, numbers: { type: 'array', items: string } })),
                errors: [400, 409],
            }),
        },
        '/admin/users/{id}/wishlist': {
            get: request('Inbox', 'The courses a student likes', { path: { id: objectId }, errors: [404] }),
        },
        '/admin/users/{id}/wishlist/{courseId}': {
            delete: request('Inbox', 'Take a course out of the wishlist of a student', {
                path: { id: objectId, courseId: { type: 'integer' } },
                errors: [404],
            }),
        },

        '/content': { get: request('Website', 'All sections and lists in one request') },
    },
};
