import mongoose from '../../database/index.js';
import { messages } from '../../constants/messages.js';
import { Comment } from '../../models/Comment.js';
import { Message } from '../../models/Message.js';
import { Registration } from '../../models/Registration.js';
import { Seminar } from '../../models/Seminar.js';
import { Subscriber } from '../../models/Subscriber.js';
import { ApiError } from '../../utils/ApiError.js';
import { readWords } from '../../utils/readWords.js';

/* "Messages" of the dashboard: what visitors sent with any form of the website, in one list.
   The dashboard writes the answers, and keeps them: dashboard/app/Site/MessageController.php */

const PAGE_SIZES = [20, 50, 100];

/* time    the field with the time
   search  the fields that ?search=… looks in
   only    what belongs in the list
   read    the fields that are different in every form */
const KINDS = {
    contact: {
        model: Message,
        time: 'createdAt',
        search: ['name', 'phone', 'email', 'subject', 'message'],
        read: ({ name, subject, message }) => ({ name, subject, message }),
    },
    seminar: {
        model: Registration,
        time: 'createdAt',
        search: ['name', 'phone', 'email', 'seminar'],
        read: ({ name, seminar, seminarDate }, seminars) => ({
            name,
            seminar: seminars.get(seminar) ?? { bn: seminar, en: seminar },
            seminarDate,
        }),
    },
    newsletter: { model: Subscriber, time: 'createdAt', search: ['email'], read: () => ({}) },
    comment: {
        model: Comment,
        time: 'time',
        search: ['name.en', 'email', 'text.en', 'post'],
        only: { visitor: mongoose.trusted({ $ne: null }) }, // not the samples and the answers of a mentor
        read: ({ name, text, post }) => ({ name: name.en, message: text.en, post }),
    },
};

const isUnread = { isRead: mongoose.trusted({ $ne: true }) }; // older ones have no value

/* GET /api/admin/inbox?kind=contact&unread=true&search=rahim&page=2&limit=20: the newest first */
export async function getInbox(request, response) {
    const { kind, unread, search } = request.query;
    if (kind !== undefined && !isKind(kind)) throw new ApiError(400, messages.wrongFields);
    const page = Math.max(1, Math.floor(Number(request.query.page)) || 1);
    const limit = PAGE_SIZES.find((size) => String(size) === request.query.limit) ?? PAGE_SIZES[0];
    const words = readWords(search);
    const kinds = kind ? [kind] : Object.keys(KINDS);

    // The place in the common list needs only the times. The rest is read for the page that is shown
    const lists = await Promise.all(
        kinds.map(async (name) => {
            const { model, time } = KINDS[name];
            const filter = makeFilter(name, unread === 'true', words);
            const [total, places] = await Promise.all([
                model.countDocuments(filter),
                model
                    .find(filter)
                    .sort({ [time]: -1, _id: -1 })
                    .limit(page * limit)
                    .select(time)
                    .lean(),
            ]);
            return { total, places: places.map((place) => ({ kind: name, id: String(place._id), time: place[time] })) };
        })
    );
    const total = lists.reduce((sum, list) => sum + list.total, 0);
    const places = lists
        .flatMap((list) => list.places)
        .sort((a, b) => b.time - a.time || (a.id < b.id ? 1 : -1))
        .slice((page - 1) * limit, page * limit);

    const [items, counts] = await Promise.all([readItems(places), countUnread()]);
    response.json({ items, total, page, pages: Math.ceil(total / limit), unread: counts });
}

/* GET /api/admin/inbox/unread: { contact: 2, …, all: 5 }, for the number in the menu */
export async function getUnread(request, response) {
    response.json(await countUnread());
}

/* GET /api/admin/inbox/contact/:id */
export async function getInboxItem(request, response) {
    const [item] = await readItems([{ kind: findKind(request), id: request.params.id }]);
    if (!item) throw new ApiError(404, messages.notFound);
    response.json({ item });
}

/* PUT /api/admin/inbox/contact/:id  { isRead } */
export async function changeInboxItem(request, response) {
    const { model, only } = KINDS[findKind(request)];
    const { matchedCount } = await model.updateOne(
        { _id: request.params.id, ...only },
        { isRead: request.body?.isRead === true }
    );
    if (matchedCount === 0) throw new ApiError(404, messages.notFound);
    response.json({});
}

/* DELETE /api/admin/inbox/contact/:id. A comment leaves the website too, with the answers to it */
export async function deleteInboxItem(request, response) {
    const { id } = request.params;
    const kind = findKind(request);
    const { model, only } = KINDS[kind];
    const { deletedCount } = await model.deleteOne({ _id: id, ...only });
    if (deletedCount === 0) throw new ApiError(404, messages.notFound);
    if (kind === 'comment') await Comment.deleteMany({ replyTo: id });
    response.json({});
}

const isKind = (kind) => typeof kind === 'string' && Object.hasOwn(KINDS, kind);

function findKind({ params: { kind } }) {
    if (!isKind(kind)) throw new ApiError(404, messages.notFound);
    return kind;
}

/* Every word has to be in one of the fields */
function makeFilter(kind, onlyUnread, words) {
    const { search, only } = KINDS[kind];
    const filter = { ...only, ...(onlyUnread ? isUnread : {}) };
    if (words.length > 0) {
        filter.$and = words.map((word) => ({
            // trusted: readWords made it a plain text
            $or: search.map((field) => ({ [field]: mongoose.trusted({ $regex: word }) })),
        }));
    }
    return filter;
}

async function countUnread() {
    const kinds = Object.keys(KINDS);
    const counts = await Promise.all(kinds.map((kind) => KINDS[kind].model.countDocuments(makeFilter(kind, true, []))));
    const all = counts.reduce((sum, count) => sum + count, 0);
    return { ...Object.fromEntries(kinds.map((kind, place) => [kind, counts[place]])), all };
}

/* [{ kind, id }] with all their fields, in the same order. What is gone is left out */
async function readItems(places) {
    const found = new Map();
    await Promise.all(
        Object.keys(KINDS).map(async (kind) => {
            const ids = places.filter((place) => place.kind === kind).map(({ id }) => id);
            if (ids.length === 0) return;
            const { model, time, only, read } = KINDS[kind];
            const [items, seminars] = await Promise.all([
                model.find({ _id: mongoose.trusted({ $in: ids }), ...only }).lean(),
                kind === 'seminar' ? readSeminars() : null,
            ]);
            for (const item of items) {
                const { _id, phone, email, isRead } = item;
                found.set(`${kind} ${_id}`, {
                    ...{ kind, id: _id, time: item[time], isRead: isRead === true, phone, email },
                    ...read(item, seminars),
                });
            }
        })
    );
    return places.map(({ kind, id }) => found.get(`${kind} ${id}`)).filter(Boolean);
}

async function readSeminars() {
    const seminars = await Seminar.find().select('title').lean();
    return new Map(seminars.map(({ _id, title }) => [_id, title]));
}
