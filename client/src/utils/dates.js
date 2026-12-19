import { monthNames } from '../content/dates';

const BANGLA_DIGITS = '০১২৩৪৫৬৭৮৯';
const SIX_HOURS = 6 * 60 * 60 * 1000; // Bangladesh is 6 hours ahead of UTC

function toBanglaDigits(text) {
    return String(text).replace(/\d/g, (digit) => BANGLA_DIGITS[digit]);
}

/* 5 becomes "05" */
export function twoDigits(number) {
    return String(number).padStart(2, '0');
}

/* The day and the hour in Bangladesh, also for a visitor in another country */
export function getBangladeshTime(date) {
    const time = new Date(date.getTime() + SIX_HOURS);

    return {
        year: time.getUTCFullYear(),
        month: time.getUTCMonth(),
        day: time.getUTCDate(),
        weekday: time.getUTCDay(), // 0 = Sunday
        hour: time.getUTCHours(),
    };
}

/* ডিসেম্বর in Bangla, the short name Dec in English */
export function getShortMonth(date) {
    const month = monthNames[date.getMonth()];
    return { bn: month.bn, en: month.en.slice(0, 3) };
}

/* ১৫ ডিসেম্বর ২০২৬ and 15 December 2026 */
export function getDateText(date) {
    const { day, month, year } = getBangladeshTime(new Date(date));

    return {
        bn: `${toBanglaDigits(day)} ${monthNames[month].bn} ${toBanglaDigits(year)}`,
        en: `${day} ${monthNames[month].en} ${year}`,
    };
}

/* ১ – ৩১ ডিসেম্বর ২০২৬ and 1 – 31 December 2026. What is the same is written once. */
export function getPeriodText(start, end) {
    const first = getBangladeshTime(start);
    const last = getBangladeshTime(end);
    const isSameYear = first.year === last.year;
    const isSameMonth = isSameYear && first.month === last.month;
    const lastText = getDateText(end);

    if (isSameMonth && first.day === last.day) {
        return lastText;
    }

    function getFirstText(language) {
        const month = isSameMonth ? '' : ` ${monthNames[first.month][language]}`;
        const year = isSameYear ? '' : ` ${first.year}`;
        return first.day + month + year;
    }

    return {
        bn: `${toBanglaDigits(getFirstText('bn'))} – ${lastText.bn}`,
        en: `${getFirstText('en')} – ${lastText.en}`,
    };
}

function getPartOfDay(hour) {
    if (hour < 12) return 'সকাল';
    if (hour < 15) return 'দুপুর';
    if (hour < 17) return 'বিকাল';
    if (hour < 19) return 'সন্ধ্যা';
    return 'রাত';
}

/* রাত ৭:০০ in Bangla, 7:00 PM in English */
export function getClock(date) {
    const hour = date.getHours();
    const time = `${hour % 12 || 12}:${twoDigits(date.getMinutes())}`;

    return {
        bn: `${getPartOfDay(hour)} ${toBanglaDigits(time)}`,
        en: `${time} ${hour < 12 ? 'AM' : 'PM'}`,
    };
}
