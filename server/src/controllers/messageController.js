import { Message } from '../models/Message.js';
import { checkForm, email, optional, phone, text } from '../utils/checkForm.js';
import { sendMessageNotice } from '../utils/emails.js';

/* POST /api/messages: the form on the contact page. The office gets it by email, and the visitor a thank you */
export async function sendMessage(request, response) {
    const form = checkForm(request.body, {
        name: text(2, 60),
        phone,
        email: optional(email),
        subject: text(1, 60),
        message: text(5, 3000),
    });

    await Message.create(form);
    sendMessageNotice(request, form);
    response.status(201).json({});
}
