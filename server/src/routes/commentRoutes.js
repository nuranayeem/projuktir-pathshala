import { Router } from 'express';
import { addComment, deleteComment, getComments, likeComment } from '../controllers/commentController.js';
import { checkId } from '../middleware/checkId.js';
import { limit } from '../middleware/rateLimit.js';

export const commentRoutes = Router();

commentRoutes.get('/', getComments);
commentRoutes.post('/', limit(10, 10), addComment);
commentRoutes.put('/:id/like', limit(100, 10), checkId, likeComment);
commentRoutes.delete('/:id', checkId, deleteComment);
