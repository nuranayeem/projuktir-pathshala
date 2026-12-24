/* Categories of the blog. The posts are in the database: server/src/models/Post.js */

export const blogCategories = [
    { id: 'ai', icon: 'fa-solid fa-microchip', name: { bn: 'এআই ও প্রযুক্তি', en: 'AI & Technology' } },
    { id: 'freelance', icon: 'fa-solid fa-laptop-house', name: { bn: 'ফ্রিল্যান্সিং', en: 'Freelancing' } },
    {
        id: 'marketing',
        icon: 'fa-solid fa-bullhorn',
        name: { bn: 'ডিজিটাল মার্কেটিং', en: 'Digital Marketing' },
    },
    { id: 'design', icon: 'fa-solid fa-pen-nib', name: { bn: 'ডিজাইন', en: 'Design' } },
    { id: 'web', icon: 'fa-solid fa-code', name: { bn: 'ওয়েব ডেভেলপমেন্ট', en: 'Web Development' } },
    {
        id: 'career',
        icon: 'fa-solid fa-graduation-cap',
        name: { bn: 'ক্যারিয়ার ও পড়াশোনা', en: 'Career & Study' },
    },
];

/* Ids of the posts in "Popular posts" */
export const popularPosts = ['ai-future', 'remote-job', 'facebook-ads', 'excel-formulas', 'design-portfolio'];
