/* Home page > Student reviews. The reviews are in the database: server/src/models/Review.js */

export const reviews = {
    label: { bn: 'শিক্ষার্থীদের রিভিউ', en: 'Student Reviews' },
    title: { bn: 'যারা শিখেছেন, তারাই বলছেন', en: 'Hear It from Those Who Learned' },
    text: {
        bn: 'প্রযুক্তির পাঠশালা থেকে কোর্স শেষ করে আজ যারা চাকরি, ফ্রিল্যান্সিং বা নিজের ব্যবসায় এগিয়ে যাচ্ছেন, শুনুন তাদের নিজের মুখে।',
        en: 'Students who finished a course at Projuktir Pathshala and are now moving ahead in jobs, freelancing or their own business, in their own words.',
    },
    previousText: { bn: 'আগের রিভিউ', en: 'Previous review' },
    nextText: { bn: 'পরের রিভিউ', en: 'Next review' },
    button: { text: { bn: 'আরও রিভিউ দেখুন', en: 'See More Reviews' }, link: '/reviews' },
};
