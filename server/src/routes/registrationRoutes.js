import { Router } from 'express';
import { addRegistration } from '../controllers/registrationController.js';
import { limit } from '../middleware/rateLimit.js';

export const registrationRoutes = Router();

registrationRoutes.post('/', limit(10, 10), addRegistration);
