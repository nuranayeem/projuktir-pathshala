import { messages } from '../constants/messages.js';
import { Registration } from '../models/Registration.js';
import { Seminar } from '../models/Seminar.js';
import { ApiError } from '../utils/ApiError.js';
import { checkForm, email, optional, phone, text } from '../utils/checkForm.js';

/* POST /api/registrations  { seminar, name, phone, email }. The same phone again is no problem */
export async function addRegistration(request, response) {
    const form = checkForm(request.body, {
        seminar: text(1, 100),
        name: text(2, 60),
        phone,
        email: optional(email),
    });

    const seminar = await Seminar.findById(form.seminar);
    if (!seminar) throw new ApiError(404, messages.notFound);
    if (seminar.date <= new Date()) throw new ApiError(409, messages.seminarOver);

    await Registration.updateOne(
        { seminar: seminar.id, seminarDate: seminar.date, phone: form.phone },
        { $setOnInsert: { name: form.name, email: form.email } },
        { upsert: true }
    );
    response.status(201).json({});
}
