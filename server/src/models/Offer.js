import { model, Schema } from '../database/index.js';
import { order, required, requiredFile, twoLanguages } from './parts.js';

function makePeriod(pattern) {
    const day = { type: String, match: pattern, required: true };
    return new Schema({ start: day, end: day }, { _id: false });
}

const percent = { type: Number, min: 0, max: 100 };
const modeDiscountsSchema = new Schema(
    { online: percent, offline: percent, recorded: percent },
    { _id: false }
);

/* A seasonal offer. It has "everyYear" or "dates" */
const offerSchema = new Schema({
    _id: String,
    order,
    everyYear: makePeriod(/^\d{2}-\d{2}$/), // month-day: { start: '12-01', end: '12-31' }
    dates: { type: [makePeriod(/^\d{4}-\d{2}-\d{2}$/)], default: undefined }, // exact days, for Eid and others that move
    photo: requiredFile,
    photoPosition: String,
    colors: { type: [String], validate: (colors) => colors.length === 2 }, // two colours
    discount: { type: Number, min: 0, max: 100, required: true },
    isUpTo: Boolean, // true: "up to 50% off"
    modeDiscounts: modeDiscountsSchema, // when online, offline and recorded do not get the same discount
    coupon: { type: String, uppercase: true, trim: true, required: true },
    name: required(twoLanguages),
    text: required(twoLanguages),
    points: [twoLanguages],
});

/* The page has to know when the offer runs */
offerSchema.pre('validate', function () {
    if (!this.everyYear && !this.dates?.length) this.invalidate('everyYear', 'everyYear or dates');
});

export const Offer = model('Offer', offerSchema);
