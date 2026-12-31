import { createHash } from 'node:crypto';
import { messages } from '../constants/messages.js';
import { getSection } from '../content/sections.js';
import { Offer } from '../models/Offer.js';
import { Order } from '../models/Order.js';
import { ApiError } from './ApiError.js';
import { askDashboard, hasDashboard } from './dashboard.js';
import { getCourses } from './lists.js';

/* The prices of an order. The browser shows the same ones (client/src/utils/courses.js),
   but only these count: a visitor can change everything in the browser. */

export const MAX_ITEMS = 20;

/* The batch a student gets now, online or offline: the first one that is open. EduEx decides which ones are. A course
   without "batches" has no numbered ones, and is always open (the same in client/src/utils/courses.js) */
function findBatch(course, mode) {
    return course.batches?.find((batch) => batch.mode === mode && batch.status === 'open');
}

/* A course is either in batches, online and offline, or recorded. Free courses are recorded */
function getModes(course) {
    const isSelfPaced = course.type === 'video' || course.type === 'free';
    return isSelfPaced ? ['recorded'] : ['online', 'offline'];
}

/* price: what the student pays, oldPrice: the regular price */
function getPrices(course, mode, batches) {
    const { price, oldPrice } = course;

    if (price === 0 || mode === 'recorded') return { price, oldPrice };

    const { extraPrice } = batches.list.find(({ id }) => id === mode);
    return { price: price + extraPrice, oldPrice: oldPrice + extraPrice };
}

/* sent: [{ courseId: 3, mode: 'online' }]. Gives the same with { title, price, oldPrice, version } */
export async function readItems(sent) {
    const items = Array.isArray(sent) ? sent : [];
    const ids = items.map((item) => item?.courseId);
    const isRight = ids.every(Number.isInteger) && new Set(ids).size === ids.length;
    if (items.length === 0 || items.length > MAX_ITEMS || !isRight) {
        throw new ApiError(400, messages.wrongCart);
    }

    const [courses, batches] = await Promise.all([getCourses(), getSection('batches')]);

    return items.map(({ courseId, mode }) => {
        const course = courses.find(({ id }) => id === courseId);
        if (!course || !getModes(course).includes(mode)) throw new ApiError(400, messages.wrongCart);
        const batch = findBatch(course, mode)?.name;
        if (course.batches && mode !== 'recorded' && !batch) throw new ApiError(409, fillTitle(messages.batchClosed, course));
        return { courseId, title: course.title, mode, ...(batch && { batch }), ...getPrices(course, mode, batches), version: getVersion(course) };
    });
}

function fillTitle({ bn, en }, { title }) {
    return { bn: bn.replace('{title}', () => title), en: en.replace('{title}', () => title) };
}

/* Another one when a module or a class is new, gone or has another name. Another order of them is no change */
function getVersion(course) {
    const modules = (course.details?.modules ?? []).map(({ title, lessons = [] }) =>
        JSON.stringify([title, lessons.map((lesson) => JSON.stringify(lesson)).sort()])
    );
    return createHash('sha256').update(JSON.stringify(modules.sort())).digest('hex').slice(0, 16);
}

/* A coupon is of an offer of the website, or of "Coupons" in EduEx.
   Gives { code, discount, discounts }: in taka, for all together and for each item */
export async function readCoupon(sent, items, user) {
    const code = String(sent).trim().toUpperCase().slice(0, 100);
    const offer = await Offer.findOne({ coupon: code }).lean();
    const discounts = offer ? useOffer(offer, items) : await useDashboardCoupon(code, items, user);
    const discount = discounts.reduce((sum, one) => sum + one, 0);

    if (discount === 0) refuseCoupon(messages.uselessCoupon);
    return { code, discount, discounts };
}

/* The coupon of an offer counts from the regular price. A price that is already lower stays */
function useOffer(offer, items) {
    if (!isRunning(offer, new Date())) refuseCoupon(messages.closedCoupon);

    return items.map(({ mode, price, oldPrice }) => {
        const percent = offer.modeDiscounts?.[mode] ?? offer.discount;
        const couponPrice = Math.round((oldPrice * (100 - percent)) / 100);
        return Math.max(0, price - couponPrice);
    });
}

/* A coupon of EduEx counts from the price of today, for its courses, and once for each student. A fixed amount
   is taken off once for the whole order */
async function useDashboardCoupon(code, items, user) {
    const { coupon } = hasDashboard ? await askDashboard('/api/site/coupon', { code }) : {};
    if (!coupon) refuseCoupon(messages.wrongCoupon);
    if (!coupon.isOpen) refuseCoupon(messages.closedCoupon);

    // An online payment that is not finished does not count: the student may come back and try again
    const orders = (await Order.find({ coupon: code }).lean()).filter(
        ({ status, payment }) => status === 'confirmed' || (status === 'pending' && payment?.method === 'cash')
    );
    if (orders.some((order) => String(order.user) === user?.id)) refuseCoupon(messages.usedCoupon);
    if (coupon.limit !== null && Math.max(orders.length, coupon.used) >= coupon.limit) refuseCoupon(messages.closedCoupon);

    let left = coupon.value;
    return items.map(({ courseId, price }) => {
        if (coupon.courseIds && !coupon.courseIds.includes(courseId)) return 0;
        if (coupon.type === 'percentage') return Math.min(price, Math.round((price * coupon.value) / 100));
        const discount = Math.min(price, Math.round(left));
        left -= discount;
        return discount;
    });
}

function refuseCoupon(message) {
    throw new ApiError(400, message, { coupon: message });
}

/* The same days as on the offers page (client/src/utils/offers.js) */
function isRunning(offer, now) {
    const isBetween = (start, end) =>
        new Date(`${start}T00:00:00+06:00`) <= now && now <= new Date(`${end}T23:59:59+06:00`);

    if (offer.dates?.length) return offer.dates.some(({ start, end }) => isBetween(start, end));

    const { start, end } = offer.everyYear;
    const thisYear = now.getFullYear();
    return [thisYear - 1, thisYear, thisYear + 1].some((year) => {
        const endYear = end < start ? year + 1 : year; // 28 December to 5 January
        return isBetween(`${year}-${start}`, `${endYear}-${end}`);
    });
}
