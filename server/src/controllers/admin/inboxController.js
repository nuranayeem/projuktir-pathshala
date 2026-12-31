import mongoose from '../../database/index.js';
import { messages } from '../../constants/messages.js';
import { Comment } from '../../models/Comment.js';
import { Media } from '../../models/Media.js';
import { Message } from '../../models/Message.js';
import { Order } from '../../models/Order.js';
import { Registration } from '../../models/Registration.js';
import { Subscriber } from '../../models/Subscriber.js';
import { User } from '../../models/User.js';
import { ApiError } from '../../utils/ApiError.js';
import { checkForm, oneOf, text } from '../../utils/checkForm.js';
import { getMentors } from '../../utils/lists.js';
import { findOwnedCourses } from '../../utils/ownedCourses.js';
import { readWords } from '../../utils/readWords.js';
import { toPlain } from '../../utils/toPlain.js';

const PAGE_SIZE = 50;
const PAGE_SIZES = [20, 50, 100];

const ORDER_SORTS = {
    newest: { createdAt: -1, _id: -1 },
    oldest: { createdAt: 1, _id: 1 },
    total: { total: -1, createdAt: -1, _id: -1 },
};

/* GET /api/admin/summary: the numbers for the first page of the dashboard */
export async function getSummary(request, response) {
    const [pendingOrders, newMessages, pendingTeachers, students, registrations, subscribers, comments] =
        await Promise.all([
            Order.countDocuments({ status: 'pending' }),
            Message.countDocuments({ isRead: false }),
            User.countDocuments({ role: 'teacher', status: 'pending' }),
            User.countDocuments({ role: 'student' }),
            Registration.countDocuments(),
            Subscriber.countDocuments(),
            Comment.countDocuments(),
        ]);
    response.json({
        pendingOrders,
        newMessages,
        pendingTeachers,
        students,
        registrations,
        subscribers,
        comments,
    });
}

/* A long list, the newest first: GET /api/admin/messages?isRead=false&page=2&limit=20
   filters  the fields that can be in the address
   time     the field with the time
   sorts    { name: sort } for ?sort=name
   search   the fields that ?search=… looks in */
function makeList(model, filters = [], { time = 'createdAt', sorts = {}, search = [] } = {}) {
    return async (request, response) => {
        const page = Math.max(1, Math.floor(Number(request.query.page)) || 1);
        const words = search.length > 0 ? readWords(request.query.search) : [];
        const filter = {};
        for (const name of filters) {
            if (typeof request.query[name] === 'string') filter[name] = request.query[name];
        }
        if (words.length > 0) {
            filter.$and = words.map((word) => ({
                // trusted: readWords made it a plain text
                $or: search.map((field) => ({ [field]: mongoose.trusted({ $regex: word }) })),
            }));
        }
        const limit = PAGE_SIZES.find((size) => String(size) === request.query.limit) ?? PAGE_SIZE;
        const sort = Object.hasOwn(sorts, request.query.sort ?? '') ? sorts[request.query.sort] : { [time]: -1, _id: -1 };

        const [items, total] = await Promise.all([
            model
                .find(filter)
                .sort(sort)
                .skip((page - 1) * limit)
                .limit(limit)
                .select('-visitor -likedBy') // secret numbers of the visitors
                .lean(),
            model.countDocuments(filter),
        ]);
        response.json({ items: items.map(toPlain), total, page, pages: Math.ceil(total / limit) });
    };
}

function makeDelete(model) {
    return async (request, response) => {
        const { deletedCount } = await model.deleteOne({ _id: request.params.id });
        if (deletedCount === 0) throw new ApiError(404, messages.notFound);
        response.json({});
    };
}

export const getMessages = makeList(Message, ['isRead']);
export const getOrders = makeList(Order, ['status'], {
    sorts: ORDER_SORTS,
    search: ['number', 'name', 'phone', 'email', 'items.title'],
});
export const getRegistrations = makeList(Registration, ['seminar']);
export const getSubscribers = makeList(Subscriber);
export const getComments = makeList(Comment, ['post'], { time: 'time' });
export const getUsers = makeList(User, ['role', 'status']);
export const getMedia = makeList(Media, ['kind']);

export const deleteMessage = makeDelete(Message);
export const deleteRegistration = makeDelete(Registration);
export const deleteSubscriber = makeDelete(Subscriber);

/* PUT /api/admin/messages/:id  { isRead } */
export async function changeMessage(request, response) {
    const isRead = request.body?.isRead === true;
    const message = await Message.findByIdAndUpdate(
        request.params.id,
        { isRead },
        { returnDocument: 'after' }
    ).lean();
    if (!message) throw new ApiError(404, messages.notFound);
    response.json({ item: toPlain(message) });
}

/* PUT /api/admin/orders/:id  { status }: "confirmed" when the payment is there
   Gives { item, before, courses } to EduEx, which opens or closes the classes and writes to the student
   before   the status until now
   courses  the ids of all courses this student has with a confirmed order */
export async function changeOrder(request, response) {
    const form = checkForm(request.body, { status: oneOf(['pending', 'confirmed', 'cancelled']) });
    const old = await Order.findByIdAndUpdate(request.params.id, form, { returnDocument: 'before' })
        .lean()
        .catch((error) => {
            // It was cancelled, and the student used the payment for a new order
            throw error.code === 11000 ? new ApiError(409, messages.paymentUsed) : error;
        });
    if (!old) throw new ApiError(404, messages.notFound);
    // Confirmed again: also the course that was closed alone counts again
    if (old.status !== form.status && old.items.some(({ isClosed }) => isClosed)) {
        await Order.updateOne({ _id: old._id }, { items: old.items.map(({ isClosed, ...item }) => item) });
    }
    const [order, courses] = await Promise.all([Order.findById(old._id).lean(), findOwnedCourses(old.user)]);
    response.json({ item: toPlain(order), before: old.status, courses });
}

/* PUT /api/admin/users/:id  { status }: "active" accepts a teacher */
export async function changeTeacher(request, response) {
    const { status } = checkForm(request.body, { status: oneOf(['active', 'pending']) });
    const teacher = await User.findOneAndUpdate(
        { _id: request.params.id, role: 'teacher' },
        { status },
        { returnDocument: 'after' }
    );
    if (!teacher) throw new ApiError(404, messages.notFound);
    response.json({ item: teacher.toPublic() });
}

/* POST /api/admin/comments/:id/reply  { mentor, message }: an answer in the name of a mentor */
export async function replyToComment(request, response) {
    const form = checkForm(request.body, { mentor: text(1, 100), message: text(1, 1500) });
    const [comment, mentors] = await Promise.all([Comment.findById(request.params.id).lean(), getMentors()]);
    const mentor = mentors.find(({ id }) => id === form.mentor);
    if (!comment || comment.replyTo) throw new ApiError(404, messages.notFound); // no reply to a reply
    if (!mentor) throw new ApiError(400, messages.wrongFields, { mentor: messages.unknownChoice });

    const reply = await Comment.create({
        post: comment.post,
        name: mentor.name,
        text: { bn: form.message, en: form.message },
        replyTo: comment._id,
        mentor: mentor.id,
    });
    response.status(201).json({ item: toPlain(reply.toObject()) });
}

/* DELETE /api/admin/comments/:id: with its replies */
export async function deleteComment(request, response) {
    const { id } = request.params;
    const { deletedCount } = await Comment.deleteOne({ _id: id });
    if (deletedCount === 0) throw new ApiError(404, messages.notFound);

    await Comment.deleteMany({ replyTo: id });
    response.json({});
}
