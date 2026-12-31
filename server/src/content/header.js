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
        link: '/',
    },
    {
        text: { bn: 'সকল কোর্স', en: 'All Courses' },
        link: '/courses',
        submenu: [
            {
                text: { bn: 'সকল কোর্স', en: 'All Courses' },
                link: '/courses',
                icon: 'fa-solid fa-layer-group',
            },
            {
                text: { bn: 'আইটি লাইভ কোর্স', en: 'IT Live Courses' },
                link: '/courses?type=live',
            },
            {
                text: { bn: 'রেকর্ডেড কোর্স', en: 'Recorded Courses' },
                link: '/courses?type=video',
            },
            {
                text: { bn: 'ফ্রি কোর্স', en: 'Free Courses' },
                link: '/courses?type=free',
            },
            {
                text: { bn: 'ইন্ডাস্ট্রিয়াল অ্যাটাচমেন্ট', en: 'Industrial Attachment' },
                link: '#',
            },
        ],
    },
    {
        text: { bn: 'অফার', en: 'Offers' },
        link: '/offers',
    },
    {
        text: { bn: 'আপকামিং', en: 'Upcoming' },
        link: '#',
        submenu: [
            {
                text: { bn: 'আপকামিং ব্যাচ', en: 'Upcoming Batches' },
                link: '/batches',
            },
            {
                text: { bn: 'আপকামিং সেমিনার', en: 'Upcoming Seminars' },
                link: '/seminars',
            },
        ],
    },
    {
        text: { bn: 'আমাদের সম্পর্কে', en: 'About Us' },
        link: '/about',
    },
    {
        text: { bn: 'যোগাযোগ', en: 'Contact' },
        link: '/contact',
    },
];

export const languages = [
    {
        code: 'en',
        name: 'English',
        flag: '/images/flags/us.svg',
    },
    {
        code: 'bn',
        name: 'বাংলা',
        flag: '/images/flags/bd.svg',
    },
];

export const headerText = {
    signIn: { bn: 'সাইন ইন', en: 'Sign In' },
    signInLink: '/sign-in',
    cart: { bn: 'কার্ট', en: 'Cart' },
    account: { bn: 'অ্যাকাউন্ট', en: 'Account' },
    menu: { bn: 'মেনু', en: 'Menu' },
    // For who is signed in. page: which page of the dashboard opens, see server/src/utils/dashboard.js
    accountMenu: [
        {
            text: { bn: 'ড্যাশবোর্ড', en: 'Dashboard' },
            link: '/dashboard',
            icon: 'fa-solid fa-table-cells-large',
            color: '#6d4aff',
        },
        {
            text: { bn: 'আমার কোর্স', en: 'My Courses' },
            link: '/dashboard?page=my-courses',
            icon: 'fa-solid fa-book-open',
            color: '#12b5d6',
        },
        {
            text: { bn: 'সার্টিফিকেট', en: 'Certificates' },
            link: '/dashboard?page=certificates',
            icon: 'fa-solid fa-trophy',
            color: '#f5b301',
        },
        {
            text: { bn: 'সেটিংস', en: 'Settings' },
            link: '/dashboard?page=settings',
            icon: 'fa-solid fa-gear',
            color: '#6b7280',
        },
    ],
    logOut: { bn: 'লগ আউট', en: 'Logout' },
};
