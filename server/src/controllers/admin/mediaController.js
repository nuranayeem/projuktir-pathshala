import { unlink } from 'node:fs/promises';
import { basename, join } from 'node:path';
import { del, head, put } from '@vercel/blob';
import { handleUpload } from '@vercel/blob/client';
import { config } from '../../config/env.js';
import { messages } from '../../constants/messages.js';
import { ALLOWED_TYPES, getFileKind, makeFileName, MAX_SIZE } from '../../middleware/upload.js';
import { Media } from '../../models/Media.js';
import { ApiError } from '../../utils/ApiError.js';
import { getSiteContent } from '../../utils/siteContent.js';
import { toPlain } from '../../utils/toPlain.js';

/* The files are in the uploads folder on a normal server, and in Vercel Blob on Vercel */

async function saveMedia(response, { name, url, kind, size }) {
    const media = await Media.create({ name, url, kind, size });
    response.status(201).json({ item: toPlain(media.toObject()) });
}

/* POST /api/admin/media: a form with one "file". The answer has the url for the content */
export async function addMedia(request, response) {
    const { file } = request;
    if (!file) throw new ApiError(400, messages.noFile);

    const kind = getFileKind(file);
    if (file.size > MAX_SIZE[kind]) {
        if (file.path) await unlink(file.path);
        throw new ApiError(413, messages.bigFile);
    }

    let url = `/uploads/${file.filename}`;
    if (config.useBlob) {
        const blob = await put(`uploads/${makeFileName(file.mimetype)}`, file.buffer, {
            access: 'public',
            contentType: file.mimetype,
            addRandomSuffix: false,
        });
        url = blob.url;
    }

    await saveMedia(response, { name: file.originalname, url, kind, size: file.size });
}

function requireBlob() {
    if (!config.useBlob) throw new ApiError(404, messages.notFound);
}

/* POST /api/admin/media/upload-token: only on Vercel. upload() of @vercel/blob/client asks here
   for permission, then the browser sends the file straight to Vercel Blob (also big videos) */
export async function getUploadToken(request, response) {
    requireBlob();

    try {
        const answer = await handleUpload({
            body: request.body,
            request,
            onBeforeGenerateToken: async () => ({
                allowedContentTypes: ALLOWED_TYPES,
                maximumSizeInBytes: MAX_SIZE.video,
                addRandomSuffix: true,
            }),
        });
        response.json(answer);
    } catch (error) {
        throw new ApiError(400, { bn: error.message, en: error.message });
    }
}

/* POST /api/admin/media/blob  { url, name }: only on Vercel. Saves a file that upload() sent to
   Vercel Blob in the list of media, like POST /api/admin/media */
export async function addBlobMedia(request, response) {
    requireBlob();

    const { url, name } = request.body ?? {};
    if (typeof url !== 'string' || !url.startsWith('https://')) throw new ApiError(400, messages.noFile);

    let blob;
    try {
        blob = await head(url); // only a file of our own store is found
    } catch {
        throw new ApiError(400, messages.noFile);
    }

    if (!ALLOWED_TYPES.includes(blob.contentType)) {
        await del(blob.url);
        throw new ApiError(400, messages.wrongFileType);
    }

    const kind = getFileKind({ mimetype: blob.contentType });
    if (blob.size > MAX_SIZE[kind]) {
        await del(blob.url);
        throw new ApiError(413, messages.bigFile);
    }

    const fileName =
        typeof name === 'string' && name.trim() ? name.trim().slice(0, 200) : basename(blob.pathname);
    await saveMedia(response, { name: fileName, url: blob.url, kind, size: blob.size });
}

/* DELETE /api/admin/media/:id: not while the website shows it */
export async function deleteMedia(request, response) {
    const media = await Media.findById(request.params.id);
    if (!media) throw new ApiError(404, messages.notFound);

    const content = JSON.stringify(await getSiteContent());
    if (content.includes(media.url)) throw new ApiError(409, messages.inUse);

    await media.deleteOne();

    if (media.url.startsWith('https://')) {
        if (config.useBlob) await del(media.url);
        return response.json({});
    }

    await unlink(join(config.uploadsFolder, basename(media.url))).catch((error) => {
        if (error.code !== 'ENOENT') throw error; // the file is already gone
    });
    response.json({});
}
