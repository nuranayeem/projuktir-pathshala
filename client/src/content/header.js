/* Moving strip, main menu and header buttons */

export const tickerItems = [
    {
        icon: 'fa-solid fa-phone',
        text: {
            bn: 'ভর্তি ও কোর্সের বিস্তারিত জানতে যোগাযোগ করুন',
            en: 'Contact Us for Admission & Course Details',
        },
    },
    {
        icon: 'fa-solid fa-gift',
        text: { bn: '১২.১২ — আসছে একটি বিশেষ ইভেন্ট!', en: '12.12 — A Special Event Is Coming!' },
    },
    {
        icon: 'fa-solid fa-graduation-cap',
        text: { bn: '১১টি প্রফেশনাল কোর্স', en: '11 Professional Courses' },
    },
    {
        icon: 'fa-solid fa-laptop',
        text: { bn: 'অফলাইন · অনলাইন · রেকর্ডেড', en: 'Offline · Online · Recorded' },
    },
];

export const menuItems = [
    {
        text: { bn: 'হোম', en: 'Home' },
        link: 'index.html',
    },
    {
        text: { bn: 'সকল কোর্স', en: 'All Courses' },
        link: 'courses.html',
        submenu: [
            {
                text: { bn: 'সকল কোর্স', en: 'All Courses' },
                link: 'courses.html',
                icon: 'fa-solid fa-layer-group',
            },
            {
                text: { bn: 'আইটি লাইভ কোর্স', en: 'IT Live Courses' },
                link: 'courses.html?type=live',
            },
            {
                text: { bn: 'রেকর্ডেড কোর্স', en: 'Recorded Courses' },
                link: 'courses.html?type=video',
            },
            {
                text: { bn: 'ফ্রি কোর্স', en: 'Free Courses' },
                link: 'courses.html?type=free',
            },
            {
                text: { bn: 'ইন্ডাস্ট্রিয়াল অ্যাটাচমেন্ট', en: 'Industrial Attachment' },
                link: '#',
            },
        ],
    },
    {
        text: { bn: 'অফার', en: 'Offers' },
        link: 'offers.html',
    },
    {
        text: { bn: 'আপকামিং', en: 'Upcoming' },
        link: '#',
        submenu: [
            {
                text: { bn: 'আপকামিং ব্যাচ', en: 'Upcoming Batches' },
                link: '#',
            },
            {
                text: { bn: 'আপকামিং সেমিনার', en: 'Upcoming Seminars' },
                link: 'index.html#seminar',
            },
        ],
    },
    {
        text: { bn: 'আমাদের সম্পর্কে', en: 'About Us' },
        link: 'about.html',
    },
    {
        text: { bn: 'যোগাযোগ', en: 'Contact' },
        link: 'contact.html',
    },
];

export const languages = [
    {
        code: 'bn',
        name: 'বাংলা',
        flag: '/images/flags/bd.svg',
    },
    {
        code: 'en',
        name: 'English',
        flag: '/images/flags/us.svg',
    },
];

export const headerText = {
    signIn: { bn: 'সাইন ইন', en: 'Sign In' },
    signInLink: 'auth.html',
    cart: { bn: 'কার্ট', en: 'Cart' },
    account: { bn: 'অ্যাকাউন্ট', en: 'Account' },
    menu: { bn: 'মেনু', en: 'Menu' },
};
