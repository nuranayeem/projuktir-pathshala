/* All texts of the course details page that are the same for every course */

/* Names, buttons and small words */
export const pageText = {
    siteName: { bn: 'প্রযুক্তির পাঠশালা', en: 'Projuktir Pathshala' },
    home: { bn: 'হোম', en: 'Home' },
    allCourses: { bn: 'সকল কোর্স', en: 'All Courses' },
    students: { bn: 'শিক্ষার্থী', en: 'students' },
    classes: { bn: 'টি ক্লাস', en: ' classes' },
    months: { bn: 'মাস', en: 'months' },
    language: { bn: 'বাংলা', en: 'Bangla' },
    updated: { bn: 'আপডেট: ডিসেম্বর ২০২৬', en: 'Updated: December 2026' },
    mentor: { bn: 'মেন্টর', en: 'Mentor' },
    reviews: { bn: 'রিভিউ', en: 'reviews' },
    free: { bn: 'ফ্রি', en: 'FREE' },
    discount: { bn: 'ছাড়', en: 'OFF' },
    best: { bn: 'বেস্টসেলার', en: 'Bestseller' },
    new: { bn: 'নতুন', en: 'New' },
    enroll: { bn: 'এখনই ভর্তি হোন', en: 'Enroll Now' },
    enrollFree: { bn: 'ফ্রিতে শুরু করুন', en: 'Start for Free' },
    wishlistAdded: { bn: 'উইশলিস্টে যোগ হয়েছে ❤', en: 'Added to wishlist ❤' },
    wishlistRemoved: { bn: 'উইশলিস্ট থেকে সরানো হয়েছে', en: 'Removed from wishlist' },
    linkCopied: { bn: 'কোর্সের লিংক কপি হয়েছে!', en: 'Course link copied!' },
    relatedTitle: { bn: 'আরও কিছু কোর্স যা আপনার ভালো লাগবে', en: 'More courses you may like' },
    notFound: { bn: 'কোর্সটি পাওয়া যায়নি', en: 'Course not found' },
    backToCourses: { bn: 'সকল কোর্সে ফিরে যান', en: 'Back to all courses' },
};

/* The tabs above the content. id = the block on the page */
export const sectionTabs = [
    { id: 'overview', text: { bn: 'ওভারভিউ', en: 'Overview' } },
    { id: 'curriculum', text: { bn: 'কারিকুলাম', en: 'Curriculum' } },
    { id: 'batches', text: { bn: 'ব্যাচ', en: 'Batches' } },
    { id: 'mentor', text: { bn: 'মেন্টর', en: 'Mentor' } },
    { id: 'reviews', text: { bn: 'রিভিউ', en: 'Reviews' } },
    { id: 'faq', text: { bn: 'প্রশ্নোত্তর', en: 'FAQ' } },
];

/* The white card with the price */
export const enrollCard = {
    save: { bn: 'সাশ্রয়', en: 'Save' },
    offerEndsText: { bn: 'অফার শেষ হতে বাকি', en: 'Offer ends in' },
    offerEnd: '2026-12-31T23:59:59+06:00',
    timeNames: {
        days: { bn: 'দিন', en: 'd' },
        hours: { bn: 'ঘণ্টা', en: 'h' },
        minutes: { bn: 'মিনিট', en: 'm' },
        seconds: { bn: 'সেকেন্ড', en: 's' },
    },
    chooseMode: { bn: 'কীভাবে শিখবেন?', en: 'How will you learn?' },
    wishlist: { bn: 'উইশলিস্ট', en: 'Wishlist' },
    share: { bn: 'শেয়ার', en: 'Share' },
    includesTitle: { bn: 'এই কোর্সে যা পাচ্ছেন', en: 'This course includes' },
    includedClasses: { bn: 'টি লাইভ ক্লাস', en: ' live classes' },
    includedMonths: { bn: ' মাসের কোর্স', en: '-month course' },
    includes: [
        {
            icon: 'fa-solid fa-circle-play',
            text: { bn: 'সব ক্লাসের রেকর্ডিং', en: 'Recordings of every class' },
        },
        { icon: 'fa-solid fa-diagram-project', text: { bn: 'প্র্যাকটিক্যাল প্রজেক্ট', en: 'Practical projects' } },
        { icon: 'fa-solid fa-headset', text: { bn: 'লাইফটাইম সাপোর্ট', en: 'Lifetime support' } },
        { icon: 'fa-solid fa-certificate', text: { bn: 'ভেরিফাইড সার্টিফিকেট', en: 'Verified certificate' } },
    ],
    callText: { bn: 'ভর্তি নিয়ে প্রশ্ন আছে?', en: 'Questions about enrolling?' },
    phone: { number: { bn: '০১৭৩৩-৬৬২৪৩৫', en: '01733-662435' }, link: 'tel:+8801733662435' },
};

export const overview = {
    title: { bn: 'কোর্স ওভারভিউ', en: 'Course Overview' },
    video: 'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4',
    videoTag: { bn: 'ভিডিও পরিচিতি', en: 'Video intro' },
    videoText: {
        bn: 'ভর্তির আগে দেখে নিন পুরো কোর্সে কী কী থাকছে',
        en: 'See everything this course covers before you enrol',
    },
    videoLength: { bn: '৩:২৪ মিনিট', en: '3:24 min' },
    learnTitle: { bn: 'এই কোর্সে যা শিখবেন', en: 'What you will learn' },
    toolsTitle: { bn: 'যেসব টুলস শিখবেন', en: 'Tools you will learn' },
    benefits: [
        {
            icon: 'fa-solid fa-tower-broadcast',
            color: 'red',
            title: { bn: 'লাইভ ক্লাস', en: 'Live Classes' },
            text: { bn: 'মেন্টরের সাথে সরাসরি', en: 'Directly with mentors' },
        },
        {
            icon: 'fa-solid fa-circle-play',
            color: 'blue',
            title: { bn: 'রেকর্ডিং', en: 'Recordings' },
            text: { bn: 'মিস হলেও চিন্তা নেই', en: 'Never miss a class' },
        },
        {
            icon: 'fa-solid fa-diagram-project',
            color: 'sky',
            title: { bn: 'বাস্তব প্রজেক্ট', en: 'Real Projects' },
            text: { bn: 'পোর্টফোলিওর জন্য', en: 'For your portfolio' },
        },
        {
            icon: 'fa-solid fa-headset',
            color: 'dark',
            title: { bn: 'সাপোর্ট সেশন', en: 'Support Sessions' },
            text: { bn: 'প্রতিদিন সাহায্য', en: 'Help every day' },
        },
        {
            icon: 'fa-solid fa-certificate',
            color: 'blue',
            title: { bn: 'সার্টিফিকেট', en: 'Certificate' },
            text: { bn: 'অনলাইনে যাচাইযোগ্য', en: 'Verifiable online' },
        },
        {
            icon: 'fa-solid fa-briefcase',
            color: 'red',
            title: { bn: 'জব সাপোর্ট', en: 'Job Support' },
            text: { bn: 'সিভি ও ইন্টারভিউ', en: 'CV and interviews' },
        },
    ],
};

export const curriculum = {
    title: { bn: 'কোর্স কারিকুলাম', en: 'Course Curriculum' },
    freeLessons: 2,
    video: 'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4',
    modules: { bn: 'টি মডিউল', en: ' modules' },
    freeVideos: { bn: 'টি ফ্রি ভিডিও', en: ' free videos' },
    openAll: { bn: 'সব খুলুন', en: 'Expand all' },
    closeAll: { bn: 'সব বন্ধ করুন', en: 'Collapse all' },
    classes: { bn: 'ক্লাস', en: 'classes' },
    videoClass: { bn: 'ভিডিও ক্লাস', en: 'Video class' },
    freePreview: { bn: 'ফ্রি প্রিভিউ', en: 'Free preview' },
    locked: { bn: 'লক করা', en: 'Locked' },
    lockedTitle: { bn: 'এই ক্লাসটি লক করা আছে', en: 'This class is locked' },
    lockedText: {
        bn: 'কোর্সে ভর্তি হলেই এই ক্লাসসহ সব ভিডিও আনলক হয়ে যাবে।',
        en: 'Enrol in the course to unlock this class and every other video.',
    },
};

/* extraPrice is added to the price of the course (campus facilities).
   recorded.discount: how many percent the videos alone cost less than the online classes */
export const batches = {
    title: { bn: 'আপকামিং ব্যাচ', en: 'Upcoming Batches' },
    text: {
        bn: 'আসন সীমিত — আগে ভর্তি হলে আগে আসন নিশ্চিত',
        en: 'Seats are limited — enrol early to secure yours',
    },
    startText: { bn: 'শুরু', en: 'Starts' },
    seatsLeftText: { bn: 'আসন বাকি', en: 'seats left' },
    seatsTotalText: { bn: 'আসনের মধ্যে', en: 'seats total' },
    bookText: { bn: 'আসন নিশ্চিত করুন', en: 'Book Your Seat' },
    list: [
        {
            id: 'online',
            type: 'live',
            name: { bn: 'অনলাইন', en: 'Online' },
            title: { bn: 'লাইভ ক্লাস', en: 'Live classes' },
            startDate: { bn: '১৫ ডিসেম্বর ২০২৬', en: '15 December 2026' },
            time: { bn: 'শনি, সোম, বুধ · রাত ৮:৩০–১০:০০', en: 'Sat, Mon, Wed · 8:30–10:00 PM' },
            seatsLeft: 8,
            seats: 40,
            extraPrice: 0,
        },
        {
            id: 'offline',
            type: 'offline',
            name: { bn: 'অফলাইন', en: 'Offline' },
            title: { bn: 'ক্যাম্পাসে ক্লাস', en: 'Classes on campus' },
            startDate: { bn: '২০ ডিসেম্বর ২০২৬', en: '20 December 2026' },
            time: { bn: 'শুক্র ও শনি · সকাল ১০:০০–১:০০', en: 'Fri & Sat · 10:00 AM–1:00 PM' },
            seatsLeft: 5,
            seats: 25,
            extraPrice: 1000,
        },
    ],
    recorded: {
        name: { bn: 'রেকর্ডেড', en: 'Recorded' },
        discount: 40,
    },
    selfPaced: {
        title: { bn: 'নিজের সময়ে শিখুন', en: 'Learn at your own pace' },
        text: {
            bn: 'ভর্তির সাথে সাথেই সব ভিডিও আনলক — যেকোনো সময়, যেকোনো ডিভাইসে।',
            en: 'All videos unlock as soon as you enrol — any time, on any device.',
        },
        start: { bn: 'এখনই শুরু', en: 'Start now' },
        access: { bn: 'লাইফটাইম অ্যাক্সেস', en: 'Lifetime access' },
        button: { bn: 'এখনই শুরু করুন', en: 'Start Now' },
    },
};

export const requirements = [
    {
        icon: 'fa-solid fa-users',
        color: 'blue',
        title: { bn: 'কাদের জন্য এই কোর্স', en: 'Who this course is for' },
        items: [
            { bn: 'একদম নতুন যারা শুরু করতে চান', en: 'Complete beginners who want to start' },
            { bn: 'শিক্ষার্থী ও সদ্য গ্র্যাজুয়েট', en: 'Students and recent graduates' },
            {
                bn: 'চাকরির পাশাপাশি দক্ষতা বাড়াতে চান যারা',
                en: 'Professionals building skills alongside work',
            },
            { bn: 'ফ্রিল্যান্সিং ক্যারিয়ার গড়তে আগ্রহী', en: 'Anyone aiming for a freelancing career' },
            { bn: 'নিজের ব্যবসা অনলাইনে বড় করতে চান যারা', en: 'Business owners growing online' },
        ],
    },
    {
        icon: 'fa-solid fa-laptop',
        color: 'red',
        title: { bn: 'শুরু করতে যা লাগবে', en: 'What you need to start' },
        items: [
            {
                bn: 'কম্পিউটার বা ল্যাপটপ (না থাকলে ক্যাম্পাস ল্যাব)',
                en: 'A computer or laptop (or use our campus lab)',
            },
            { bn: 'ইন্টারনেট সংযোগ', en: 'An internet connection' },
            { bn: 'কম্পিউটারের প্রাথমিক ধারণা', en: 'Basic computer knowledge' },
            { bn: 'প্রতিদিন ১–২ ঘণ্টা অনুশীলনের আগ্রহ', en: 'Willingness to practise 1–2 hours a day' },
        ],
    },
];

export const courseMentor = {
    title: { bn: 'আপনার মেন্টর', en: 'Your Mentor' },
    about: {
        bn: 'ইন্ডাস্ট্রিতে বহু বছরের অভিজ্ঞতাসম্পন্ন মেন্টর। দেশি-বিদেশি ক্লায়েন্টের সাথে কাজ করেছেন এবং হাজারো শিক্ষার্থীকে হাতে-কলমে শিখিয়েছেন।',
        en: 'A mentor with many years of industry experience who has worked with local and international clients and taught thousands of students hands-on.',
    },
    rating: { bn: 'রেটিং', en: 'rating' },
    taught: { bn: 'শিক্ষার্থী শিখিয়েছেন', en: 'students taught' },
    experience: { bn: '৮+ বছর অভিজ্ঞতা', en: '8+ years experience' },
};

export const career = {
    title: { bn: 'ক্যারিয়ার ও সার্টিফিকেট', en: 'Career & Certificate' },
    text: { bn: 'কোর্স শেষে যেসব পদে কাজ করতে পারবেন', en: 'Roles you can work in after this course' },
    certificateLabel: 'CERTIFICATE',
    certificateTitle: { bn: 'ভেরিফাইড সার্টিফিকেট', en: 'Verified Certificate' },
    certificateText: {
        bn: 'সব ক্লাস, অ্যাসাইনমেন্ট ও ফাইনাল প্রজেক্ট শেষ করলে পাবেন অনলাইনে যাচাইযোগ্য সার্টিফিকেট — সিভি আর লিংকডইনে যোগ করতে পারবেন।',
        en: 'Complete all classes, assignments and the final project to receive a certificate that can be verified online — add it to your CV and LinkedIn.',
    },
};

export const courseReviews = {
    title: { bn: 'শিক্ষার্থীদের রিভিউ', en: 'Student Reviews' },
    basedOn: { bn: 'টি রিভিউয়ের ভিত্তিতে', en: ' reviews' },
    list: [
        {
            name: { bn: 'সাদিয়া রহমান', en: 'Sadia Rahman' },
            date: { bn: '২ সপ্তাহ আগে', en: '2 weeks ago' },
            text: {
                bn: 'ক্লাসগুলো খুব গোছানো। মেন্টর প্রতিটা বিষয় হাতে-কলমে দেখিয়েছেন, আর সাপোর্ট সেশনে সব প্রশ্নের উত্তর পেয়েছি।',
                en: 'The classes are very well organised. The mentor showed everything hands-on, and I got every question answered in support sessions.',
            },
            color: 'red',
        },
        {
            name: { bn: 'আরিফ হোসেন', en: 'Arif Hossain' },
            date: { bn: '১ মাস আগে', en: '1 month ago' },
            text: {
                bn: 'কোর্স শেষ হওয়ার আগেই প্রথম ক্লায়েন্ট পেয়েছি। প্রজেক্টগুলো পোর্টফোলিওতে অনেক কাজে লেগেছে।',
                en: 'I got my first client before the course even ended. The projects were a huge help for my portfolio.',
            },
            color: 'blue',
        },
        {
            name: { bn: 'মিম আক্তার', en: 'Mim Akter' },
            date: { bn: '২ মাস আগে', en: '2 months ago' },
            text: {
                bn: 'একদম শূন্য থেকে শুরু করেছিলাম। রেকর্ডিং থাকায় মিস হওয়া ক্লাস পরে দেখে নিতে পেরেছি।',
                en: 'I started from zero. Thanks to the recordings I could catch up on the classes I missed.',
            },
            color: 'sky',
        },
    ],
};

/* {months} and {classes} are replaced by the numbers of the course */
export const courseFaq = {
    title: { bn: 'কোর্স নিয়ে প্রশ্নোত্তর', en: 'Course FAQ' },
    items: [
        {
            question: { bn: 'কোর্সটি কত দিনের?', en: 'How long is the course?' },
            answer: {
                bn: 'কোর্সটি {months} মাসের, মোট {classes}টি ক্লাস। প্রতি সপ্তাহে নিয়মিত ক্লাসের পাশাপাশি সাপোর্ট সেশন থাকে।',
                en: 'The course runs for {months} months with {classes} classes in total, plus regular support sessions every week.',
            },
        },
        {
            question: { bn: 'আগে অভিজ্ঞতা না থাকলে পারব?', en: 'Can I join without experience?' },
            answer: {
                bn: 'অবশ্যই। কোর্সটি একদম শুরু থেকে সাজানো, তাই নতুনরাও সহজে বুঝতে পারবেন।',
                en: 'Absolutely. The course starts from the very beginning, so newcomers can follow easily.',
            },
        },
        {
            question: { bn: 'ক্লাস মিস হলে কী করব?', en: 'What if I miss a class?' },
            answer: {
                bn: 'প্রতিটি ক্লাসের রেকর্ডিং কোর্স প্যানেলে পাবেন, আর সাপোর্ট সেশনে মেন্টরের কাছ থেকে বুঝে নিতে পারবেন।',
                en: 'Every class recording is available in your course panel, and you can go over it with a mentor in a support session.',
            },
        },
        {
            question: { bn: 'কিস্তিতে ফি দেওয়া যাবে?', en: 'Can I pay in instalments?' },
            answer: {
                bn: 'হ্যাঁ, দুই কিস্তিতে ফি পরিশোধ করা যায়। বিস্তারিত জানতে হটলাইনে কল করুন।',
                en: 'Yes, you can pay the fee in two instalments. Call our hotline for details.',
            },
        },
        {
            question: { bn: 'সার্টিফিকেট কীভাবে পাব?', en: 'How do I get the certificate?' },
            answer: {
                bn: 'সব শর্ত পূরণ করলে অনলাইনে যাচাইযোগ্য সার্টিফিকেট দেওয়া হয়।',
                en: 'Meet all the requirements and you will receive a certificate that can be verified online.',
            },
        },
    ],
};

export const studentVideos = {
    title: { bn: 'সফল শিক্ষার্থীদের ভিডিও রিভিউ', en: 'Successful Student Video Reviews' },
    list: [
        {
            image: '/images/stories/first-dollar.jpg',
            video: 'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4',
            title: {
                bn: 'সাদিয়া রহমান — কোর্স শেষে প্রথম ক্লায়েন্ট',
                en: 'Sadia Rahman — first client after the course',
            },
            length: { bn: '২:১৫', en: '2:15' },
        },
        {
            image: '/images/stories/marketing-agency.jpg',
            video: 'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4',
            title: { bn: 'আরিফ হোসেন — এখন এজেন্সিতে চাকরি', en: 'Arif Hossain — now working at an agency' },
            length: { bn: '৩:৪০', en: '3:40' },
        },
        {
            image: '/images/stories/homemaker-freelancer.jpg',
            video: 'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4',
            title: { bn: 'মিম আক্তার — ঘরে বসেই আয়', en: 'Mim Akter — earning from home' },
            length: { bn: '৪:০৫', en: '4:05' },
        },
    ],
};
