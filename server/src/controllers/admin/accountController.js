import { messages } from '../../constants/messages.js';
import { Order } from '../../models/Order.js';
import { User } from '../../models/User.js';
import { ApiError } from '../../utils/ApiError.js';
import { checkForm, email, phone, text } from '../../utils/checkForm.js';
import { BCRYPT, isPasswordCorrect } from '../../utils/password.js';
import { findOwnedCourses } from '../../utils/ownedCourses.js';
import { toPlain } from '../../utils/toPlain.js';

/* What changes in EduEx changes here too: the account, and the courses of a student (app/Site/AccountSync.php and
   OrderSync.php there). EduEx waits for the answer, so nothing here may ask EduEx */

const RULES = { name: text(2, 60), email, phone };

/* PUT /api/admin/users/:id/account  { name, email, phone, passwordHash }: only what has changed.
   An empty phone number changes nothing: everybody has one here. Gives { user } */
export async function changeAccount(request, response) {
    const { body } = request;
    const user = await findPerson(request.params.id);
    const names = Object.keys(RULES).filter((name) => body?.[name]);
    Object.assign(user, checkForm(body, Object.fromEntries(names.map((name) => [name, RULES[name]]))));

    if (body?.passwordHash !== undefined) {
        if (typeof body.passwordHash !== 'string' || !BCRYPT.test(body.passwordHash)) throw new ApiError(400, messages.wrongFields);
        user.passwordHash = body.passwordHash;
        user.passwordChangedAt = new Date();
        // A link of "forgot password" from before does not work any more
        user.resetHash = undefined;
        user.resetUntil = undefined;
    }
    try {
        await user.save();
    } catch (error) {
        if (error.code !== 11000) throw error;
        const field = Object.keys(error.keyPattern)[0];
        throw new ApiError(409, messages[`${field}Used`], { [field]: messages[`${field}Used`] });
    }
    response.json({ user: user.toPublic() });
}

/* DELETE /api/admin/users/:id/account. The orders stay: they are about money */
export async function deleteAccount(request, response) {
    const user = await findPerson(request.params.id);
    await user.deleteOne();
    response.json({});
}

/* POST /api/admin/users/:id/check-password  { password }: { isRight }. The password is only here */
export async function checkOwnPassword(request, response) {
    const user = await User.findById(request.params.id).select('+passwordHash');
    response.json({ isRight: await isPasswordCorrect(request.body?.password, user?.passwordHash) });
}

/* PUT /api/admin/users/:id/courses/:courseId  { isOpen, numbers }
   The admin closed one course of a student in EduEx, or opened it again. An order without any open course is cancelled.
   numbers  only these orders. To open one again they must be here, or the course was closed in this way
   Gives { orders, courses }: the orders that changed, each with "before", and all courses the student has now */
export async function changeCourse(request, response) {
    const { id } = request.params;
    const courseId = Number(request.params.courseId);
    const { isOpen } = request.body ?? {};
    const numbers = Array.isArray(request.body?.numbers) ? request.body.numbers : [];
    if (typeof isOpen !== 'boolean' || !Number.isInteger(courseId)) throw new ApiError(400, messages.wrongFields);

    const all = (await Order.find({ user: id }).sort({ createdAt: -1 })).filter(({ items }) =>
        items.some((item) => item.courseId === courseId)
    );
    const orders = isOpen ? findClosed(all, courseId, numbers) : findOpen(all, courseId, numbers);
    const changed = [];

    for (const order of orders) {
        const before = order.status;
        order.items = order.items.map((item) => {
            const { isClosed, ...rest } = item.toObject();
            // The other courses of an order that was cancelled as a whole stay closed
            const willClose = item.courseId === courseId ? !isOpen : isClosed || before === 'cancelled';
            return willClose ? { ...rest, isClosed: true } : rest;
        });
        order.status = order.items.every(({ isClosed }) => isClosed) ? 'cancelled' : 'confirmed';
        try {
            await order.save();
        } catch (error) {
            // It was cancelled, and the student used the payment for a new order
            throw error.code === 11000 ? new ApiError(409, messages.paymentUsed) : error;
        }
        changed.push({ ...toPlain(order.toObject()), before });
    }
    response.json({ orders: changed, courses: await findOwnedCourses(id) });
}

const isOpenIn = ({ status, items }, courseId) =>
    status === 'confirmed' && items.some((item) => item.courseId === courseId && !item.isClosed);

function findOpen(orders, courseId, numbers) {
    return orders.filter((order) => isOpenIn(order, courseId) && (numbers.length === 0 || numbers.includes(order.number)));
}

/* Only the newest one, and none when the student has the course with another order */
function findClosed(orders, courseId, numbers) {
    if (orders.some((order) => isOpenIn(order, courseId))) return [];
    return orders
        .filter(({ number, status, items }) => {
            const isClosed = items.some((item) => item.courseId === courseId && item.isClosed);
            return status !== 'pending' && (numbers.includes(number) || (isClosed && numbers.length === 0));
        })
        .slice(0, 1);
}

/* Never an admin: that account belongs to nobody in EduEx */
async function findPerson(id) {
    const user = await User.findById(id);
    if (!user || user.role === 'admin') throw new ApiError(404, messages.notFound);
    return user;
}
