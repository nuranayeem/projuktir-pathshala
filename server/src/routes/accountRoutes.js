import { Router } from 'express';
import { getAccount, signIn, signOut, signUp } from '../controllers/accountController.js';
import { limit } from '../middleware/rateLimit.js';

export const accountRoutes = Router();

accountRoutes.get('/', getAccount);
accountRoutes.post('/sign-up', limit(10, 60), signUp);
accountRoutes.post('/sign-in', limit(10, 15), signIn);
accountRoutes.post('/sign-out', signOut);
