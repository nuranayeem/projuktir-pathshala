import { Router } from 'express';
import { sendMessage } from '../controllers/messageController.js';
import { limit } from '../middleware/rateLimit.js';

export const messageRoutes = Router();

messageRoutes.post('/', limit(5, 10), sendMessage);
