import { model, Schema } from '../database/index.js';

/* A picture or a video uploaded in the dashboard. The file is in the uploads folder */
const mediaSchema = new Schema(
    {
        name: { type: String, required: true }, // the name on the computer of the admin
        url: { type: String, required: true, unique: true }, // /uploads/1a2b3c.webp
        kind: { type: String, enum: ['image', 'video'], required: true },
        size: { type: Number, required: true }, // bytes
    },
    { timestamps: true }
);

export const Media = model('Media', mediaSchema, 'media');
