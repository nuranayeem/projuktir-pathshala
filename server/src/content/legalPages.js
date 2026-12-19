/* Terms, privacy, refund and disclaimer. Sample wording: have it checked before relying on it */

export const legalText = {
    siteName: { bn: 'প্রযুক্তির পাঠশালা ইনস্টিটিউট', en: 'Projuktir Pathshala Institute' },
    updated: { bn: 'সর্বশেষ হালনাগাদ', en: 'Last updated' },
    updatedDate: '2026-12-15',
    question: { bn: 'কোনো প্রশ্ন থাকলে যোগাযোগ করুন', en: 'Questions? Get in touch' },
    phone: { text: { bn: '০১৭৩৩-৬৬২৪৩৫', en: '01733-662435' }, link: 'tel:+8801733662435' },
    email: { text: 'enroll@projuktirpathshalabd.com', link: 'mailto:enroll@projuktirpathshalabd.com' },
};

/* id     the address of the page: /legal/terms
   googleText  the text under the link on Google
   parts  every part has a title and a text, or a list of points */
export const legalPages = [
    {
        id: 'terms',
        googleText: {
            bn: 'প্রযুক্তির পাঠশালা ইনস্টিটিউটে ভর্তি, কোর্স ফি, ক্লাস ও সার্টিফিকেটের শর্তাবলি। ভর্তির আগে নিয়মগুলো পড়ে নিন।',
            en: 'The terms for enrolment, course fees, classes and certificates at Projuktir Pathshala Institute. Please read them before you enrol.',
        },
        icon: 'fa-solid fa-file-contract',
        name: { bn: 'শর্তাবলি', en: 'Terms & Conditions' },
        title: { bn: 'শর্তাবলি', en: 'Terms' },
        titleHighlight: { bn: 'ও নিয়মাবলি', en: '& Conditions' },
        intro: {
            bn: 'প্রযুক্তির পাঠশালা ইনস্টিটিউটের ওয়েবসাইট ব্যবহার এবং যেকোনো কোর্সে ভর্তির মাধ্যমে আপনি নিচের শর্তাবলি মেনে নিচ্ছেন। ভর্তির আগে অনুগ্রহ করে মনোযোগ দিয়ে পড়ুন।',
            en: 'By using the Projuktir Pathshala Institute website or enrolling in any of our courses, you agree to the terms below. Please read them carefully before you enrol.',
        },
        parts: [
            {
                title: { bn: 'ভর্তি ও অ্যাকাউন্ট', en: 'Enrolment and account' },
                points: [
                    {
                        bn: 'ভর্তির সময় নিজের সঠিক নাম, মোবাইল নম্বর ও ইমেইল দিতে হবে।',
                        en: 'Give your correct name, mobile number and email when you enrol.',
                    },
                    {
                        bn: 'একটি অ্যাকাউন্ট শুধু একজন শিক্ষার্থী ব্যবহার করতে পারবেন; অ্যাকাউন্টের পাসওয়ার্ড গোপন রাখার দায়িত্ব শিক্ষার্থীর।',
                        en: "An account is for one learner only, and keeping its password private is the learner's responsibility.",
                    },
                    {
                        bn: 'ভুল তথ্য দিলে ভর্তি বাতিল করা হতে পারে।',
                        en: 'Enrolment may be cancelled if the information given is false.',
                    },
                ],
            },
            {
                title: { bn: 'কোর্স ফি ও পেমেন্ট', en: 'Course fees and payment' },
                points: [
                    {
                        bn: 'কোর্স ফি ওয়েবসাইটে দেখানো দাম অনুযায়ী প্রযোজ্য; অফারের দাম শুধু অফারের নির্দিষ্ট সময়ের জন্য।',
                        en: 'Course fees are as shown on the website; offer prices apply only for the offer period.',
                    },
                    {
                        bn: 'পেমেন্ট বিকাশ, নগদ, রকেট, ব্যাংক ট্রান্সফার বা ক্যাম্পাসে সরাসরি করা যায়।',
                        en: 'You can pay by bKash, Nagad, Rocket, bank transfer or in person at the campus.',
                    },
                    {
                        bn: 'কিস্তিতে ভর্তি হলে নির্ধারিত তারিখের মধ্যে বাকি ফি পরিশোধ করতে হবে।',
                        en: 'If you enrol in instalments, the rest of the fee must be paid by the agreed dates.',
                    },
                ],
            },
            {
                title: { bn: 'ক্লাস ও সময়সূচি', en: 'Classes and schedule' },
                text: {
                    bn: 'ব্যাচের সময়সূচি ভর্তির সময় জানিয়ে দেওয়া হয়। প্রয়োজনে ক্লাসের সময় বা মেন্টর পরিবর্তন হতে পারে; সেক্ষেত্রে আগে থেকেই শিক্ষার্থীদের জানানো হবে। প্রতিটি লাইভ ক্লাসের রেকর্ডিং কোর্সের সময়কাল জুড়ে দেখা যাবে।',
                    en: 'The batch schedule is shared when you enrol. Class times or mentors may change when needed, and learners will be told in advance. Recordings of every live class stay available for the length of the course.',
                },
            },
            {
                title: { bn: 'কোর্স কনটেন্টের ব্যবহার', en: 'Use of course content' },
                text: {
                    bn: 'ক্লাস রেকর্ডিং, নোট, ফাইল ও অন্যান্য কনটেন্ট শুধু নিজের শেখার জন্য। এগুলো অন্য কারও সাথে শেয়ার, বিক্রি, ডাউনলোড করে বিতরণ বা পুনঃপ্রকাশ করা যাবে না।',
                    en: 'Class recordings, notes, files and other content are for your own learning only. They may not be shared, sold, downloaded for distribution or republished.',
                },
            },
            {
                title: { bn: 'আচরণবিধি', en: 'Code of conduct' },
                points: [
                    {
                        bn: 'ক্লাসে ও সাপোর্ট গ্রুপে সবার প্রতি সম্মানজনক আচরণ করতে হবে।',
                        en: 'Treat everyone in class and in the support group with respect.',
                    },
                    {
                        bn: 'অশালীন ভাষা, হয়রানি বা স্প্যাম করা যাবে না।',
                        en: 'No offensive language, harassment or spam.',
                    },
                    {
                        bn: 'নিয়ম ভাঙলে সতর্ক করা হবে; বারবার ভাঙলে কোনো ফেরত ছাড়াই ভর্তি বাতিল হতে পারে।',
                        en: 'Breaking the rules brings a warning; repeated breaches may cancel the enrolment without a refund.',
                    },
                ],
            },
            {
                title: { bn: 'সার্টিফিকেট', en: 'Certificate' },
                text: {
                    bn: 'কোর্সের নির্ধারিত ক্লাস, অ্যাসাইনমেন্ট ও ফাইনাল প্রজেক্ট সম্পন্ন করলে সার্টিফিকেট দেওয়া হয়।',
                    en: "A certificate is given once the course's set classes, assignments and final project are complete.",
                },
            },
            {
                title: { bn: 'শর্তাবলির পরিবর্তন', en: 'Changes to these terms' },
                text: {
                    bn: 'প্রয়োজনে এই শর্তাবলি হালনাগাদ করা হতে পারে। সর্বশেষ সংস্করণ সবসময় এই পেজে পাওয়া যাবে।',
                    en: 'These terms may be updated when needed. The latest version is always on this page.',
                },
            },
        ],
    },
    {
        id: 'privacy',
        googleText: {
            bn: 'আমরা আপনার কোন তথ্য সংগ্রহ করি, কেন করি এবং কীভাবে সুরক্ষিত রাখি — প্রযুক্তির পাঠশালা ইনস্টিটিউটের প্রাইভেসি ও কুকিজ পলিসি।',
            en: 'What information we collect, why we collect it and how we keep it safe: the privacy and cookies policy of Projuktir Pathshala Institute.',
        },
        icon: 'fa-solid fa-user-shield',
        name: { bn: 'প্রাইভেসি ও কুকিজ', en: 'Privacy & Cookies' },
        title: { bn: 'প্রাইভেসি', en: 'Privacy' },
        titleHighlight: { bn: 'ও কুকিজ পলিসি', en: '& Cookies Policy' },
        intro: {
            bn: 'আপনার ব্যক্তিগত তথ্যের গোপনীয়তা আমাদের কাছে গুরুত্বপূর্ণ। আমরা কোন তথ্য সংগ্রহ করি, কেন করি আর কীভাবে সুরক্ষিত রাখি, তা এই পেজে জানানো হলো।',
            en: 'The privacy of your personal information matters to us. This page explains what we collect, why we collect it and how we keep it safe.',
        },
        parts: [
            {
                title: { bn: 'যে তথ্য সংগ্রহ করি', en: 'What we collect' },
                points: [
                    {
                        bn: 'নাম, মোবাইল নম্বর, ইমেইল ও প্রয়োজনে ঠিকানা।',
                        en: 'Your name, mobile number, email and, when needed, your address.',
                    },
                    {
                        bn: 'পেমেন্টের রেফারেন্স নম্বর (কার্ড বা পিন নম্বর আমরা সংরক্ষণ করি না)।',
                        en: 'Payment reference numbers (we never store card numbers or PINs).',
                    },
                    {
                        bn: 'কোর্সের অগ্রগতি, অ্যাসাইনমেন্ট ও ক্লাসে উপস্থিতি।',
                        en: 'Course progress, assignments and class attendance.',
                    },
                    {
                        bn: 'ওয়েবসাইট ব্যবহারের সাধারণ তথ্য, যেমন ডিভাইস ও ব্রাউজারের ধরন।',
                        en: 'General website usage, such as device and browser type.',
                    },
                ],
            },
            {
                title: { bn: 'তথ্যের ব্যবহার', en: 'How we use it' },
                points: [
                    {
                        bn: 'ভর্তি, ক্লাসের আপডেট ও সাপোর্ট দিতে।',
                        en: 'To handle enrolment, class updates and support.',
                    },
                    { bn: 'সার্টিফিকেট তৈরি ও যাচাই করতে।', en: 'To issue and verify certificates.' },
                    {
                        bn: 'আপনার সম্মতি থাকলে নতুন কোর্স ও অফারের খবর জানাতে।',
                        en: 'With your consent, to tell you about new courses and offers.',
                    },
                    { bn: 'ওয়েবসাইট ও ক্লাসের মান উন্নত করতে।', en: 'To improve the website and our classes.' },
                ],
            },
            {
                title: { bn: 'কুকিজ ও ব্রাউজারে সংরক্ষিত তথ্য', en: 'Cookies and data saved in your browser' },
                text: {
                    bn: 'ভাষা, উইশলিস্ট ও লগইনের মতো পছন্দ মনে রাখতে আপনার ব্রাউজারে ছোট কিছু তথ্য সংরক্ষণ করা হয়। ব্রাউজারের সেটিংস থেকে যেকোনো সময় এগুলো মুছে ফেলতে পারেন; তবে তখন কিছু সুবিধা ঠিকমতো কাজ নাও করতে পারে।',
                    en: 'Small pieces of data are saved in your browser to remember choices such as language, wishlist and sign-in. You can clear them from your browser settings at any time, though some features may then not work properly.',
                },
            },
            {
                title: { bn: 'তথ্য শেয়ার', en: 'Sharing' },
                text: {
                    bn: 'আমরা আপনার তথ্য কারও কাছে বিক্রি করি না। শুধু পেমেন্ট সেবাদাতা, ক্লাসের প্ল্যাটফর্ম বা আইনি প্রয়োজনে যতটুকু দরকার, ততটুকুই শেয়ার করা হয়।',
                    en: 'We never sell your information. We share only what is needed with payment providers, class platforms or where the law requires it.',
                },
            },
            {
                title: { bn: 'তথ্যের নিরাপত্তা', en: 'Keeping it safe' },
                text: {
                    bn: 'আপনার তথ্য সুরক্ষিত রাখতে আমরা প্রয়োজনীয় প্রযুক্তিগত ও প্রশাসনিক ব্যবস্থা নিই, এবং শুধু দায়িত্বপ্রাপ্ত কর্মীরাই তা দেখতে পারেন।',
                    en: 'We take the technical and administrative steps needed to protect your information, and only authorised staff can see it.',
                },
            },
            {
                title: { bn: 'আপনার অধিকার', en: 'Your rights' },
                text: {
                    bn: 'নিজের তথ্য দেখা, সংশোধন বা মুছে ফেলার অনুরোধ করতে পারেন, এবং যেকোনো সময় প্রচারমূলক মেসেজ বন্ধ করতে পারেন। এজন্য নিচের ইমেইল বা ফোনে যোগাযোগ করুন।',
                    en: 'You can ask to see, correct or delete your information, and you can stop promotional messages at any time. Contact us by the email or phone below.',
                },
            },
        ],
    },
    {
        id: 'refund',
        googleText: {
            bn: 'কোর্স ফি কখন ও কীভাবে ফেরত পাওয়া যায় এবং আবেদনের নিয়ম — প্রযুক্তির পাঠশালা ইনস্টিটিউটের রিফান্ড পলিসি।',
            en: 'When and how a course fee is refunded, and how to apply: the refund policy of Projuktir Pathshala Institute.',
        },
        icon: 'fa-solid fa-rotate-left',
        name: { bn: 'রিফান্ড পলিসি', en: 'Refund Policy' },
        title: { bn: 'রিফান্ড', en: 'Refund' },
        titleHighlight: { bn: 'পলিসি', en: 'Policy' },
        intro: {
            bn: 'আমরা চাই প্রতিটি শিক্ষার্থী বুঝে-শুনে ভর্তি হোক। তাই ভর্তির আগে ফ্রি সেমিনার ও কাউন্সেলিংয়ের সুযোগ রাখা হয়েছে। এরপরও কোনো কারণে কোর্স চালিয়ে যেতে না পারলে নিচের নিয়মে ফি ফেরত বা ব্যাচ পরিবর্তনের সুযোগ আছে।',
            en: 'We want every learner to enrol knowing exactly what they are joining, which is why there are free seminars and counselling before you enrol. If you still cannot continue a course, you can get a refund or change batch under the rules below.',
        },
        parts: [
            {
                title: { bn: 'কখন ফি ফেরত পাবেন', en: 'When you get a refund' },
                points: [
                    {
                        bn: 'ব্যাচের প্রথম ক্লাস শুরুর আগে বাতিল করলে সম্পূর্ণ ফি ফেরত দেওয়া হবে।',
                        en: "Cancel before the batch's first class and the full fee is refunded.",
                    },
                    {
                        bn: 'প্রথম দুটি ক্লাসের মধ্যে আবেদন করলে পরিশোধিত ফি-র ৫০% ফেরত দেওয়া হবে।',
                        en: 'Apply within the first two classes and 50% of the fee paid is refunded.',
                    },
                    {
                        bn: 'আমাদের কারণে কোর্স বা ব্যাচ বাতিল হলে সম্পূর্ণ ফি ফেরত দেওয়া হবে।',
                        en: 'If we cancel a course or batch, the full fee is refunded.',
                    },
                ],
            },
            {
                title: { bn: 'কখন ফি ফেরত হবে না', en: 'When there is no refund' },
                points: [
                    { bn: 'তৃতীয় ক্লাস শুরু হওয়ার পর।', en: 'After the third class has started.' },
                    {
                        bn: 'রেকর্ডেড কোর্সের কনটেন্ট দেখা শুরু করার পর।',
                        en: 'Once you have started watching a recorded course.',
                    },
                    {
                        bn: 'ফ্রি কোর্স বা অফারের সাথে পাওয়া গিফট কোর্সের ক্ষেত্রে।',
                        en: 'For free courses and gift courses that come with an offer.',
                    },
                    {
                        bn: 'আচরণবিধি ভাঙার কারণে ভর্তি বাতিল হলে।',
                        en: 'When enrolment is cancelled for breaking the code of conduct.',
                    },
                ],
            },
            {
                title: { bn: 'ব্যাচ পরিবর্তন', en: 'Changing batch' },
                text: {
                    bn: 'ব্যক্তিগত কারণে ক্লাস চালিয়ে যেতে না পারলে কোর্স চলাকালীন একবার পরের যেকোনো ব্যাচে ফ্রি ট্রান্সফার নিতে পারবেন।',
                    en: 'If personal reasons stop you from continuing, you can move once, free of charge, to any later batch while the course is running.',
                },
            },
            {
                title: { bn: 'আবেদনের নিয়ম', en: 'How to apply' },
                text: {
                    bn: 'ভর্তির নাম, মোবাইল নম্বর ও পেমেন্টের রেফারেন্স নম্বরসহ নিচের ইমেইলে বা ফোনে আবেদন করুন। অনুমোদনের পর ৭–১০ কার্যদিবসের মধ্যে যে মাধ্যমে পেমেন্ট করেছিলেন, সেই মাধ্যমেই টাকা ফেরত দেওয়া হবে।',
                    en: 'Write to the email below or call us with the name you enrolled under, your mobile number and the payment reference. Once approved, the money is returned within 7–10 working days, by the same method you paid with.',
                },
            },
            {
                title: { bn: 'চার্জ', en: 'Charges' },
                text: {
                    bn: 'মোবাইল ব্যাংকিং বা ব্যাংকের লেনদেন খরচ ফেরতের পরিমাণ থেকে বাদ যেতে পারে।',
                    en: 'Mobile banking or bank transfer charges may be deducted from the refund.',
                },
            },
        ],
    },
    {
        id: 'disclaimer',
        googleText: {
            bn: 'ওয়েবসাইটের তথ্য, আয় ও ক্যারিয়ারের ফলাফল নিয়ে প্রযুক্তির পাঠশালা ইনস্টিটিউটের ডিসক্লেইমার। ভর্তির সিদ্ধান্তের আগে পড়ে নিন।',
            en: 'The disclaimer of Projuktir Pathshala Institute about the information on this website, income and career results. Please read it before you enrol.',
        },
        icon: 'fa-solid fa-circle-exclamation',
        name: { bn: 'ডিসক্লেইমার', en: 'Disclaimer' },
        title: { bn: 'ডিসক্লেইমার', en: 'Disclaimer' },
        intro: {
            bn: 'এই ওয়েবসাইটের তথ্য সাধারণ ধারণা দেওয়ার জন্য। তথ্যগুলো সঠিক ও হালনাগাদ রাখতে আমরা সবসময় চেষ্টা করি, তবে কোর্সের বিষয়বস্তু, ফি ও সময়সূচি পরিবর্তন হতে পারে।',
            en: 'The information on this website is for general guidance. We always try to keep it accurate and up to date, but course content, fees and schedules can change.',
        },
        parts: [
            {
                title: { bn: 'আয় বা চাকরির নিশ্চয়তা নয়', en: 'No guarantee of income or a job' },
                text: {
                    bn: 'সাফল্যের গল্প ও রিভিউগুলো আমাদের শিক্ষার্থীদের নিজস্ব অভিজ্ঞতা। কোর্স করলেই নির্দিষ্ট আয় বা চাকরির নিশ্চয়তা দেওয়া হয় না; ফলাফল নির্ভর করে শিক্ষার্থীর নিজের চেষ্টা, অনুশীলন আর বাজারের চাহিদার ওপর।',
                    en: "Success stories and reviews are our learners' own experiences. Taking a course does not guarantee any particular income or job; results depend on each learner's effort, practice and market demand.",
                },
            },
            {
                title: { bn: 'তৃতীয় পক্ষের প্ল্যাটফর্ম', en: 'Third-party platforms' },
                text: {
                    bn: 'Fiverr, Upwork, Facebook, Google-এর মতো প্ল্যাটফর্মের নিয়ম ও সিদ্ধান্ত তাদের নিজস্ব। সেসব প্ল্যাটফর্মে অ্যাকাউন্ট বন্ধ হওয়া বা পেমেন্ট আটকে যাওয়ার দায় আমাদের নয়।',
                    en: 'Platforms such as Fiverr, Upwork, Facebook and Google make their own rules and decisions. We are not responsible for accounts closed or payments held on those platforms.',
                },
            },
            {
                title: { bn: 'বাইরের লিংক', en: 'Outside links' },
                text: {
                    bn: 'ওয়েবসাইটে অন্য সাইটের লিংক থাকতে পারে। সেসব সাইটের বিষয়বস্তু ও প্রাইভেসি নীতির দায় সংশ্লিষ্ট সাইটের।',
                    en: 'This website may link to other sites. Those sites are responsible for their own content and privacy practices.',
                },
            },
            {
                title: { bn: 'ট্রেডমার্ক', en: 'Trademarks' },
                text: {
                    bn: 'ওয়েবসাইটে উল্লেখ করা টুল, সফটওয়্যার ও প্ল্যাটফর্মের নাম ও লোগো তাদের নিজ নিজ মালিকের। শুধু কোর্সের বিষয়বস্তু বোঝাতে এগুলো ব্যবহার করা হয়েছে।',
                    en: 'Names and logos of tools, software and platforms mentioned on this website belong to their owners and are used only to describe course content.',
                },
            },
            {
                title: { bn: 'ছবি ও উদাহরণ', en: 'Images and examples' },
                text: {
                    bn: 'ওয়েবসাইটের কিছু ছবি ও উদাহরণ বোঝানোর সুবিধার জন্য ব্যবহার করা হয়েছে, এবং বাস্তব ক্লাস বা ক্যাম্পাসের সাথে হুবহু নাও মিলতে পারে।',
                    en: 'Some images and examples on this website are used for illustration and may not match the actual classes or campus exactly.',
                },
            },
        ],
    },
];
