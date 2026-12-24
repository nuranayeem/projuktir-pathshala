import { model, Schema } from '../database/index.js';
import { order, required, twoLanguages } from './parts.js';

/* A free seminar. Every seminar has its own page */
const seminarSchema = new Schema({
    _id: String, // the address of the page: /seminars/graphic-design
    order,
    courseId: { type: Number, ref: 'Course', required: true }, // the photo and the mentor come from it
    topic: required(twoLanguages), // short name for the table on the home page
    title: required(twoLanguages),
    date: { type: Date, required: true }, // day and time it starts
    venue: { type: String, enum: ['online', 'offline'], required: true },
    seats: required(Number),
    seatsLeft: required(Number),
    about: required(twoLanguages), // also the text under the link on Google
    points: [twoLanguages], // what the visitor will learn
});

export const Seminar = model('Seminar', seminarSchema);
