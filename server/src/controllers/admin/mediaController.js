import { unlink } from 'node:fs/promises';
import { basename, join } from 'node:path';
import { config } from '../../config/env.js';
import { messages } from '../../constants/messages.js';
import { getFileKind, MAX_SIZE } from '../../middleware/upload.js';
import { Media } from '../../models/Media.js';
import { ApiError } from '../../utils/ApiError.js';
import { getSiteContent } from '../../utils/siteContent.js';
import { toPlain } from '../../utils/toPlain.js';

/* POST /api/admin/media: a form with one "file". The answer has the url for the content */
export async function addMedia(request, response) {
    const { file } = request;
    if (!file) throw new ApiError(400, messages.noFile);

    const kind = getFileKind(file);
    if (file.size > MAX_SIZE[kind]) {
        await unlink(file.path);
        throw new ApiError(413, messages.bigFile);
    }

    const media = await Media.create({
        name: file.originalname,
        url: `/uploads/${file.filename}`,
        kind,
        size: file.size,
    });
    response.status(201).json({ item: toPlain(media.toObject()) });
}

/* DELETE /api/admin/media/:id: not while the website shows it */
export async function deleteMedia(request, response) {
    const media = await Media.findById(request.params.id);
    if (!media) throw new ApiError(404, messages.notFound);

    const content = JSON.stringify(await getSiteContent());
    if (content.includes(media.url)) throw new ApiError(409, messages.inUse);

    await media.deleteOne();
    await unlink(join(config.uploadsFolder, basename(media.url))).catch((error) => {
        if (error.code !== 'ENOENT') throw error; // the file is already gone
    });
    response.json({});
}
