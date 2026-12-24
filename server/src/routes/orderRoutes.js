import { Router } from 'express';
import { addOrder, checkCoupon, getMyOrders } from '../controllers/orderController.js';
import { limit } from '../middleware/rateLimit.js';
import { requireUser } from '../middleware/requireUser.js';

export const orderRoutes = Router();

orderRoutes.get('/', requireUser, getMyOrders);
orderRoutes.post('/', limit(20, 10), requireUser, addOrder);
orderRoutes.post('/coupon', limit(30, 10), checkCoupon);
