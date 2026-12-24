import { model, Schema } from '../database/index.js';
import { order, required, requiredFile, twoLanguages } from './parts.js';

const mentorSchema = new Schema({
    _id: String, // the address of the profile: /mentors/hasan
    order,
    name: required(twoLanguages),
    role: required(twoLanguages),
    subject: required(twoLanguages),
    image: requiredFile,
    color: { type: String, enum: ['blue', 'red', 'dark', 'dark-red'], default: 'blue' }, // behind the photo
    about: required(twoLanguages),
    topics: [twoLanguages],
    skills: [String], // the logos are in the toolLogos section
});

export const Mentor = model('Mentor', mentorSchema);
