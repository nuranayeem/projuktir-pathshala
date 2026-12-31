import { config } from '../config/env.js';
import { Course } from '../models/Course.js';
import { Mentor } from '../models/Mentor.js';
import { Post } from '../models/Post.js';
import { getEduexContent } from './eduex.js';
import { holdSeats } from './heldSeats.js';
import { toPlain } from './toPlain.js';

/* The courses, posts and mentors. With EDUEX_URL in the settings they come from EduEx,
   without it from our own database. */
export const getCourses = async () => holdSeats(await getFrom('courses', Course));
export const getPosts = () => getFrom('posts', Post);
export const getMentors = () => getFrom('mentors', Mentor);

async function getFrom(name, model) {
    return config.eduexUrl ? (await getEduexContent())[name] : getList(model);
}

/* All documents of a collection in their order */
export async function getList(model) {
    const documents = await model.find().sort({ order: 1, _id: 1 }).select('-order').lean();
    return documents.map(toPlain);
}
