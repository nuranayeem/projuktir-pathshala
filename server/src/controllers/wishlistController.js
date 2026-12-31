import { messages } from '../constants/messages.js';
import { User } from '../models/User.js';
import { ApiError } from '../utils/ApiError.js';
import { getCourses } from '../utils/lists.js';

/* The courses a student likes. They are in the account, so the website, the dashboard and an app show the same */

const MOST = 200;

/* PUT /api/account/wishlist/:courseId: { user } */
export async function addToWishlist(request, response) {
    const { user } = request;
    if (user.role !== 'student') throw new ApiError(403, messages.onlyStudents);

    const courseId = readCourseId(request);
    const courses = await getCourses();
    if (!courses.some(({ id }) => id === courseId)) throw new ApiError(404, messages.notFound);
    if (user.wishlist.length >= MOST && !user.wishlist.includes(courseId)) throw new ApiError(400, messages.fullWishlist);

    response.json({ user: await change(user.id, { $addToSet: { wishlist: courseId } }) });
}

/* DELETE /api/account/wishlist/:courseId: { user } */
export async function removeFromWishlist(request, response) {
    response.json({ user: await change(request.user.id, { $pull: { wishlist: readCourseId(request) } }) });
}

/* GET /api/admin/users/:id/wishlist: the courses for the dashboard of the student, the newest first */
export async function getWishlist(request, response) {
    const [user, courses] = await Promise.all([User.findById(request.params.id).lean(), getCourses()]);
    if (!user) throw new ApiError(404, messages.notFound);

    const items = (user.wishlist ?? [])
        .map((courseId) => courses.find(({ id }) => id === courseId)) // not the ones that are gone
        .filter(Boolean)
        .reverse()
        .map(({ id, title, image, mentor, price, oldPrice }) => ({ id, title, image, mentor, price, oldPrice }));
    response.json({ items });
}

/* DELETE /api/admin/users/:id/wishlist/:courseId */
export async function removeForStudent(request, response) {
    const user = await change(request.params.id, { $pull: { wishlist: readCourseId(request) } });
    if (!user) throw new ApiError(404, messages.notFound);
    response.json({});
}

async function change(id, update) {
    const user = await User.findByIdAndUpdate(id, update, { returnDocument: 'after' });
    return user && user.toPublic();
}

function readCourseId({ params }) {
    if (!/^\d{1,9}$/.test(params.courseId)) throw new ApiError(404, messages.notFound);
    return Number(params.courseId);
}
