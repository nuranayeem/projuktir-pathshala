import { model, Schema } from '../database/index.js';
import { file, twoLanguages } from './parts.js';

/* What the dashboard chose for a page or a section of a page. Without a document here it is live.
   The places: content/layout.js */
const placeSchema = new Schema(
    {
        _id: String, // "blog" is a page, "home.hero" a section of a page
        status: { type: String, enum: ['live', 'hidden', 'deleted'], default: 'live' },
        description: twoLanguages, // pages: the text under the link on Google
        image: file, // pages: the picture of a shared link
        changedBy: { type: Schema.Types.ObjectId, ref: 'User' },
    },
    { timestamps: true }
);

export const Place = model('Place', placeSchema);
