import { Router } from 'express';
import { addSubscriber } from '../controllers/subscriberController.js';
import { limit } from '../middleware/rateLimit.js';

export const subscriberRoutes = Router();

subscriberRoutes.post('/', limit(5, 10), addSubscriber);
