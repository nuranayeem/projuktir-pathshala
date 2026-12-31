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
    removeAfter: Date, // optional: auto-remove from the website after this date & time (defaults to date)
    venue: { type: String, enum: ['online', 'offline'], required: true },
    seats: required(Number),
    seatsLeft: required(Number),
    about: twoLanguages, // optional short summary, also used for Google
    points: [twoLanguages], // what the visitor will learn
});

export const Seminar = model('Seminar', seminarSchema);
