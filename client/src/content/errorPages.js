/* The texts of the two error pages.
   They are here and not in the dashboard, because the 503 page is shown when the server does not answer.

   404  an address that is not a page of the website (app/not-found.jsx)
   503  the server or the database does not answer (app/layout.jsx) */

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

export const serverErrorPage = {
    pageTitle: {
        bn: 'সাময়িকভাবে বন্ধ | প্রযুক্তির পাঠশালা ইনস্টিটিউট',
        en: 'Back Soon | Projuktir Pathshala Institute',
    },
    badge: { bn: 'সাময়িক সমস্যা', en: 'Temporary problem' },
    title: { bn: 'ওয়েবসাইটটি এই মুহূর্তে খোলা যাচ্ছে না', en: 'The website is not available right now' },
    text: {
        bn: 'আমাদের সার্ভারে সাময়িক সমস্যা হচ্ছে অথবা কাজ চলছে। কিছুক্ষণ পর আবার চেষ্টা করুন, দরকার হলে আমাদের ফোন করুন।',
        en: 'Our server has a short problem or is being worked on. Please try again in a moment, or give us a call.',
    },
    retryButton: { bn: 'আবার চেষ্টা করুন', en: 'Try Again' },
    phone: { text: { bn: '০১৭৩৩-৬৬২৪৩৫', en: '01733-662435' }, link: 'tel:+8801733662435' },
    otherLanguage: { bn: 'English', en: 'বাংলা' },
};
