/* Comments under every blog post */

export const commentText = {
    title: { bn: 'মন্তব্য', en: 'Comments' },
    formTitle: { bn: 'আপনার মন্তব্য লিখুন', en: 'Leave a comment' },
    note: {
        bn: 'আপনার ইমেইল প্রকাশ করা হবে না। * চিহ্নিত ঘরগুলো পূরণ করুন।',
        en: 'Your email will not be published. Fields marked * are required.',
    },
    name: { bn: 'আপনার নাম', en: 'Your name' },
    namePlaceholder: { bn: 'পূর্ণ নাম', en: 'Full name' },
    email: { bn: 'ইমেইল (ঐচ্ছিক)', en: 'Email (optional)' },
    message: { bn: 'আপনার মন্তব্য', en: 'Your comment' },
    messagePlaceholder: {
        bn: 'লেখাটি সম্পর্কে আপনার মতামত বা প্রশ্ন লিখুন...',
        en: 'Share your thoughts or ask a question about this post...',
    },
    button: { bn: 'মন্তব্য করুন', en: 'Post comment' },
    reply: { bn: 'উত্তর দিন', en: 'Reply' },
    like: { bn: 'ভালো লেগেছে', en: 'Like' },
    remove: { bn: 'মুছুন', en: 'Delete' },
    author: { bn: 'লেখক', en: 'Author' },
    you: { bn: 'আপনি', en: 'You' },
    justNow: { bn: 'এইমাত্র', en: 'just now' },
    minutesAgo: { bn: 'মিনিট আগে', en: 'min ago' },
    hoursAgo: { bn: 'ঘণ্টা আগে', en: 'h ago' },
    count: { bn: 'টি মন্তব্য', en: ' comments' },
    posted: { bn: 'আপনার মন্তব্য প্রকাশিত হয়েছে। ধন্যবাদ!', en: 'Your comment is published. Thank you!' },
    removed: { bn: 'মন্তব্য মুছে ফেলা হয়েছে', en: 'Comment deleted' },
    errors: {
        name: { bn: 'আপনার নাম লিখুন', en: 'Please enter your name' },
        email: { bn: 'সঠিক ইমেইল লিখুন', en: 'Enter a valid email' },
        message: { bn: 'মন্তব্য লিখুন (অন্তত ৩টি অক্ষর)', en: 'Please write a comment (at least 3 characters)' },
    },
};

/* Sample comments, the same under every post.
   daysLater  days after the post was published */
export const sampleComments = [
    {
        id: 's1',
        daysLater: 1,
        name: { bn: 'আরিফ হোসেন', en: 'Arif Hossain' },
        text: {
            bn: 'খুবই কাজের লেখা! সহজ ভাষায় ধাপে ধাপে বুঝিয়েছেন, বিশেষ করে "মনে রাখার মতো কথা" অংশটা আমার অনেক উপকারে আসবে।',
            en: 'Really useful post! You explained it step by step in simple words — the “key points” section will help me a lot.',
        },
        reply: {
            daysLater: 1,
            text: {
                bn: 'ধন্যবাদ আরিফ! লেখাটি কাজে লেগেছে জেনে ভালো লাগলো। কোনো প্রশ্ন থাকলে এখানেই জানাবেন।',
                en: 'Thank you, Arif! Glad the post helped. If you have any questions, just ask here.',
            },
        },
    },
    {
        id: 's2',
        daysLater: 2,
        name: { bn: 'সুমাইয়া আক্তার', en: 'Sumaiya Akter' },
        text: {
            bn: 'এই বিষয়ে কি আপনাদের কোনো কোর্স বা ফ্রি সেমিনার আছে? একদম নতুন হিসেবে কোথা থেকে শুরু করবো বুঝতে পারছি না।',
            en: 'Do you have a course or free seminar on this topic? As a complete beginner I am not sure where to start.',
        },
        reply: {
            daysLater: 2,
            text: {
                bn: 'অবশ্যই আছে! এই বিষয়ের কোর্সটি পাশের "এই বিষয়ে কোর্স" অংশে দেওয়া আছে, আর প্রতি সপ্তাহে ফ্রি সেমিনারও হয়। বিস্তারিত জানতে ০১৭৩৩-৬৬২৪৩৫ নম্বরে কল করুন।',
                en: 'Yes! The course is shown in the “Course on this topic” box, and we run a free seminar every week. Call 01733-662435 for details.',
            },
        },
    },
    {
        id: 's3',
        daysLater: 4,
        name: { bn: 'মেহেদী হাসান', en: 'Mehedi Hasan' },
        text: {
            bn: 'অনেক দিন ধরে এমন একটা গাইড খুঁজছিলাম। পরের লেখার অপেক্ষায় রইলাম।',
            en: 'I have been looking for a guide like this for a long time. Waiting for the next post!',
        },
    },
];
