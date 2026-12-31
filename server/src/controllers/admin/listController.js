import { config } from '../../config/env.js';
import { messages } from '../../constants/messages.js';
import { getSection } from '../../content/sections.js';
import { Comment } from '../../models/Comment.js';
import { Course } from '../../models/Course.js';
import { Mentor } from '../../models/Mentor.js';
import { Offer } from '../../models/Offer.js';
import { Order } from '../../models/Order.js';
import { Post } from '../../models/Post.js';
import { Review } from '../../models/Review.js';
import { Seminar } from '../../models/Seminar.js';
import { Story } from '../../models/Story.js';
import { ApiError } from '../../utils/ApiError.js';
import { toPlain } from '../../utils/toPlain.js';

/* The lists of the dashboard: /api/admin/courses, /api/admin/posts …

   categories  the section with the allowed values of "category"
   usedBy      an item can not be deleted while one of these points to it
   keepOne     the pages need at least one */
const LISTS = {
    courses: {
        model: Course,
        categories: 'courseCategories',
        usedBy: [Post, Review, Story, Seminar],
        keepOne: true,
    },
    posts: { model: Post, categories: 'blogCategories', keepOne: true },
    mentors: { model: Mentor, usedBy: [Post, Comment], keepOne: true },
    reviews: { model: Review, keepOne: true },
    stories: { model: Story, categories: 'courseCategories', keepOne: true },
    offers: { model: Offer, keepOne: true },
    seminars: { model: Seminar },
};

/* The list of the address */
export function findList(request, response, next) {
    const { list } = request.params;
    if (!Object.hasOwn(LISTS, list)) throw new ApiError(404, messages.notFound);
    next();
}

/* The item of the address. A wrong id is "not found" */
export async function findItem(request, response, next) {
    const { model } = LISTS[request.params.list];
    request.item = await model.findById(request.params.id).catch((error) => {
        if (error.name === 'CastError') return null;
        throw error;
    });

    if (!request.item) throw new ApiError(404, messages.notFound);
    next();
}

/* GET /api/admin/courses */
export async function getItems(request, response) {
    const { model } = LISTS[request.params.list];
    const items = await model.find().sort({ order: 1, _id: 1 }).lean();
    response.json({ items: items.map(toPlain) });
}

/* GET /api/admin/courses/3 */
export function getItem(request, response) {
    response.json({ item: toPlain(request.item.toObject()) });
}

/* POST /api/admin/courses: a new item, at the end of the list */
export async function addItem(request, response) {
    const list = LISTS[request.params.list];
    const id = await makeId(list.model, request.body?.id, request.body);
    const item = new list.model(id === undefined ? {} : { _id: id });
    const last = await list.model.findOne().sort({ order: -1 }).lean();

    item.order = (last?.order || 0) + 1;
    await saveItem(list, item, request.body);
    response.status(201).json({ item: toPlain(item.toObject()) });
}

/* PUT /api/admin/courses/3: only the sent fields change. null makes a field empty */
export async function changeItem(request, response) {
    await saveItem(LISTS[request.params.list], request.item, request.body);
    response.json({ item: toPlain(request.item.toObject()) });
}

/* DELETE /api/admin/courses/3 */
export async function deleteItem(request, response) {
    const { model, usedBy = [], keepOne } = LISTS[request.params.list];
    const id = request.item._id;

    for (const otherModel of usedBy) {
        const [field] = getReferences(otherModel).find(([, ref]) => ref === model.modelName);
        if (await otherModel.exists({ [field]: id })) throw new ApiError(409, messages.inUse);
    }
    if (model === Course && (await Order.exists({ 'items.courseId': id }))) {
        throw new ApiError(409, messages.inUse);
    }
    if (keepOne && (await model.countDocuments()) === 1) throw new ApiError(409, messages.lastOne);

    await request.item.deleteOne();
    if (model === Post) await Comment.deleteMany({ post: id });
    response.json({});
}

/* POST /api/admin/courses/order  { ids: [3, 1, 2] }: all ids, the first one comes first */
export async function orderItems(request, response) {
    const { model } = LISTS[request.params.list];
    const ids = Array.isArray(request.body?.ids) ? request.body.ids.map(String) : [];
    const savedIds = (await model.distinct('_id')).map(String);

    if (ids.length !== savedIds.length || !savedIds.every((id) => ids.includes(id))) {
        throw new ApiError(400, messages.wrongFields, { ids: messages.wrongValue });
    }
    await model.bulkWrite(
        ids.map((id, index) => ({
            updateOne: { filter: { _id: id }, update: { $set: { order: index + 1 } } },
        }))
    );
    response.json({});
}

async function makeId(model, sentId, body) {
    const { instance } = model.schema.path('_id');

    if (instance === 'ObjectId') return undefined; // the database makes it
    if (instance === 'Number' && sentId !== undefined) {
        // EduEx sends its own number, so the address of a course is the same in both
        if (!Number.isSafeInteger(sentId) || sentId < 1) {
            throw new ApiError(400, messages.wrongFields, { id: messages.wrongValue });
        }
        if (await model.exists({ _id: sentId })) {
            throw new ApiError(409, messages.wrongFields, { id: messages.idUsed });
        }
        return sentId;
    }
    if (instance === 'Number') {
        const last = await model.findOne().sort({ _id: -1 }).lean();
        return (last?._id || 0) + 1;
    }

    // Seminars can omit id: make a clean slug from the title or topic automatically
    if (model === Seminar && (sentId === undefined || sentId === null || sentId === '')) {
        const raw = body?.title?.en || body?.topic?.en || body?.title?.bn || body?.topic?.bn || 'seminar';
        const base =
            String(raw)
                .toLowerCase()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '')
                .slice(0, 50) || 'seminar';
        let slug = base;
        for (let n = 2; await model.exists({ _id: slug }); n += 1) {
            slug = `${base}-${n}`;
        }
        return slug;
    }

    // It becomes the address of the page: /blog/ai-future
    if (typeof sentId !== 'string' || !/^[a-z0-9]+(-[a-z0-9]+)*$/.test(sentId)) {
        throw new ApiError(400, messages.wrongFields, { id: messages.wrongIds });
    }
    if (await model.exists({ _id: sentId })) {
        throw new ApiError(409, messages.wrongFields, { id: messages.idUsed });
    }
    return sentId;
}

async function saveItem(list, item, body) {
    const { id, ...fields } = body && typeof body === 'object' ? body : {};
    const errors = {};

    for (const [name, value] of Object.entries(fields)) {
        if (name.startsWith('_') || !list.model.schema.path(name)) errors[name] = messages.unknownField;
        else if (name === 'removeAfter' && (value === '' || value === null)) item.set(name, undefined);
        else item.set(name, value ?? undefined);
    }
    Object.assign(errors, await findWrongFields(item), await findWrongChoices(list, item));

    if (Object.keys(errors).length > 0) throw new ApiError(400, messages.wrongFields, errors);
    await item.save();
}

async function findWrongFields(item) {
    try {
        await item.validate();
        return {};
    } catch (error) {
        if (error.name !== 'ValidationError') throw error;
        return Object.fromEntries(
            Object.entries(error.errors).map(([name, { kind }]) => [
                name,
                kind === 'required' ? messages.empty : messages.wrongValue,
            ])
        );
    }
}

/* The course, the mentor and the category of an item must exist */
async function findWrongChoices({ model, categories }, item) {
    const errors = {};

    for (const [field, ref] of getReferences(model)) {
        const id = item[field];
        if (id === undefined) continue; // findWrongFields tells it
        if (config.eduexUrl) continue; // EduEx has the courses. An item without one is not shown
        if (!(await model.db.model(ref).exists({ _id: id }))) errors[field] = messages.unknownChoice;
    }
    // A story can take the category of its course, and with EduEx the categories are there
    const isLeftOut = model === Story && (!item.category || config.eduexUrl);
    if (categories && !isLeftOut) {
        const allowed = await getSection(categories);
        const isAllowed = allowed.some((category) => category.id === item.category);
        if (!isAllowed) errors.category = messages.unknownChoice;
    }
    return errors;
}

/* The fields that point to another collection: [['courseId', 'Course'], ['author', 'Mentor']] */
function getReferences(model) {
    return Object.entries(model.schema.paths)
        .filter(([, path]) => path.options.ref)
        .map(([field, path]) => [field, path.options.ref]);
}
