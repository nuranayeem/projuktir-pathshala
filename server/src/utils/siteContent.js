import { getSections } from '../content/sections.js';
import { Course } from '../models/Course.js';
import { Mentor } from '../models/Mentor.js';
import { Offer } from '../models/Offer.js';
import { Post } from '../models/Post.js';
import { Review } from '../models/Review.js';
import { Seminar } from '../models/Seminar.js';
import { Story } from '../models/Story.js';
import { toPlain } from './toPlain.js';

/* Everything the pages show: the sections and the lists */
export async function getSiteContent() {
    const [sections, courses, posts, mentors, reviews, stories, offers, seminars] = await Promise.all([
        getSections(),
        ...[Course, Post, Mentor, Review, Story, Offer, Seminar].map(getList),
    ]);
    return { sections, courses, posts, mentors, reviews, stories, offers, seminars };
}

/* All documents in their order */
async function getList(model) {
    const documents = await model.find().sort({ order: 1, _id: 1 }).select('-order').lean();
    return documents.map(toPlain);
}
