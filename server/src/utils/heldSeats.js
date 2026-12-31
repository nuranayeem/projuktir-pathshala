import { Order } from '../models/Order.js';

/* EduEx counts a seat as taken when the order is confirmed. Until then the order holds it here, or more students
   could order than there are seats. A cancelled order gives the seat back.
   Gives the same courses, with the seats that are really left in their batches */
export async function holdSeats(courses) {
    const hasSeats = courses.some(({ batches }) => batches?.some(({ seatsLeft }) => seatsLeft > 0));
    if (!hasSeats) return courses;

    const held = {}; // { '27 WEB-05': 2 }
    for (const { items } of await Order.find({ status: 'pending' }).select('items').lean()) {
        for (const { courseId, batch } of items) {
            if (batch) held[`${courseId} ${batch}`] = (held[`${courseId} ${batch}`] ?? 0) + 1;
        }
    }

    return courses.map((course) =>
        course.batches ? { ...course, batches: course.batches.map((batch) => holdIn(batch, held[`${course.id} ${batch.name}`])) } : course
    );
}

function holdIn(batch, count) {
    if (!count || batch.seatsLeft === undefined) return batch; // no limit

    const seatsLeft = Math.max(0, batch.seatsLeft - count);
    return { ...batch, seatsLeft, status: batch.status === 'open' && seatsLeft === 0 ? 'full' : batch.status };
}
