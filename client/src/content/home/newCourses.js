/* Home page > New courses.
   The courses come from content/courses.js. A tab shows one category, or the titles with one word. */

export const newCourses = {
    title: {
        bn: 'প্রযুক্তির সঙ্গে তাল মিলিয়ে আপডেট রাখুন নিজের দক্ষতা!',
        en: 'Keep Your Skills Up to Date with Technology!',
    },
    text: {
        bn: 'AI ও আধুনিক প্রযুক্তির নতুন সম্ভাবনার সঙ্গে পরিচিত হতে প্রযুক্তির পাঠশালায় সবশেষে যোগ হওয়া কোর্সগুলো দেখে নিন।',
        en: 'Explore the latest courses added at Projuktir Pathshala to get to know the new possibilities of AI and modern technology.',
    },
    coursesInFirstTab: 9,
    tabs: [
        {
            icon: 'fa-solid fa-layer-group',
            text: { bn: 'সকল কোর্স', en: 'All Courses' },
        },
        {
            icon: 'fa-solid fa-desktop',
            text: { bn: 'কম্পিউটার বেসিক', en: 'Computer Basic' },
            category: 'it',
        },
        {
            icon: 'fa-solid fa-bullhorn',
            text: { bn: 'ডিজিটাল মার্কেটিং', en: 'Digital Marketing' },
            category: 'marketing',
        },
        {
            icon: 'fa-solid fa-pen-nib',
            text: { bn: 'গ্রাফিক ডিজাইন', en: 'Graphic Design' },
            category: 'design',
        },
        {
            icon: 'fa-brands fa-wordpress',
            text: { bn: 'ওয়ার্ডপ্রেস', en: 'WordPress' },
            titleWord: 'WordPress',
        },
        {
            icon: 'fa-solid fa-microchip',
            text: { bn: 'এআই ও অটোমেশন', en: 'AI & Automation' },
            category: 'ai',
        },
    ],
    button: {
        text: { bn: 'সকল কোর্স দেখুন', en: 'View All Courses' },
        link: 'courses.html',
    },
};
