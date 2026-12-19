import { Schema } from 'mongoose';

/* A text in two languages: { bn: 'হোম', en: 'Home' } */
export const twoLanguages = new Schema(
    {
        bn: { type: String, required: true },
        en: { type: String, required: true },
    },
    { _id: false }
);

/* The place in the list: 1 comes first */
export const order = { type: Number, default: 0 };

/* Writing it shorter: title: required(twoLanguages) */
export function required(type) {
    return { type, required: true };
}
