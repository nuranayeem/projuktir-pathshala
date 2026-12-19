import { Router } from 'express';
import { Course } from '../models/Course.js';
import { Mentor } from '../models/Mentor.js';
import { Offer } from '../models/Offer.js';
import { Post } from '../models/Post.js';
import { Review } from '../models/Review.js';
import { Story } from '../models/Story.js';

export const contentRoutes = Router();

/* All documents in their order. The browser gets "id" in place of "_id" */
async function getList(model) {
    const documents = await model.find().sort({ order: 1, _id: 1 }).select('-order -__v').lean();
    return documents.map(({ _id, ...fields }) => ({ id: _id, ...fields }));
}

/* GET /api/content: everything the pages show, in one request */
contentRoutes.get('/', async (request, response) => {
    const [courses, posts, mentors, reviews, stories, offers] = await Promise.all(
        [Course, Post, Mentor, Review, Story, Offer].map(getList)
    );
    response.json({ courses, posts, mentors, reviews, stories, offers });
});
