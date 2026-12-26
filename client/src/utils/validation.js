const BANGLA_DIGITS = '০১২৩৪৫৬৭৮৯';

/* ০১৭ becomes 017, so visitors can type numbers in Bangla too */
function toEnglishDigits(text) {
    return text.replace(/[০-৯]/g, (digit) => BANGLA_DIGITS.indexOf(digit));
}

export function isEmail(text) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(text.trim());
}

/* Mobile number of Bangladesh, with or without +88 */
export function isPhoneNumber(text) {
    const number = toEnglishDigits(text).replace(/[\s-]/g, '');
    return /^(?:\+?88)?01[3-9]\d{8}$/.test(number);
}

/* The rules for accounts: server/src/utils/checkForm.js has the same */

/* An address that Gmail can have: 6 to 30 letters and digits, with single dots between them.
   If somebody reads it can only be seen by sending an email */
export function isGmail(text) {
    return /^[a-z0-9](\.?[a-z0-9]){5,29}@gmail\.com$/i.test(text.trim());
}

/* 01711111111 or 01712345678: nobody has such a number, people type it to get past a form */
export function isRealPhone(text) {
    const number = toEnglishDigits(text).replace(/\D/g, '').slice(-11);
    const end = number.slice(-8);
    const isMadeUp = /(\d)\1{6}/.test(number) || '0123456789'.includes(end) || '9876543210'.includes(end);
    return isPhoneNumber(text) && !isMadeUp;
}
