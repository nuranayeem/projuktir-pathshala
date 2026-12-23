/* The page for an address that does not exist (404) */
export const notFoundPage = {
    pageTitle: {
        bn: 'পেজটি পাওয়া যায়নি | প্রযুক্তির পাঠশালা ইনস্টিটিউট',
        en: 'Page Not Found | Projuktir Pathshala Institute',
    },
    badge: { bn: 'ভুল ঠিকানা', en: 'Wrong address' },
    title: { bn: 'দুঃখিত, পেজটি খুঁজে পাওয়া যায়নি', en: 'Sorry, we could not find this page' },
    text: {
        bn: 'আপনি যে পেজটি খুঁজছেন সেটি হয়তো সরিয়ে ফেলা হয়েছে, নাম বদলেছে অথবা ঠিকানাটি ভুল লেখা হয়েছে।',
        en: 'The page you are looking for may have been moved or renamed, or the address may be wrong.',
    },
    homeButton: { bn: 'হোম পেজে যান', en: 'Go to Home' },
    coursesButton: { bn: 'সকল কোর্স দেখুন', en: 'See All Courses' },
    linksTitle: { bn: 'হয়তো আপনি এগুলো খুঁজছেন', en: 'Maybe you are looking for' },
    links: [
        { icon: 'fa-solid fa-book-open', text: { bn: 'কোর্সসমূহ', en: 'Courses' }, link: '/courses' },
        { icon: 'fa-solid fa-gift', text: { bn: 'অফার', en: 'Offers' }, link: '/offers' },
        { icon: 'fa-solid fa-newspaper', text: { bn: 'ব্লগ', en: 'Blog' }, link: '/blog' },
        { icon: 'fa-solid fa-headset', text: { bn: 'যোগাযোগ', en: 'Contact' }, link: '/contact' },
    ],
};
