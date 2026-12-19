import { Router } from 'express';
import { isValidObjectId } from 'mongoose';
import { ApiError } from '../middleware/errors.js';
import { limit } from '../middleware/limit.js';
import { getVisitor, readVisitor } from '../middleware/visitor.js';
import { messages } from '../messages.js';
import { Comment } from '../models/Comment.js';
import { Post } from '../models/Post.js';
import { checkForm, email, optional, text } from '../utils/checkForm.js';

export const commentRoutes = Router();

/* What the browser gets. The secret number and the email of the writer stay here */
function toPublic(comment, visitor) {
    return {
        id: comment._id,
        name: comment.name,
        text: comment.text,
        time: comment.time,
        replyTo: comment.replyTo,
        mentor: comment.mentor,
        likes: comment.startLikes + comment.likedBy.length,
        isLiked: Boolean(visitor) && comment.likedBy.includes(visitor),
        isMine: Boolean(visitor) && comment.visitor === visitor,
    };
}

async function findPost(id) {
    const post = await Post.exists({ _id: String(id) });
    if (!post) throw new ApiError(404, messages.notFound);
}

function checkId(request, response, next) {
    if (!isValidObjectId(request.params.id)) throw new ApiError(404, messages.notFound);
    next();
}

/* GET /api/comments?post=ai-future: the oldest comment first */
commentRoutes.get('/', async (request, response) => {
    const visitor = readVisitor(request);
    const comments = await Comment.find({ post: String(request.query.post) }).sort({ time: 1 }).lean();

    response.json({ comments: comments.map((comment) => toPublic(comment, visitor)) });
});

/* POST /api/comments  { post, name, email, message } */
commentRoutes.post('/', limit(10, 10), async (request, response) => {
    const form = checkForm(request.body, {
        post: text(1, 100),
        name: text(2, 60),
        email: optional(email),
        message: text(3, 1500),
    });
    await findPost(form.post);

    const visitor = getVisitor(request, response);
    const comment = await Comment.create({
        post: form.post,
        name: { bn: form.name, en: form.name },
        text: { bn: form.message, en: form.message },
        email: form.email,
        visitor,
    });

    response.status(201).json({ comment: toPublic(comment, visitor) });
});

/* PUT /api/comments/:id/like  { isLiked } */
commentRoutes.put('/:id/like', limit(100, 10), checkId, async (request, response) => {
    const visitor = getVisitor(request, response);
    const change = request.body?.isLiked === true ? '$addToSet' : '$pull';

    const comment = await Comment.findByIdAndUpdate(
        request.params.id,
        { [change]: { likedBy: visitor } },
        { returnDocument: 'after' }
    );
    if (!comment) throw new ApiError(404, messages.notFound);

    response.json({ comment: toPublic(comment, visitor) });
});

/* DELETE /api/comments/:id: only by the visitor who wrote it */
commentRoutes.delete('/:id', checkId, async (request, response) => {
    const visitor = readVisitor(request);
    const { deletedCount } = visitor
        ? await Comment.deleteOne({ _id: request.params.id, visitor })
        : { deletedCount: 0 };

    if (deletedCount === 0) throw new ApiError(404, messages.notFound);
    response.json({});
});
