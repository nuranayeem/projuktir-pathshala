import { Router } from 'express';
import { addOrder, checkCoupon, finishBkash, finishEps, getMethods, getMyOrders } from '../controllers/orderController.js';
import { limit } from '../middleware/rateLimit.js';
import { requireUser } from '../middleware/requireUser.js';

export const orderRoutes = Router();

orderRoutes.get('/', requireUser, getMyOrders);
orderRoutes.get('/methods', requireUser, getMethods);
orderRoutes.post('/', limit(20, 10), requireUser, addOrder);
orderRoutes.all('/eps/:transactionId{/:result}', limit(60, 10), finishEps); // EPS sends the student back here
orderRoutes.get('/bkash/:transactionId', limit(60, 10), finishBkash);
orderRoutes.post('/coupon', limit(30, 10), checkCoupon);
