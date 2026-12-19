import { model, Schema } from 'mongoose';
import { order, required, twoLanguages } from './parts.js';

const courseSchema = new Schema({
    _id: Number, // the address of the course: /courses/3
    order,
    title: required(String),
    shortTitle: String,
    category: required(String), // id in client/src/content/courses.js
    type: { type: String, enum: ['live', 'offline', 'video', 'free'], required: true },
    label: { type: String, enum: ['best', 'new'] },
    image: required(String),
    mentor: required(twoLanguages),
    rating: { type: Number, min: 0, max: 5, required: true },
    reviews: { type: Number, default: 0 }, // how many reviews
    students: { type: Number, default: 0 },
    classes: required(Number),
    months: required(Number),
    price: { type: Number, min: 0, required: true }, // 0 for a free course
    oldPrice: { type: Number, min: 0, required: true },
    addedOrder: required(Number), // a bigger number means a newer course
    searchWords: String,
});

export const Course = model('Course', courseSchema);
