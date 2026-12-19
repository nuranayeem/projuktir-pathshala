/* Offers page. The offers are in the database: server/src/models/Offer.js */
export const offersPage = {
    pageTitle: {
        bn: 'সিজনাল অফার | প্রযুক্তির পাঠশালা ইনস্টিটিউট',
        en: 'Seasonal Offers | Projuktir Pathshala Institute',
    },
    listTitle: { bn: 'সব সিজনাল অফার', en: 'All Seasonal Offers' },
    listText: {
        bn: 'চলমান অফারে এখনই ভর্তি হোন, আসন্ন অফারের রিমাইন্ডার নিন — কোনো সুযোগই যেন মিস না হয়।',
        en: 'Enroll in a live offer now, or set a reminder for the next one — never miss a chance.',
    },
    statuses: {
        live: { bn: 'এখন চলছে', en: 'Live now' },
        soon: { bn: 'আসন্ন', en: 'Coming soon' },
        ended: { bn: 'শেষ হয়েছে', en: 'Ended' },
    },
    nextOffer: { bn: 'পরবর্তী অফার', en: 'Next offer' },
    tabs: [
        { id: 'all', icon: 'fa-solid fa-layer-group', text: { bn: 'সব অফার', en: 'All offers' } },
        { id: 'live', icon: 'fa-solid fa-fire', text: { bn: 'এখন চলছে', en: 'Live now' } },
        { id: 'soon', icon: 'fa-solid fa-hourglass-half', text: { bn: 'আসন্ন', en: 'Coming soon' } },
        { id: 'ended', icon: 'fa-solid fa-clock-rotate-left', text: { bn: 'শেষ হয়েছে', en: 'Ended' } },
    ],
    discount: { bn: 'ছাড়', en: 'OFF' },
    discountUpTo: { bn: 'পর্যন্ত ছাড়', en: 'off, up to' },
    endsIn: { bn: 'অফার শেষ হতে বাকি', en: 'Offer ends in' },
    startsIn: { bn: 'অফার শুরু হতে বাকি', en: 'Offer starts in' },
    timeNames: {
        days: { bn: 'দিন', en: 'Days' },
        hours: { bn: 'ঘণ্টা', en: 'Hours' },
        minutes: { bn: 'মিনিট', en: 'Mins' },
        seconds: { bn: 'সেকেন্ড', en: 'Secs' },
    },
    enroll: { bn: 'অফারে ভর্তি হোন', en: 'Enroll with offer' },
    copy: { bn: 'কপি করুন', en: 'Copy' },
    copied: { bn: 'কুপন কোড {code} কপি হয়েছে!', en: 'Coupon code {code} copied!' },
    couponSoon: { bn: 'কুপন খুলবে প্রথম দিন', en: 'Coupon opens on day one' },
    couponExpired: { bn: 'কুপনের মেয়াদ শেষ', en: 'Coupon expired' },
    comesAgain: { bn: 'আবার আসবে', en: 'Back next year' },
    remind: { bn: 'রিমাইন্ডার নিন', en: 'Get a reminder' },
    reminded: { bn: 'রিমাইন্ডার সেট হয়েছে', en: 'Reminder set' },
    reminderOn: {
        bn: 'অফার শুরু হলে আপনাকে মনে করিয়ে দেওয়া হবে 🔔',
        en: 'We will remind you when this offer starts 🔔',
    },
    reminderOff: { bn: 'রিমাইন্ডার বাদ দেওয়া হয়েছে', en: 'Reminder removed' },
    nothingFound: { bn: 'এই নামে কোনো অফার পাওয়া যায়নি।', en: 'No offers match your search.' },
    coursesTitle: { bn: 'অফারে জনপ্রিয় কোর্সগুলো', en: 'Popular Courses in the Offer' },
    coursesText: {
        bn: 'চলমান অফারের কুপন কোড এই সব কোর্সেই কাজ করবে।',
        en: 'The live offer coupon code works on all of these courses.',
    },
    allCoursesButton: { text: { bn: 'সকল কোর্স দেখুন', en: 'View All Courses' }, link: '/courses' },
};
