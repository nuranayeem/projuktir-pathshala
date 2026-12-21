import { randomBytes } from 'node:crypto';
import { mkdirSync } from 'node:fs';
import multer from 'multer';
import { config } from '../config/env.js';
import { messages } from '../constants/messages.js';
import { ApiError } from '../utils/ApiError.js';

const MEGABYTE = 1024 * 1024;

/* The ending comes from this list, never from the sent file name.
   SVG is not allowed: it can have a program inside */
const FILE_TYPES = {
    'image/jpeg': { ending: 'jpg', kind: 'image' },
    'image/png': { ending: 'png', kind: 'image' },
    'image/webp': { ending: 'webp', kind: 'image' },
    'image/gif': { ending: 'gif', kind: 'image' },
    'video/mp4': { ending: 'mp4', kind: 'video' },
    'video/webm': { ending: 'webm', kind: 'video' },
};

export const MAX_SIZE = { image: 5 * MEGABYTE, video: 100 * MEGABYTE };

/* With Vercel Blob a request can bring at most 4.5 MB. Bigger files go straight from the
   browser to Vercel Blob: POST /api/admin/media/upload-token, see docs/dashboard-api.md */
const MAX_FORM_SIZE = config.useBlob ? 4 * MEGABYTE : MAX_SIZE.video;

export const ALLOWED_TYPES = Object.keys(FILE_TYPES);

export function getFileKind(file) {
    return FILE_TYPES[file.mimetype].kind;
}

/* A new name for the file: 1a2b3c….webp */
export function makeFileName(type) {
    return `${randomBytes(12).toString('hex')}.${FILE_TYPES[type].ending}`;
}

/* On Vercel the file stays in memory and goes to Vercel Blob (mediaController.js) */
function makeStorage() {
    if (config.useBlob) return multer.memoryStorage();

    // The folder is made at the first upload, not at the start: on Vercel without a Blob store
    // the disk can not be written, and the rest of the API must still work
    return multer.diskStorage({
        destination(request, file, done) {
            try {
                mkdirSync(config.uploadsFolder, { recursive: true });
                done(null, config.uploadsFolder);
            } catch (error) {
                done(error);
            }
        },
        filename(request, file, done) {
            done(null, makeFileName(file.mimetype));
        },
    });
}

const readFile = multer({
    storage: makeStorage(),
    limits: { files: 1, fileSize: MAX_FORM_SIZE },
    defParamCharset: 'utf8', // Bangla file names
    fileFilter(request, file, done) {
        if (Object.hasOwn(FILE_TYPES, file.mimetype)) done(null, true);
        else done(new ApiError(400, messages.wrongFileType));
    },
}).single('file');

/* Saves the "file" of a form in the uploads folder and puts it in request.file */
export function uploadFile(request, response, next) {
    readFile(request, response, (error) => {
        if (error?.code === 'LIMIT_FILE_SIZE') next(new ApiError(413, messages.bigFile));
        else if (error instanceof multer.MulterError) next(new ApiError(400, messages.noFile));
        else next(error);
    });
}
