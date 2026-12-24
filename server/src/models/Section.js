import { model, Schema } from '../database/index.js';

/* A section that was changed in the dashboard. A section without a document here
   shows its first content: content/defaults.js */
const sectionSchema = new Schema(
    {
        _id: String, // a name of content/defaults.js, such as "hero"
        content: { type: Schema.Types.Mixed, required: true },
        changedBy: { type: Schema.Types.ObjectId, ref: 'User' },
    },
    { timestamps: true, minimize: false }
);

export const Section = model('Section', sectionSchema);
