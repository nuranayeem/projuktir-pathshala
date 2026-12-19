import { Router } from 'express';
import { limit } from '../middleware/limit.js';
import { Subscriber } from '../models/Subscriber.js';
import { checkForm, email } from '../utils/checkForm.js';

export const subscriberRoutes = Router();

/* POST /api/subscribers  { email }. The same email again is no problem */
subscriberRoutes.post('/', limit(5, 10), async (request, response) => {
    const form = checkForm(request.body, { email });

    await Subscriber.updateOne(form, { $setOnInsert: form }, { upsert: true });
    response.status(201).json({});
});
