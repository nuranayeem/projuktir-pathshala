import { Subscriber } from '../models/Subscriber.js';
import { checkForm, email } from '../utils/checkForm.js';

/* POST /api/subscribers  { email }. The same email again is no problem */
export async function addSubscriber(request, response) {
    const form = checkForm(request.body, { email });

    await Subscriber.updateOne(form, { $setOnInsert: form }, { upsert: true });
    response.status(201).json({});
}
