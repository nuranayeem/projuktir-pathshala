import { model, Schema } from '../database/index.js';
import { file, order, required, requiredFile, twoLanguages } from './parts.js';

const moduleSchema = new Schema({ title: required(String), lessons: [String] }, { _id: false });

/* What the course teaches. A field that is not here comes from the category: the categoryDetails section */
const detailsSchema = new Schema(
    {
        description: twoLanguages,
        learn: { type: [twoLanguages], default: undefined },
        tools: { type: [String], default: undefined }, // the logos are in the toolLogos section
        modules: { type: [moduleSchema], default: undefined },
        jobs: { type: [twoLanguages], default: undefined },
    },
    { _id: false }
);

const courseSchema = new Schema({
    _id: Number, // the address of the course: /courses/3
    order,
    title: required(String),
    shortTitle: String,
    category: required(String), // id in the courseCategories section
    type: { type: String, enum: ['live', 'offline', 'video', 'free'], required: true },
    label: { type: String, enum: ['best', 'new'] },
    image: requiredFile,
    mentor: required(twoLanguages),
    rating: { type: Number, min: 0, max: 5, required: true },
    reviews: { type: Number, default: 0 }, // how many reviews
    students: { type: Number, default: 0 },
    classes: required(Number),
    months: required(Number),
    days: Number, // instead of the months, for a course that is shorter than one
    price: { type: Number, min: 0, required: true }, // 0 for a free course
    oldPrice: { type: Number, min: 0, required: true },
    addedOrder: { type: Number, default: Date.now }, // a bigger number means a newer course
    searchWords: String,
    video: file, // at the top of the page. Without it: the video of the overview section
    freeVideos: [file], // of the free lessons, in their order. Without it: the curriculum section
    details: detailsSchema,
});

export const Course = model('Course', courseSchema);
