import { model, Schema } from 'mongoose';
import { order, required, twoLanguages } from './parts.js';

const mentorSchema = new Schema({
    _id: String, // the address of the profile: /mentors/hasan
    order,
    name: required(twoLanguages),
    role: required(twoLanguages),
    subject: required(twoLanguages),
    image: required(String),
    color: { type: String, enum: ['blue', 'red', 'dark', 'dark-red'], default: 'blue' }, // behind the photo
    about: required(twoLanguages),
    topics: [twoLanguages],
    skills: [String], // the logos are in client/src/content/toolLogos.js
});

export const Mentor = model('Mentor', mentorSchema);
