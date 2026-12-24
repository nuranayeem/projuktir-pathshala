import { Comment } from '../models/Comment.js';
import { Course } from '../models/Course.js';
import { Mentor } from '../models/Mentor.js';
import { Offer } from '../models/Offer.js';
import { Post } from '../models/Post.js';
import { Review } from '../models/Review.js';
import { Seminar } from '../models/Seminar.js';
import { Story } from '../models/Story.js';
import { sampleComments } from './data/comments.js';
import { courses } from './data/courses.js';
import { mentors } from './data/mentors.js';
import { seasonalOffers } from './data/offers.js';
import { blogPosts } from './data/posts.js';
import { studentReviews } from './data/reviews.js';
import { seminars } from './data/seminars.js';
import { studentStories } from './data/stories.js';

const ONE_HOUR = 60 * 60 * 1000;
const ONE_DAY = 24 * ONE_HOUR;

/* "id" becomes "_id", and everything keeps its place in the list */
function toDocuments(list) {
    return list.map(({ id, ...fields }, index) => ({
        ...(id !== undefined && { _id: id }),
        ...fields,
        order: index + 1,
    }));
}

/* Puts the first content into the empty collections.
   A collection that has something in it is not changed. */
export async function fillDatabase() {
    const collections = [
        [Course, () => toDocuments(courses)],
        [Mentor, () => toDocuments(mentors)],
        [Post, () => toDocuments(blogPosts)],
        [Review, () => toDocuments(studentReviews)],
        [Story, () => toDocuments(studentStories)],
        [Offer, () => toDocuments(seasonalOffers)],
        [Seminar, () => toDocuments(seminars)],
        [Comment, makeSampleComments],
    ];
    const results = [];

    for (const [model, makeDocuments] of collections) {
        const isEmpty = !(await model.exists({}));
        if (isEmpty) await model.insertMany(makeDocuments());
        results.push({ name: model.collection.name, isEmpty, count: await model.countDocuments() });
    }
    return results;
}

/* The same sample comments under every post. The author of the post wrote the replies */
function makeSampleComments() {
    return blogPosts.flatMap((post) => {
        const publishTime = new Date(`${post.date}T10:00:00+06:00`).getTime();
        const author = mentors.find((mentor) => mentor.id === post.author);

        return sampleComments.flatMap((sample) => {
            const comment = new Comment({
                post: post.id,
                name: sample.name,
                text: sample.text,
                time: publishTime + sample.daysLater * ONE_DAY,
                startLikes: getSampleLikes(post.id + sample.id),
            });
            if (!sample.reply) return [comment];

            const reply = new Comment({
                post: post.id,
                name: author.name,
                text: sample.reply.text,
                time: publishTime + sample.reply.daysLater * ONE_DAY + 3 * ONE_HOUR,
                startLikes: getSampleLikes(`${post.id}${sample.id}r`),
                replyTo: comment._id,
                mentor: author.id,
            });
            return [comment, reply];
        });
    });
}

/* 2 to 15 likes: the same text always gives the same number */
function getSampleLikes(text) {
    return 2 + ([...text].reduce((sum, letter) => (sum * 17 + letter.codePointAt(0)) >>> 0, 0) % 14);
}
