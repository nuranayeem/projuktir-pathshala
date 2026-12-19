import { messages } from '../constants/messages.js';
import { ApiError } from './ApiError.js';

const BANGLA_DIGITS = '০১২৩৪৫৬৭৮৯';

/* Checks what a visitor sent and gives back only the fields in the rules.

   const form = checkForm(request.body, { name: text(2, 60), email: optional(email) });

   A rule gets the text of the field and gives { value } or { error }. */
export function checkForm(body, rules) {
    const values = {};
    const errors = {};

    for (const [name, rule] of Object.entries(rules)) {
        const sent = body?.[name];
        const { value, error } = rule(typeof sent === 'string' ? sent.trim() : '');

        if (error) errors[name] = error;
        else values[name] = value;
    }

    if (Object.keys(errors).length > 0) {
        throw new ApiError(400, messages.wrongFields, errors);
    }
    return values;
}

/* The field may be empty */
export function optional(rule) {
    return (sent) => (sent ? rule(sent) : { value: '' });
}

/* text(2, 60): from 2 to 60 letters */
export function text(min, max) {
    return (sent) => {
        if (sent.length < min) return { error: messages.empty };
        if (sent.length > max) return { error: messages.tooLong };
        return { value: sent };
    };
}

/* oneOf(['student', 'teacher']) */
export function oneOf(choices) {
    return (sent) => (choices.includes(sent) ? { value: sent } : { error: messages.choose });
}

export function email(sent) {
    const isCorrect = sent.length <= 100 && /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(sent);
    return isCorrect ? { value: sent.toLowerCase() } : { error: messages.email };
}

/* The number of a bKash, Nagad or Rocket payment */
export function transactionId(sent) {
    const id = sent.toUpperCase();
    return /^[A-Z0-9]{6,20}$/.test(id) ? { value: id } : { error: messages.transactionId };
}

/* Mobile number of Bangladesh. ০১৭…, +88017… and 017… are all saved as 017… */
export function phone(sent) {
    const digits = sent.replace(/[০-৯]/g, (digit) => BANGLA_DIGITS.indexOf(digit)).replace(/[\s-]/g, '');
    const number = digits.match(/^(?:\+?88)?(01[3-9]\d{8})$/)?.[1];
    return number ? { value: number } : { error: messages.phone };
}
