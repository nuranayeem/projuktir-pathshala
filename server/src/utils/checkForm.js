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

/* An address that Gmail can have: 6 to 30 letters and digits, with single dots between them.
   If somebody reads it can only be seen by sending an email */
export function isGmail(text) {
    return /^[a-z0-9](\.?[a-z0-9]){5,29}@gmail\.com$/i.test(text.trim());
}

/* 01711111111 or 01712345678: nobody has such a number, people type it to get past a form */
function isMadeUp(number) {
    const end = number.slice(-8);
    return /(\d)\1{6}/.test(number) || '0123456789'.includes(end) || '9876543210'.includes(end);
}

/* For accounts: only Gmail */
export function gmail(sent) {
    return isGmail(sent) ? { value: sent.toLowerCase() } : { error: messages.gmail };
}

/* For accounts: a mobile number that is not made up */
export function realPhone(sent) {
    const { value } = phone(sent);
    return value && !isMadeUp(value) ? { value } : { error: messages.phone };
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
