/* About us page. The first section and the numbers are shared with the home page (content/shared) */

export const aboutPage = {
    pageTitle: {
        bn: 'আমাদের সম্পর্কে | প্রযুক্তির পাঠশালা ইনস্টিটিউট',
        en: 'About Us | Projuktir Pathshala Institute',
    },
    courseButton: { text: { bn: 'কোর্সগুলো দেখুন', en: 'Explore courses' }, link: '/courses' },
};

export const mission = {
    title: { bn: 'আমাদের লক্ষ্য ও স্বপ্ন', en: 'Our Mission & Vision' },
    text: {
        bn: 'শুধু সার্টিফিকেট নয়, কাজের উপযোগী দক্ষতা তৈরি করাই আমাদের মূল উদ্দেশ্য।',
        en: 'Not just a certificate: our real goal is skills you can work with.',
    },
    cards: [
        {
            color: 'blue',
            icon: 'fa-solid fa-bullseye',
            title: { bn: 'আমাদের মিশন', en: 'Our mission' },
            text: {
                bn: 'সহজ ভাষায়, হাতে-কলমে আর সাশ্রয়ী খরচে আইটি দক্ষতা শেখানো, যাতে প্রতিটি শিক্ষার্থী শেখা শেষে আয় করার মতো আত্মবিশ্বাস পায়।',
                en: 'To teach IT skills in plain language, hands-on and at an affordable cost, so every learner finishes with the confidence to earn.',
            },
        },
        {
            color: 'dark',
            icon: 'fa-solid fa-eye',
            title: { bn: 'আমাদের ভিশন', en: 'Our vision' },
            text: {
                bn: 'দেশের প্রতিটি প্রান্তে দক্ষ আইটি জনশক্তি তৈরি করা, যারা দেশে-বিদেশে কাজ করে নিজের ও দেশের অর্থনীতিতে অবদান রাখবে।',
                en: 'A skilled IT workforce in every corner of the country, working at home and abroad and contributing to their own and the national economy.',
            },
        },
        {
            color: 'red',
            icon: 'fa-solid fa-heart',
            title: { bn: 'আমাদের মূল্যবোধ', en: 'Our values' },
            points: [
                { bn: 'সততা ও স্বচ্ছতা', en: 'Honesty and transparency' },
                { bn: 'শিক্ষার্থীর সাফল্যই আমাদের সাফল্য', en: "Our learners' success is our success" },
                { bn: 'সবসময় নতুন কিছু শেখা', en: 'Always learning something new' },
            ],
        },
    ],
};

export const whyUs = {
    title: { bn: 'কেন প্রযুক্তির পাঠশালা?', en: 'Why Projuktir Pathshala?' },
    text: {
        bn: 'ভর্তি থেকে কাজ পাওয়া পর্যন্ত পুরো পথে আমরা আপনার সাথে থাকি।',
        en: 'We are with you all the way, from enrolment to landing work.',
    },
    reasons: [
        {
            icon: 'fa-solid fa-diagram-project',
            title: { bn: 'প্রজেক্টভিত্তিক শেখা', en: 'Project-based learning' },
            text: {
                bn: 'প্রতিটি মডিউল শেষে বাস্তব প্রজেক্ট, যা দিয়ে আপনার নিজের পোর্টফোলিও তৈরি হয়।',
                en: 'A real project at the end of every module, building your own portfolio.',
            },
        },
        {
            icon: 'fa-solid fa-user-tie',
            title: { bn: 'অভিজ্ঞ মেন্টর', en: 'Experienced mentors' },
            text: {
                bn: 'ইন্ডাস্ট্রিতে কাজ করা মেন্টরদের কাছ থেকে সরাসরি শিখুন, প্রশ্ন করুন যেকোনো সময়।',
                en: 'Learn straight from mentors working in the industry, and ask questions any time.',
            },
        },
        {
            icon: 'fa-solid fa-rotate',
            title: { bn: 'ফ্রি রি-অ্যাটেন্ড', en: 'Free re-attend' },
            text: {
                bn: 'কোনো বিষয় বুঝতে না পারলে বাড়তি ফি ছাড়াই পরের ব্যাচে আবার ক্লাস করুন।',
                en: 'If a topic did not click, join the next batch again at no extra fee.',
            },
        },
        {
            icon: 'fa-solid fa-briefcase',
            title: { bn: 'ইন্টার্নশিপ ও জব সাপোর্ট', en: 'Internship and job support' },
            text: {
                bn: 'সিভি, ইন্টারভিউ প্রস্তুতি আর যোগ্যদের জন্য পেইড ইন্টার্নশিপের সুযোগ।',
                en: 'CV and interview preparation, and paid internships for those who qualify.',
            },
        },
        {
            icon: 'fa-solid fa-desktop',
            title: { bn: 'আধুনিক ক্যাম্পাস ল্যাব', en: 'Modern campus lab' },
            text: {
                bn: 'নিজের কম্পিউটার না থাকলেও ক্যাম্পাসের ল্যাবে বসে প্র্যাকটিস করতে পারবেন।',
                en: 'No computer of your own? Practise in the campus lab.',
            },
        },
        {
            icon: 'fa-solid fa-headset',
            title: { bn: 'লাইফটাইম সাপোর্ট', en: 'Lifetime Support' },
            text: {
                bn: 'কোর্স শেষ হলেও সাপোর্ট গ্রুপে মেন্টর আর সহপাঠীদের সাহায্য পাবেন।',
                en: 'Even after the course, mentors and classmates help you in the support group.',
            },
        },
    ],
};

export const howWeTeach = {
    title: { bn: 'যেভাবে আমরা শেখাই', en: 'How We Teach' },
    text: { bn: 'চার ধাপে শূন্য থেকে কাজের উপযোগী দক্ষতা।', en: 'From zero to job-ready skills in four steps.' },
    steps: [
        {
            icon: 'fa-solid fa-comments',
            title: { bn: 'কাউন্সেলিং', en: 'Counselling' },
            text: {
                bn: 'আপনার লক্ষ্য বুঝে সঠিক কোর্স বেছে নিতে সাহায্য করি।',
                en: 'We understand your goal and help you pick the right course.',
            },
        },
        {
            icon: 'fa-solid fa-book-open-reader',
            title: { bn: 'ধাপে ধাপে ক্লাস', en: 'Step-by-step classes' },
            text: {
                bn: 'বেসিক থেকে অ্যাডভান্সড, সহজ ভাষায় লাইভ ক্লাস।',
                en: 'Live classes in plain language, from basics to advanced.',
            },
        },
        {
            icon: 'fa-solid fa-laptop-code',
            title: { bn: 'প্র্যাকটিস ও প্রজেক্ট', en: 'Practice and projects' },
            text: {
                bn: 'প্রতিটি বিষয় হাতে-কলমে করে মেন্টরের ফিডব্যাক নিন।',
                en: 'Do every topic hands-on and get feedback from your mentor.',
            },
        },
        {
            icon: 'fa-solid fa-trophy',
            title: { bn: 'ক্যারিয়ার শুরু', en: 'Start your career' },
            text: {
                bn: 'ফ্রিল্যান্সিং, চাকরি বা নিজের ব্যবসায় দক্ষতা কাজে লাগান।',
                en: 'Put your skills to work in freelancing, a job or your own business.',
            },
        },
    ],
};

export const approvalList = {
    title: { bn: 'আমাদের অনুমোদন ও স্বীকৃতি', en: 'Our Approvals & Authorisations' },
    text: {
        bn: 'সরকারি নিবন্ধন আর দেশের প্রধান আইটি সংগঠনগুলোর সদস্যপদ: আপনি নিশ্চিন্তে একটি বৈধ প্রতিষ্ঠানে শিখছেন।',
        en: "Government registration and membership of the country's leading IT bodies: you are learning at a fully legal institute.",
    },
    logos: [
        { name: { bn: 'ট্রেড লাইসেন্স', en: 'Trade License' }, image: '/images/approvals/gov-seal.png' },
        { name: 'DBID', image: '/images/approvals/dbid.png' },
        { name: 'e-CAB', image: '/images/approvals/ecab.png' },
        { name: 'NSDA', image: '/images/approvals/gov-seal.png' },
        { name: 'BASIS', image: '/images/approvals/basis.png' },
        { name: 'BACCO', image: '/images/approvals/bacco.png' },
    ],
};

export const freeCounselling = {
    title: { bn: 'আপনার যাত্রা শুরু হোক আজই', en: 'Start your journey today' },
    text: {
        bn: 'কোন কোর্স আপনার জন্য সঠিক বুঝতে পারছেন না? আমাদের কাউন্সেলরের সাথে কথা বলুন, সম্পূর্ণ ফ্রি।',
        en: 'Not sure which course is right for you? Talk to our counsellor, completely free.',
    },
    phoneButton: { text: { bn: '০১৭৩৩-৬৬২৪৩৫', en: '01733-662435' }, link: 'tel:+8801733662435' },
    courseButton: { text: { bn: 'সকল কোর্স', en: 'All Courses' }, link: '/courses' },
};
