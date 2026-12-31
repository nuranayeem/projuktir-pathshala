import { Order } from '../models/Order.js';

/* The ids of all courses this student has with a confirmed order. Not the ones the admin closed in EduEx */
export async function findOwnedCourses(user) {
    const orders = await Order.find({ user, status: 'confirmed' }).select('items').lean();
    return listCourses(orders);
}

export function listCourses(orders) {
    const items = orders.flatMap((order) => order.items.filter(({ isClosed }) => !isClosed));
    return [...new Set(items.map(({ courseId }) => courseId))];
}
