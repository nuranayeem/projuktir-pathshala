/* Free seminars shown next to a course. course = id of the course, venue = online or offline */

export const seminarText = {
    title: { bn: 'এই কোর্সের ফ্রি সেমিনার', en: 'Free seminar for this course' },
    free: { bn: 'ফ্রি', en: 'FREE' },
    venues: {
        online: { bn: 'অনলাইন লাইভ', en: 'Online Live' },
        offline: { bn: 'অফলাইন ক্যাম্পাস', en: 'Offline Campus' },
    },
    mentor: { bn: 'মেন্টর', en: 'Mentor' },
    startsIn: { bn: 'শুরু হতে বাকি', en: 'Starts in' },
    days: { bn: 'দিন', en: 'Days' },
    hours: { bn: 'ঘণ্টা', en: 'Hrs' },
    minutes: { bn: 'মিনিট', en: 'Min' },
    seatsLeft: { bn: '{seats}টি আসন বাকি', en: '{seats} seats left' },
    seatsTotal: { bn: '{seats} আসনের মধ্যে', en: 'of {seats} seats' },
    register: { bn: 'ফ্রি রেজিস্ট্রেশন করুন', en: 'Register Free' },
    started: { bn: 'সেমিনার চলছে / শেষ', en: 'Live now / ended' },
};

/* Title for a course that has no seminar in the list */
export const sampleSeminarTitle = {
    bn: 'ফ্রি সেমিনার: কোর্সটি কেমন, কাদের জন্য',
    en: 'Free Seminar: What This Course Is and Who It Is For',
};

export const courseSeminars = [
    {
        course: 2,
        venue: 'offline',
        date: '2026-12-12T16:00',
        seats: 40,
        seatsLeft: 8,
        title: {
            bn: 'গ্রাফিক ডিজাইনে ক্যারিয়ার: শুরু থেকে আয় পর্যন্ত',
            en: 'A Career in Graphic Design: From Start to Earning',
        },
    },
    {
        course: 3,
        venue: 'online',
        date: '2026-12-14T20:00',
        seats: 100,
        seatsLeft: 23,
        title: { bn: 'ওয়েব ডেভেলপমেন্ট শুরু করবেন যেভাবে', en: 'How to Get Started with Web Development' },
    },
    {
        course: 1,
        venue: 'online',
        date: '2026-12-17T19:30',
        seats: 100,
        seatsLeft: 41,
        title: { bn: 'ডিজিটাল মার্কেটিংয়ে আয়ের ৫টি পথ', en: '5 Ways to Earn with Digital Marketing' },
    },
    {
        course: 8,
        venue: 'offline',
        date: '2026-12-19T15:00',
        seats: 40,
        seatsLeft: 12,
        title: { bn: 'ভিডিও এডিটিং দিয়ে ফ্রিল্যান্সিং', en: 'Freelancing with Video Editing' },
    },
    {
        course: 11,
        venue: 'online',
        date: '2026-12-21T20:30',
        seats: 100,
        seatsLeft: 37,
        title: { bn: 'AI দিয়ে প্রতিদিনের কাজ অটোমেট করুন', en: 'Automate Everyday Work with AI' },
    },
    {
        course: 6,
        venue: 'offline',
        date: '2026-12-24T18:00',
        seats: 40,
        seatsLeft: 15,
        title: { bn: 'স্পোকেন ইংলিশ: জড়তা কাটানোর কৌশল', en: 'Spoken English: Beat the Hesitation' },
    },
];
