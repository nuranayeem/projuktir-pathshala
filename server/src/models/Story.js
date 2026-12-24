import { model, Schema } from '../database/index.js';
import { file, order, required, requiredFile, twoLanguages } from './parts.js';

/* Success story of a student, with a video */
const storySchema = new Schema({
    order,
    courseId: { type: Number, ref: 'Course', required: true },
    title: required(twoLanguages),
    image: requiredFile,
    video: file, // without it: the sample video of the storyText section
});

export const Story = model('Story', storySchema);
