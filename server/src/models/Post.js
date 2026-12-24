import { model, Schema } from '../database/index.js';
import { order, required, requiredFile, twoLanguages } from './parts.js';

const partSchema = new Schema(
    { title: required(twoLanguages), text: required(twoLanguages) },
    { _id: false }
);

/* A blog post */
const postSchema = new Schema({
    _id: String, // the address of the post: /blog/ai-future
    order,
    category: required(String), // id in the blogCategories section
    author: { type: String, ref: 'Mentor', required: true },
    courseId: { type: Number, ref: 'Course', required: true }, // course on the same topic
    date: { type: String, match: /^\d{4}-\d{2}-\d{2}$/, required: true }, // 2026-12-10
    minutes: required(Number), // time to read it
    isFeatured: Boolean, // the big post at the top of the blog
    image: requiredFile,
    title: required(twoLanguages),
    excerpt: required(twoLanguages),
    intro: required(twoLanguages),
    parts: [partSchema],
    tips: [twoLanguages], // the "Key points" box
    quote: twoLanguages,
    ending: twoLanguages,
    tags: [twoLanguages],
});

export const Post = model('Post', postSchema);
