import { Router } from 'express';
import { getAccount, getDashboard, signIn, signOut, signUp } from '../controllers/accountController.js';
import { limit } from '../middleware/rateLimit.js';
import { requireUser } from '../middleware/requireUser.js';

export const accountRoutes = Router();

accountRoutes.get('/', getAccount);
accountRoutes.post('/sign-up', limit(10, 60), signUp);
accountRoutes.post('/sign-in', limit(10, 15), signIn);
accountRoutes.post('/sign-out', signOut);
accountRoutes.post('/dashboard', limit(60, 15), requireUser, getDashboard);
