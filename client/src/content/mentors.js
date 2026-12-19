/* Mentors page and the page of one mentor. The mentors are in the database */

export const mentorsPage = {
    pageTitle: {
        bn: 'আমাদের মেন্টর | প্রযুক্তির পাঠশালা ইনস্টিটিউট',
        en: 'Our Mentors | Projuktir Pathshala Institute',
    },
    title: { bn: 'অভিজ্ঞ', en: 'Our Expert' },
    titleHighlight: { bn: 'মেন্টর টিম', en: 'Mentor Team' },
    text: {
        bn: 'ইন্ডাস্ট্রিতে কাজ করা মেন্টরদের কাছ থেকে সরাসরি শিখুন, প্রয়োজনে সহযোগিতা নিন।',
        en: 'Learn directly from mentors working in the industry, and get help whenever you need it.',
    },
    viewProfile: { bn: 'প্রোফাইল দেখুন', en: 'View Profile' },
};

export const joinAsMentor = {
    title: { bn: 'মেন্টর হিসেবে যোগ দিতে চান?', en: 'Want to join as a mentor?' },
    text: {
        bn: 'আপনার দক্ষতা দিয়ে নতুনদের ক্যারিয়ার গড়তে সাহায্য করুন। শিক্ষক হিসেবে অ্যাকাউন্ট খুলে আবেদন করুন।',
        en: 'Help newcomers build their careers with your skills. Open a teacher account to apply.',
    },
    button: {
        text: { bn: 'শিক্ষক হিসেবে আবেদন', en: 'Apply as a Teacher' },
        link: '/sign-in?mode=signup&role=teacher',
    },
};

export const mentorProfile = {
    siteName: { bn: 'প্রযুক্তির পাঠশালা ইনস্টিটিউট', en: 'Projuktir Pathshala Institute' },
    back: { bn: 'সকল মেন্টর', en: 'All Mentors' },
    about: { bn: 'পরিচিতি', en: 'About' },
    topics: { bn: 'যা শেখান', en: 'What they teach' },
    skills: { bn: 'দক্ষতা ও টুলস', en: 'Skills & Tools' },
    counselling: { text: { bn: 'ফ্রি কাউন্সেলিং নিন', en: 'Get Free Counselling' }, link: '/contact' },
    socialLinks: [
        { name: 'Facebook', icon: 'fa-brands fa-facebook-f', link: '#' },
        { name: 'LinkedIn', icon: 'fa-brands fa-linkedin-in', link: '#' },
        { name: 'YouTube', icon: 'fa-brands fa-youtube', link: '#' },
    ],
};
