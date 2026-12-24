/* Home page > Learning app */

export const learningApp = {
    label: { bn: 'লার্নিং অ্যাপ', en: 'Learning App' },
    title: { bn: 'আপনার কোর্স, এখন', en: 'Your Courses,' },
    titleHighlight: { bn: 'আপনার হাতের মুঠোয়', en: 'Right in Your Hands' },
    text: {
        bn: 'লেসনের অগ্রগতি, ক্লাস রেকর্ডিং আর কোর্সের সব তথ্য — এক জায়গায়, আপনার মোবাইলেই।',
        en: 'Lesson progress, class recordings and all your course information — in one place, right on your phone.',
    },
    features: [
        {
            icon: 'fa-regular fa-circle-play',
            title: { bn: 'সুবিধামতো সময়ে শিখুন', en: 'Learn at Your Convenience' },
            text: {
                bn: 'যেকোনো সময়, যেকোনো জায়গা থেকে ক্লাস দেখুন',
                en: 'Watch classes any time, from anywhere',
            },
        },
        {
            icon: 'fa-solid fa-chart-line',
            title: { bn: 'কোর্সের অগ্রগতি', en: 'Course Progress' },
            text: { bn: 'প্রতিটি লেসন শেষে নিজের অগ্রগতি দেখুন', en: 'See your progress after every lesson' },
        },
        {
            icon: 'fa-solid fa-film',
            title: { bn: 'রেকর্ডেড ক্লাস', en: 'Recorded Classes' },
            text: {
                bn: 'মিস হওয়া ক্লাস যতবার খুশি আবার দেখুন',
                en: 'Rewatch missed classes as often as you like',
            },
        },
        {
            icon: 'fa-regular fa-file-lines',
            title: { bn: 'লার্নিং রিসোর্স', en: 'Learning Resources' },
            text: {
                bn: 'নোট, ফাইল আর অ্যাসাইনমেন্ট এক জায়গায়',
                en: 'Notes, files and assignments in one place',
            },
        },
    ],
    stores: [
        {
            name: 'App Store',
            smallText: 'Download on the',
            icon: '/images/app/app-store.svg',
            link: '#',
        },
        {
            name: 'Google Play',
            smallText: 'GET IT ON',
            icon: '/images/app/google-play.svg',
            link: '#',
        },
    ],
    phones: [
        {
            image: '/images/app/iphone.webp',
            imageText: {
                bn: 'আইফোনে প্রযুক্তির পাঠশালার ওয়েবসাইট',
                en: 'Projuktir Pathshala website on an iPhone',
            },
            width: 300,
            height: 608,
        },
        {
            image: '/images/app/android.webp',
            imageText: {
                bn: 'অ্যান্ড্রয়েড ফোনে প্রযুক্তির পাঠশালার ওয়েবসাইট',
                en: 'Projuktir Pathshala website on an Android phone',
            },
            width: 286,
            height: 598,
        },
    ],
};
