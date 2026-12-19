import { model, Schema } from 'mongoose';
import { order, required, twoLanguages } from './parts.js';

const periodSchema = new Schema({ start: required(String), end: required(String) }, { _id: false });

/* A seasonal offer. It has "everyYear" or "dates" */
const offerSchema = new Schema({
    _id: String,
    order,
    everyYear: periodSchema, // month-day: { start: '12-01', end: '12-31' }
    dates: { type: [periodSchema], default: undefined }, // exact days, for Eid and others that move
    photo: required(String),
    photoPosition: String,
    colors: { type: [String], required: true }, // two colours
    discount: { type: Number, min: 0, max: 100, required: true },
    isUpTo: Boolean, // true: "up to 50% off"
    coupon: required(String),
    name: required(twoLanguages),
    text: required(twoLanguages),
    points: [twoLanguages],
});

export const Offer = model('Offer', offerSchema);
