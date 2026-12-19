const BANGLA_DIGITS = '০১২৩৪৫৬৭৮৯';

/* ০১৭ becomes 017, so visitors can type numbers in Bangla too */
export function toEnglishDigits(text) {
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
