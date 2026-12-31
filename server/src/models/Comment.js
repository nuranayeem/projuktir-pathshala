import { model, Schema } from '../database/index.js';
import { required, twoLanguages } from './parts.js';

/* A comment under a blog post */
const commentSchema = new Schema({
    post: { type: String, ref: 'Post', required: true, index: true },
    name: required(twoLanguages), // a visitor writes one language, it is saved in both
    text: required(twoLanguages),
    time: { type: Date, default: Date.now },

    // An answer of the author of the post
    replyTo: { type: Schema.Types.ObjectId, ref: 'Comment' },
    mentor: { type: String, ref: 'Mentor' },

    startLikes: { type: Number, default: 0 }, // of the sample comments
    likedBy: [String], // secret numbers of the visitors, see utils/visitor.js

    visitor: String, // who wrote it. Never sent to the browser
    email: String, // never sent to the browser
    isRead: { type: Boolean, default: false }, // in the dashboard
});

export const Comment = model('Comment', commentSchema);
