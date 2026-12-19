/* Page and popup of a seminar: /seminars/graphic-design. The seminars are in the database */

export const seminarPage = {
    siteName: {
        bn: 'ফ্রি সেমিনার | প্রযুক্তির পাঠশালা ইনস্টিটিউট',
        en: 'Free Seminar | Projuktir Pathshala Institute',
    },
    allSeminars: { text: { bn: 'ফ্রি সেমিনার', en: 'Free seminars' }, link: '/#seminar' },
    label: { bn: 'ফ্রি সেমিনার', en: 'Free seminar' },
    close: { bn: 'বন্ধ করুন', en: 'Close' },
    date: { bn: 'তারিখ', en: 'Date' },
    time: { bn: 'সময়', en: 'Time' },
    venue: { bn: 'ভেন্যু', en: 'Venue' },
    venues: {
        online: { bn: 'অনলাইন লাইভ', en: 'Online live' },
        offline: { bn: 'উত্তরা ক্যাম্পাস, ঢাকা', en: 'Uttara campus, Dhaka' },
    },
    mentor: { bn: 'মেন্টর', en: 'Mentor' },
    pointsTitle: { bn: 'সেমিনারে যা জানবেন', en: 'What you will learn' },
    courseLink: { bn: 'এই বিষয়ের কোর্সটি দেখুন', en: 'See the course on this topic' },
};

export const seminarForm = {
    title: { bn: 'ফ্রি রেজিস্ট্রেশন', en: 'Free registration' },
    text: {
        bn: 'নাম ও মোবাইল নম্বর দিন, সেমিনারের বিস্তারিত আমরা জানিয়ে দেব।',
        en: 'Leave your name and mobile number and we will send you the details.',
    },
    button: { bn: 'রেজিস্ট্রেশন করুন', en: 'Register now' },
    done: {
        title: { bn: 'রেজিস্ট্রেশন হয়েছে!', en: 'You are registered!' },
        text: {
            bn: 'ধন্যবাদ। সেমিনারের আগে আমরা আপনার সাথে যোগাযোগ করব।',
            en: 'Thank you. We will contact you before the seminar.',
        },
    },
    over: {
        title: { bn: 'রেজিস্ট্রেশন শেষ', en: 'Registration is closed' },
        text: {
            bn: 'এই সেমিনারটি শুরু হয়ে গেছে বা শেষ হয়েছে। পরের সেমিনারের তারিখ জানতে যোগাযোগ করুন।',
            en: 'This seminar has started or is over. Contact us for the next date.',
        },
        button: { text: { bn: 'যোগাযোগ করুন', en: 'Contact us' }, link: '/contact' },
    },
};
