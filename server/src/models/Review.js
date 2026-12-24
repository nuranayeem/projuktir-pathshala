import { model, Schema } from '../database/index.js';
import { file, order, required, twoLanguages } from './parts.js';

/* What a student says about a course */
const reviewSchema = new Schema({
    order,
    courseId: { type: Number, ref: 'Course', required: true },
    name: required(twoLanguages),
    image: file, // without it the page shows the first letter of the name
    result: required(twoLanguages),
    text: required(twoLanguages),
});

export const Review = model('Review', reviewSchema);
