import { Router } from 'express';
import {
    askVerifyEmail,
    forgotPassword,
    getAccount,
    getDashboard,
    getPhoto,
    resetPassword,
    signIn,
    signInFromDashboard,
    signOut,
    signUp,
    verifyEmail,
} from '../controllers/accountController.js';
import { addToWishlist, removeFromWishlist } from '../controllers/wishlistController.js';
import { limit } from '../middleware/rateLimit.js';
import { requireUser } from '../middleware/requireUser.js';

export const accountRoutes = Router();

accountRoutes.get('/', getAccount);
accountRoutes.get('/photo', requireUser, getPhoto);
accountRoutes.post('/sign-up', limit(10, 60), signUp);
accountRoutes.post('/sign-in', limit(10, 15), signIn);
accountRoutes.post('/from-dashboard', limit(60, 15), signInFromDashboard);
accountRoutes.post('/sign-out', signOut);
accountRoutes.post('/forgot-password', limit(5, 15), forgotPassword);
accountRoutes.post('/reset-password', limit(10, 15), resetPassword);
accountRoutes.post('/verify-email', limit(10, 15), verifyEmail);
accountRoutes.post('/verify-email/send', limit(5, 15), requireUser, askVerifyEmail);
accountRoutes.post('/dashboard', limit(60, 15), requireUser, getDashboard);
accountRoutes
    .route('/wishlist/:courseId')
    .all(limit(120, 15), requireUser)
    .put(addToWishlist)
    .delete(removeFromWishlist);
