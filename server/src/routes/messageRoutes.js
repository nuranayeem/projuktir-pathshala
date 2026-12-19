import { Router } from 'express';
import { limit } from '../middleware/limit.js';
import { Message } from '../models/Message.js';
import { checkForm, email, optional, phone, text } from '../utils/checkForm.js';

export const messageRoutes = Router();

/* POST /api/messages: the form on the contact page */
messageRoutes.post('/', limit(5, 10), async (request, response) => {
    const form = checkForm(request.body, {
        name: text(2, 60),
        phone,
        email: optional(email),
        subject: text(1, 60),
        message: text(5, 3000),
    });

    await Message.create(form);
    response.status(201).json({});
});
