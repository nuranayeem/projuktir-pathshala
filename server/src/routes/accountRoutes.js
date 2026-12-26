import { Router } from 'express';
import {
    forgotPassword,
    getAccount,
    getDashboard,
    resetPassword,
    signIn,
    signOut,
    signUp,
} from '../controllers/accountController.js';
import { limit } from '../middleware/rateLimit.js';
import { requireUser } from '../middleware/requireUser.js';

export const accountRoutes = Router();

accountRoutes.get('/', getAccount);
accountRoutes.post('/sign-up', limit(10, 60), signUp);
accountRoutes.post('/sign-in', limit(10, 15), signIn);
accountRoutes.post('/sign-out', signOut);
accountRoutes.post('/forgot-password', limit(5, 15), forgotPassword);
accountRoutes.post('/reset-password', limit(10, 15), resetPassword);
accountRoutes.post('/dashboard', limit(60, 15), requireUser, getDashboard);
