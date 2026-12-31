/* Terms, privacy, refund and disclaimer, written for the laws of Bangladesh as of December 2026. A lawyer has not read
   them yet. When one changes, change updatedDate too. They follow:
   - Personal Data Protection Act 2026 (No. 63): notice, consent, under 18, rights. Its fines and complaints start later
   - Digital Commerce Operation Guidelines 2021: terms in Bangla, refund in 10 days by the same method and without
     charges when we fail, complaints in 72 hours, transactions kept for 6 years
   - Consumer Rights Protection Act 2009: complaint in 30 days, hotline 16121. A new version was a draft in September 2026
   - Copyright Act 2023 */

export const legalText = {
    siteName: { bn: 'প্রযুক্তির পাঠশালা ইনস্টিটিউট', en: 'Projuktir Pathshala Institute' },
    updated: { bn: 'সর্বশেষ হালনাগাদ', en: 'Last updated' },
    updatedDate: '2026-12-30',
    question: { bn: 'কোনো প্রশ্ন থাকলে যোগাযোগ করুন', en: 'Questions? Get in touch' },
    phone: { text: { bn: '০১৭৩৩-৬৬২৪৩৫', en: '01733-662435' }, link: 'tel:+8801733662435' },
    email: { text: 'info@projuktirpathshala.com', link: 'mailto:info@projuktirpathshala.com' },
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
            bn: 'এই শর্তাবলি প্রযুক্তির পাঠশালা ইনস্টিটিউট (“আমরা”) এবং এই ওয়েবসাইট বা আমাদের কোর্স ব্যবহারকারীর (“আপনি”) মধ্যে একটি চুক্তি। অ্যাকাউন্ট খুললে বা কোর্স অর্ডার করলে আপনি এগুলো মেনে নিচ্ছেন। শর্তগুলো বাংলাদেশের আইন মেনে চলে; আইন আপনাকে যে অধিকার দেয়, এখানকার কোনো কথা তা কমায় না।',
            en: 'These terms are an agreement between Projuktir Pathshala Institute (“we”) and you, the person who uses this website or our courses. By opening an account or ordering a course you accept them. They follow the laws of Bangladesh, and nothing here takes away a right the law gives you.',
        },
        parts: [
            {
                title: { bn: 'অ্যাকাউন্ট ও ভর্তি', en: 'Account and enrolment' },
                points: [
                    {
                        bn: 'নিজের সঠিক নাম, মোবাইল নম্বর ও ইমেইল দিতে হবে। ভুল বা অন্যের তথ্য দিলে অ্যাকাউন্ট বা ভর্তি বাতিল হতে পারে।',
                        en: 'Give your own correct name, mobile number and email. An account or enrolment made with false details, or those of someone else, may be cancelled.',
                    },
                    {
                        bn: 'বয়স ১৮ বছরের কম হলে অ্যাকাউন্ট খোলা ও ভর্তির জন্য মা-বাবা বা আইনগত অভিভাবকের সম্মতি লাগবে।',
                        en: 'If you are under 18, a parent or legal guardian must agree before you open an account or enrol.',
                    },
                    {
                        bn: 'একটি অ্যাকাউন্ট শুধু একজনের জন্য। পাসওয়ার্ড কাউকে দেবেন না। অন্য কেউ অ্যাকাউন্ট ব্যবহার করছে মনে হলে সঙ্গে সঙ্গে আমাদের জানান।',
                        en: 'An account is for one person. Do not share the password, and tell us at once if you think someone else is using the account.',
                    },
                ],
            },
            {
                title: { bn: 'দাম ও পেমেন্ট', en: 'Price and payment' },
                points: [
                    {
                        bn: 'চেকআউটে যে মোট দাম দেখানো হয়, সেটাই দিতে হবে। অর্ডারের পর বাড়তি কোনো চার্জ যোগ করা হয় না।',
                        en: 'You pay the total shown at the checkout. No extra charge is added after the order.',
                    },
                    {
                        bn: 'চেকআউটে যে পেমেন্ট মাধ্যমগুলো দেখা যায়, শুধু সেগুলো দিয়েই পেমেন্ট করা যায়। ক্যাশ পেমেন্ট অফিসে দিতে হয়।',
                        en: 'You can pay with the methods shown at the checkout. Cash is paid at our office.',
                    },
                    {
                        bn: 'অনলাইন পেমেন্ট সফল হলে কোর্স নিজে থেকেই চালু হয়। ক্যাশ পেমেন্টে টাকা পাওয়ার পর আমরা অর্ডার নিশ্চিত করি, তখন কোর্স চালু হয়।',
                        en: 'After a successful online payment the course opens by itself. With cash, it opens when we have received the money and confirmed the order.',
                    },
                    {
                        bn: 'অফারের দাম ও কুপন শুধু নির্দিষ্ট সময় ও শর্তে চলে। কিস্তিতে ভর্তি হলে ঠিক করা তারিখের মধ্যে বাকি টাকা দিতে হবে।',
                        en: 'Offer prices and coupons only count for their period and conditions. If you pay in instalments, the rest is due by the agreed dates.',
                    },
                ],
            },
            {
                title: { bn: 'ক্লাস ও কোর্স', en: 'Classes and courses' },
                points: [
                    {
                        bn: 'প্রতিটি কোর্সের পেজে কোর্সের ধরন (অনলাইন, অফলাইন বা রেকর্ডেড), বিষয়বস্তু ও দাম লেখা থাকে। অর্ডারের আগে দেখে নিন।',
                        en: 'The page of each course shows its type (online, offline or recorded), content and price. Check them before you order.',
                    },
                    {
                        bn: 'প্রয়োজনে ক্লাসের সময়, মেন্টর বা ক্রম বদলাতে পারে; আগে থেকে জানানো হবে। কোর্সের মূল বিষয় বা মান কমে গেলে, কিংবা কোর্স না হলে, রিফান্ড পলিসি অনুযায়ী টাকা ফেরত পাবেন।',
                        en: 'Class times, the mentor or the order of lessons may change when needed, and you will be told in advance. If the main content or its quality is reduced, or the course does not take place, you get your money back under the Refund Policy.',
                    },
                    {
                        bn: 'নিজের ডিভাইস ও ইন্টারনেট সংযোগ আপনার দায়িত্ব। আমাদের দিক থেকে কোনো ক্লাস না হলে তার বদলে আরেকটি ক্লাস দেওয়া হবে।',
                        en: 'Your device and internet connection are your responsibility. A class that fails on our side is held again.',
                    },
                ],
            },
            {
                title: { bn: 'কনটেন্ট ও কপিরাইট', en: 'Content and copyright' },
                text: {
                    bn: 'ভিডিও, নোট, ফাইল, কুইজ ও ডিজাইনের মালিক আমরা বা আমাদের মেন্টর; এগুলো কপিরাইট আইন, ২০২৩ দিয়ে সুরক্ষিত। এগুলো শুধু আপনার নিজের শেখার জন্য। অনুমতি ছাড়া কপি, রেকর্ড, শেয়ার, বিক্রি বা প্রকাশ করলে ভর্তি বাতিল হতে পারে এবং আমরা আইনি ব্যবস্থা নিতে পারি। আপনার নিজের প্রজেক্ট ও অ্যাসাইনমেন্টের মালিক আপনিই।',
                    en: 'Videos, notes, files, quizzes and designs belong to us or our mentors and are protected by the Copyright Act, 2023. They are for your own learning only. Copying, recording, sharing, selling or publishing them without permission may end your enrolment, and we may take legal steps. Your own projects and assignments stay yours.',
                },
            },
            {
                title: { bn: 'আচরণ', en: 'Conduct' },
                points: [
                    {
                        bn: 'ক্লাসে, গ্রুপে, রিভিউ ও কমেন্টে সবার সাথে সম্মান রেখে কথা বলুন। হয়রানি, অশালীন ভাষা, ভুয়া তথ্য বা স্প্যাম চলবে না।',
                        en: 'Be respectful in classes, groups, reviews and comments. No harassment, offensive language, false information or spam.',
                    },
                    {
                        bn: 'হ্যাকিং, অন্যের অ্যাকাউন্টে ঢোকা বা ওয়েবসাইটের ক্ষতি করার চেষ্টা বাংলাদেশের সাইবার আইনে অপরাধ।',
                        en: 'Hacking, entering the account of someone else or trying to harm the website is an offence under the cyber law of Bangladesh.',
                    },
                    {
                        bn: 'নিয়ম ভাঙলে আগে সতর্ক করা হবে এবং আপনার কথা শোনা হবে। গুরুতর বা বারবার হলে ভর্তি বাতিল হতে পারে।',
                        en: 'We first give a warning and listen to you. A serious or repeated breach may end the enrolment.',
                    },
                ],
            },
            {
                title: { bn: 'সার্টিফিকেট', en: 'Certificate' },
                text: {
                    bn: 'কোর্সের নির্ধারিত ক্লাস, অ্যাসাইনমেন্ট ও ফাইনাল প্রজেক্ট শেষ করলে সার্টিফিকেট দেওয়া হয়, যা ওয়েবসাইটে যাচাই করা যায়। এটি আমাদের ইনস্টিটিউটের সার্টিফিকেট; কোর্সের পেজে আলাদা করে লেখা না থাকলে এটি সরকারি সনদ বা বোর্ড/বিশ্ববিদ্যালয়ের ডিগ্রি নয়।',
                    en: 'You get a certificate after the required classes, assignments and final project, and it can be checked on this website. It is a certificate of our institute. Unless the course page says so, it is not a government certificate or a degree of a board or university.',
                },
            },
            {
                title: { bn: 'ইনস্ট্রাক্টর ও মেন্টরদের জন্য', en: 'For instructors and mentors' },
                points: [
                    {
                        bn: 'আবেদনে সঠিক তথ্য ও নিজের কাগজপত্র দিতে হবে। আমরা অনুমোদন দেওয়ার পর কোর্স যোগ করা যায়, আর প্রতিটি কোর্স প্রকাশের আগে আমরা দেখে নিই।',
                        en: 'Give correct details and your own documents. You can add courses after our approval, and we check each course before it is published.',
                    },
                    {
                        bn: 'কোর্সের কনটেন্ট নিজের হতে হবে, বা ব্যবহারের অনুমতি থাকতে হবে।',
                        en: 'The content of your course must be your own, or you must have permission to use it.',
                    },
                    {
                        bn: 'কোর্স বিক্রি থেকে ইনস্ট্রাক্টরের অংশ আমাদের ঠিক করা হারে হিসাব হয় এবং ড্যাশবোর্ডে দেখা যায়। হার বদলালে আগে জানানো হবে, আর তা শুধু নতুন বিক্রিতে চলবে। কোনো পেমেন্ট ফেরত দেওয়া হলে তার অংশও বাদ যায়।',
                        en: 'The instructor’s share of a sale is counted at the rate we set and is shown in the dashboard. We announce a new rate in advance, and it only counts for new sales. When a payment is refunded, its share is taken back.',
                    },
                ],
            },
            {
                title: { bn: 'দায়', en: 'Liability' },
                text: {
                    bn: 'কোর্স ঠিকমতো দেওয়ার দায়িত্ব আমাদের। আমাদের ভুলে আপনার সরাসরি ক্ষতি হলে আইন অনুযায়ী আমরা দায়ী। বন্যা, ঘূর্ণিঝড়, বিদ্যুৎ বা ইন্টারনেট বিভ্রাট, সরকারি নিষেধাজ্ঞার মতো নিয়ন্ত্রণের বাইরের কারণে ক্লাস আটকে গেলে আমরা ৪৮ ঘণ্টার মধ্যে জানাব এবং নতুন সময় বা টাকা ফেরতের ব্যবস্থা করব।',
                    en: 'We are responsible for giving the course properly, and we answer under the law for direct damage caused by our fault. When something beyond our control stops a class, such as a flood, cyclone, power or internet failure or a government order, we tell you within 48 hours and offer a new time or a refund.',
                },
            },
            {
                title: { bn: 'অভিযোগ ও বিরোধ', en: 'Complaints and disputes' },
                points: [
                    {
                        bn: 'কোনো অভিযোগ থাকলে নিচের ফোন বা ইমেইলে জানান। আমরা ৭২ ঘণ্টার মধ্যে সমাধান করে আপনাকে জানানোর চেষ্টা করব।',
                        en: 'Send a complaint to the phone number or email below. We aim to solve it and answer you within 72 hours.',
                    },
                    {
                        bn: 'সমাধানে সন্তুষ্ট না হলে ঘটনার ৩০ দিনের মধ্যে জাতীয় ভোক্তা-অধিকার সংরক্ষণ অধিদপ্তরে অভিযোগ করতে পারেন (হটলাইন ১৬১২১)।',
                        en: 'If you are not satisfied, you can complain to the Directorate of National Consumer Rights Protection within 30 days of the event (hotline 16121).',
                    },
                    {
                        bn: 'এই শর্তাবলি বাংলাদেশের আইনে চলে, এবং বিরোধের বিচার বাংলাদেশের উপযুক্ত আদালতে হবে।',
                        en: 'These terms are under the laws of Bangladesh, and disputes go to the competent courts of Bangladesh.',
                    },
                ],
            },
            {
                title: { bn: 'শর্তের পরিবর্তন ও ভাষা', en: 'Changes and language' },
                text: {
                    bn: 'শর্ত বদলালে নতুন তারিখসহ এই পেজে দেওয়া হবে। আগের অর্ডারে অর্ডারের দিনের শর্তই চলবে। বাংলা ও ইংরেজির মধ্যে পার্থক্য হলে বাংলা লেখাটিই ধরা হবে।',
                    en: 'New terms are put on this page with their date. An earlier order keeps the terms of its own day. If the Bangla and English texts differ, the Bangla text counts.',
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
            bn: 'আমরা কোন তথ্য নিই, কেন নিই, কতদিন রাখি আর আপনার কী অধিকার আছে, তা এখানে সহজ ভাষায় লেখা আছে। ব্যক্তিগত উপাত্ত সুরক্ষা আইন, ২০২৬ (২০২৬ সালের ৬৩ নং আইন) মাথায় রেখে এটি তৈরি। আপনার তথ্যের দায়িত্বে আছে প্রযুক্তির পাঠশালা ইনস্টিটিউট, উত্তরা, ঢাকা ১২৩০।',
            en: 'This page says in plain words what we collect, why, how long we keep it and what your rights are. It is written with the Personal Data Protection Act, 2026 (Act No. 63 of 2026) in mind. Projuktir Pathshala Institute, Uttara, Dhaka 1230, is responsible for your information.',
        },
        parts: [
            {
                title: { bn: 'যে তথ্য নিই', en: 'What we collect' },
                points: [
                    {
                        bn: 'অ্যাকাউন্ট: নাম, মোবাইল নম্বর, ইমেইল ও প্রোফাইলের ছবি। পাসওয়ার্ড এমনভাবে রাখা হয় যে আমরাও পড়তে পারি না।',
                        en: 'Account: name, mobile number, email and profile picture. The password is kept in a form that we cannot read either.',
                    },
                    {
                        bn: 'অর্ডার: কোন কোর্স, দাম, পেমেন্টের মাধ্যম ও লেনদেন নম্বর। কার্ড নম্বর, পিন বা OTP আমরা কখনো পাই না; সেগুলো পেমেন্ট প্রতিষ্ঠানের পেজে দেওয়া হয়।',
                        en: 'Orders: the course, price, payment method and transaction number. We never receive a card number, PIN or OTP: those are typed on the page of the payment company.',
                    },
                    {
                        bn: 'পড়াশোনা: ব্যাচ, রোল, উপস্থিতি, কুইজ, অ্যাসাইনমেন্ট, অগ্রগতি, সার্টিফিকেট ও রিভিউ।',
                        en: 'Learning: batch, roll number, attendance, quizzes, assignments, progress, certificates and reviews.',
                    },
                    {
                        bn: 'যোগাযোগ: ফর্ম, সেমিনার, নিউজলেটার ও কমেন্টে যা লেখেন।',
                        en: 'Contact: what you write in our forms, for a seminar, the newsletter or a comment.',
                    },
                    {
                        bn: 'প্রযুক্তিগত তথ্য: আইপি ঠিকানা, ডিভাইস ও ব্রাউজারের ধরন এবং সাইন ইনের সময়।',
                        en: 'Technical: IP address, type of device and browser, and the time you sign in.',
                    },
                    {
                        bn: 'শুধু ইনস্ট্রাক্টর: এনআইডি বা পাসপোর্ট, টিআইএন (থাকলে), ব্যাংকের তথ্য, ঠিকানার প্রমাণ, সিভি, ছবি ও ছোট ভিডিও।',
                        en: 'Instructors only: NID or passport, TIN (if any), bank details, proof of address, CV, photo and a short video.',
                    },
                ],
            },
            {
                title: { bn: 'কেন ব্যবহার করি', en: 'Why we use it' },
                points: [
                    {
                        bn: 'ভর্তি, পেমেন্ট, ক্লাস, সার্টিফিকেট ও সাপোর্ট দিতে।',
                        en: 'For enrolment, payment, classes, certificates and support.',
                    },
                    {
                        bn: 'ইনস্ট্রাক্টরের পরিচয় যাচাই ও তাঁর পাওনা পরিশোধ করতে।',
                        en: 'To check who an instructor is and to pay what they earn.',
                    },
                    {
                        bn: 'জালিয়াতি ঠেকাতে, ওয়েবসাইট নিরাপদ রাখতে এবং হিসাব ও আইনের বাধ্যবাধকতা মানতে।',
                        en: 'To prevent fraud, keep the website safe, and meet accounting and legal duties.',
                    },
                    {
                        bn: 'আপনার সম্মতি থাকলে নতুন কোর্স ও অফারের খবর দিতে।',
                        en: 'With your consent, to tell you about new courses and offers.',
                    },
                ],
            },
            {
                title: { bn: 'আপনার সম্মতি', en: 'Your consent' },
                text: {
                    bn: 'ফর্ম পাঠানোর আগে এই পলিসি পড়ে নিন; সম্মতি দেওয়া আপনার নিজের ইচ্ছা। যেকোনো সময় সম্মতি ফিরিয়ে নিতে পারেন। তবে ভর্তি বা পেমেন্টের জন্য জরুরি তথ্য ছাড়া আমরা কোর্স দিতে পারব না। সম্মতি ফেরানোর আগে যা করা হয়েছে, তা বৈধ থাকবে।',
                    en: 'Read this policy before you send a form: the consent is your free choice, and you can take it back at any time. Without the details that enrolment or payment needs, we cannot give the course. What was done before you took the consent back stays valid.',
                },
            },
            {
                title: { bn: '১৮ বছরের কম বয়সীদের তথ্য', en: 'Children under 18' },
                text: {
                    bn: 'আইন অনুযায়ী ১৮ বছরের কম বয়সীরা শিশু। তাদের তথ্য নেওয়ার আগে মা-বাবা বা আইনগত অভিভাবকের সম্মতি লাগে। সম্মতি ছাড়া কোনো শিশুর তথ্য আমাদের কাছে এসেছে জানলে আমাদের বলুন, আমরা মুছে দেব।',
                    en: 'By law a person under 18 is a child, and a parent or legal guardian must agree before we take their information. Tell us if we have the details of a child without that consent, and we will delete them.',
                },
            },
            {
                title: { bn: 'কাদের সাথে শেয়ার হয়', en: 'Who we share it with' },
                points: [
                    { bn: 'আমরা কারও কাছে আপনার তথ্য বিক্রি করি না।', en: 'We never sell your information.' },
                    {
                        bn: 'কাজের জন্য যতটুকু দরকার, শুধু ততটুকু: পেমেন্ট প্রতিষ্ঠান, হোস্টিং, ইমেইল, ভিডিও ও অনলাইন ক্লাসের সেবা এবং আপনার কোর্সের মেন্টর।',
                        en: 'Only what the work needs: the payment company, hosting, email, video and online class services, and the mentor of your course.',
                    },
                    {
                        bn: 'আইন অনুযায়ী আদালত বা সরকারি কর্তৃপক্ষ চাইলে।',
                        en: 'A court or public authority, when the law requires it.',
                    },
                    {
                        bn: 'ইমেইল ও ভিডিওর মতো কিছু সেবার সার্ভার বাংলাদেশের বাইরে হতে পারে। তখনও শুধু প্রয়োজনীয় তথ্যই যায়।',
                        en: 'Some services, such as email and video, may have servers outside Bangladesh. Then too, only what is needed goes there.',
                    },
                ],
            },
            {
                title: { bn: 'কতদিন রাখি', en: 'How long we keep it' },
                points: [
                    {
                        bn: 'অ্যাকাউন্ট ও পড়াশোনার তথ্য: অ্যাকাউন্ট যতদিন থাকে।',
                        en: 'Account and learning: as long as the account exists.',
                    },
                    {
                        bn: 'অর্ডার ও পেমেন্টের হিসাব: কমপক্ষে ৬ বছর, কারণ ডিজিটাল কমার্স নির্দেশিকায় লেনদেনের তথ্য রাখতে বলা হয়েছে। অ্যাকাউন্ট মুছলেও এটি থাকে।',
                        en: 'Orders and payments: at least 6 years, because the digital commerce guideline asks us to keep transactions. They stay after the account is deleted.',
                    },
                    {
                        bn: 'সার্টিফিকেট নম্বর ও নাম: যাতে পরে যাচাই করা যায়, ততদিন।',
                        en: 'Certificate number and name: as long as the certificate should be checkable.',
                    },
                    {
                        bn: 'বাকি তথ্য: যে কাজে নেওয়া, তা শেষ হলে মুছে ফেলা হয়।',
                        en: 'Everything else: deleted when the purpose is over.',
                    },
                ],
            },
            {
                title: { bn: 'কুকিজ ও ব্রাউজারে রাখা তথ্য', en: 'Cookies and data in your browser' },
                text: {
                    bn: 'সাইন ইন, ভাষা ও কার্ট মনে রাখতে আপনার ব্রাউজারে অল্প কিছু তথ্য রাখা হয়। এগুলো ছাড়া ওয়েবসাইট ঠিকমতো চলে না। আমরা নিজেরা বিজ্ঞাপনের কুকি ব্যবহার করি না। পেজে থাকা ইউটিউব ভিডিও বা গুগল ম্যাপ তাদের নিজস্ব নিয়মে কুকি রাখতে পারে। ব্রাউজারের সেটিংস থেকে সব মুছতে পারেন; তখন আবার সাইন ইন করতে হবে।',
                    en: 'Small pieces of data stay in your browser to remember the sign-in, language and cart. The website does not work properly without them. We set no advertising cookies ourselves. A YouTube video or Google map on a page may set cookies under its own rules. You can clear everything in the browser settings, and then have to sign in again.',
                },
            },
            {
                title: { bn: 'নিরাপত্তা', en: 'Keeping it safe' },
                text: {
                    bn: 'তথ্য আদান-প্রদান এনক্রিপ্ট করা থাকে, আর শুধু দায়িত্বপ্রাপ্ত কর্মীরা দরকারি তথ্য দেখতে পারেন। তবু কোনো তথ্য ফাঁস হয়ে আপনার বড় ক্ষতির আশঙ্কা হলে আমরা আপনাকে এবং আইন অনুযায়ী কর্তৃপক্ষকে দ্রুত জানাব।',
                    en: 'The connection is encrypted, and only authorised staff see the information they need. If a leak could still cause you serious harm, we quickly tell you and, as the law requires, the authority.',
                },
            },
            {
                title: { bn: 'আপনার অধিকার', en: 'Your rights' },
                points: [
                    {
                        bn: 'আপনার কোন তথ্য আমাদের কাছে আছে তা জানা এবং তার কপি নেওয়া।',
                        en: 'To know what we have about you, and to get a copy.',
                    },
                    {
                        bn: 'ভুল তথ্য ঠিক করানো। আবেদনের ৩০ দিনের মধ্যে আমরা জানাব।',
                        en: 'To have wrong information corrected. We answer within 30 days of the request.',
                    },
                    {
                        bn: 'তথ্য মুছে ফেলতে বলা, ব্যবহারে আপত্তি জানানো এবং সম্মতি ফিরিয়ে নেওয়া। আইনের কারণে কিছু রাখতে হলে কারণটি লিখে জানাব।',
                        en: 'To ask for deletion, to object to a use, and to take back consent. If the law makes us keep something, we tell you the reason in writing.',
                    },
                    {
                        bn: 'প্রচারমূলক মেসেজ বন্ধ করা, যেকোনো সময়।',
                        en: 'To stop promotional messages at any time.',
                    },
                    {
                        bn: 'আমাদের উত্তরে সন্তুষ্ট না হলে আইনে নির্ধারিত কর্তৃপক্ষ, জাতীয় উপাত্ত ব্যবস্থাপনা কর্তৃপক্ষের কাছে যাওয়া। এর অভিযোগ ব্যবস্থা সরকার চালু করার পর তা কার্যকর হবে।',
                        en: 'If our answer does not satisfy you, to go to the authority named by the law, the National Data Management Authority, once the government has started its complaint system.',
                    },
                ],
            },
            {
                title: { bn: 'আবেদন ও পরিবর্তন', en: 'Requests and changes' },
                text: {
                    bn: 'যেকোনো আবেদন নিচের ইমেইলে লিখে পাঠান, অ্যাকাউন্টের ইমেইল থেকে পাঠালে যাচাই সহজ হয়। পলিসি বদলালে নতুন তারিখসহ এই পেজে দেওয়া হবে; বড় পরিবর্তন হলে আলাদা করে জানানো হবে।',
                    en: 'Send any request in writing to the email below, best from the email of your account, so we can check that it is you. A new policy is put on this page with its date, and we tell you about a big change separately.',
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
            bn: 'ভর্তির আগে ফ্রি সেমিনার ও কাউন্সেলিংয়ে সব জেনে নিতে পারেন। এরপরও কোর্স চালাতে না পারলে, বা আমরা কোর্স দিতে না পারলে, নিচের নিয়মে টাকা ফেরত পাবেন। এই নিয়ম ভোক্তা-অধিকার সংরক্ষণ আইন, ২০০৯ ও ডিজিটাল কমার্স পরিচালনা নির্দেশিকা, ২০২১ মাথায় রেখে তৈরি।',
            en: 'Free seminars and counselling let you find out everything before you enrol. If you still cannot continue, or we cannot give the course, you get your money back under these rules. They are written with the Consumer Rights Protection Act, 2009 and the Digital Commerce Operation Guidelines, 2021 in mind.',
        },
        parts: [
            {
                title: { bn: 'আমাদের কারণে হলে: পুরো টাকা', en: 'When it is because of us: all of it' },
                points: [
                    {
                        bn: 'কোর্স বা ব্যাচ বাতিল হলে, কিংবা কথামতো শুরু না হলে এবং আপনি নতুন তারিখ না চাইলে।',
                        en: 'A course or batch is cancelled, or does not start as promised and you do not want the new date.',
                    },
                    {
                        bn: 'কোর্সের পেজে যা লেখা ছিল তার সাথে কোর্সের বড় ধরনের অমিল থাকলে এবং আমরা তা ঠিক করতে না পারলে।',
                        en: 'The course is very different from what its page said, and we cannot put it right.',
                    },
                    {
                        bn: 'একই কোর্সের টাকা দুবার কাটা হলে, বা টাকা কাটার পরও কোর্স চালু না হলে।',
                        en: 'You were charged twice for the same course, or were charged and the course did not open.',
                    },
                    {
                        bn: 'এসব ক্ষেত্রে কোনো চার্জ কাটা হয় না; লেনদেনের খরচ আমরা দিই।',
                        en: 'Nothing is deducted in these cases: we pay the transaction charges.',
                    },
                ],
            },
            {
                title: { bn: 'আপনি নিজে বাতিল করলে', en: 'When you cancel' },
                points: [
                    {
                        bn: 'ব্যাচের প্রথম ক্লাস শুরুর আগে: পুরো ফি।',
                        en: 'Before the first class of the batch: the full fee.',
                    },
                    {
                        bn: 'প্রথম দুটি ক্লাসের মধ্যে: পরিশোধিত ফি-র ৫০%।',
                        en: 'Within the first two classes: 50% of the fee paid.',
                    },
                    {
                        bn: 'রেকর্ডেড কোর্স: দেখা শুরু করার আগে পুরো ফি।',
                        en: 'Recorded course: the full fee, before you start watching.',
                    },
                    {
                        bn: 'এই তিন ক্ষেত্রে মোবাইল ব্যাংকিং বা ব্যাংকের আসল লেনদেন খরচটুকু বাদ যেতে পারে; কত বাদ গেল তা জানানো হবে।',
                        en: 'In these three cases the actual charge of the mobile banking or bank may be deducted, and we tell you how much.',
                    },
                ],
            },
            {
                title: { bn: 'কখন ফেরত হয় না', en: 'When there is no refund' },
                points: [
                    {
                        bn: 'নিজে বাতিল করলে তৃতীয় ক্লাস শুরু হওয়ার পর, বা রেকর্ডেড কোর্স দেখা শুরু করার পর।',
                        en: 'When you cancel after the third class has started, or after you have started watching a recorded course.',
                    },
                    {
                        bn: 'ফ্রি কোর্স ও অফারের সাথে পাওয়া গিফট কোর্স।',
                        en: 'Free courses, and gift courses that come with an offer.',
                    },
                    {
                        bn: 'আচরণবিধি গুরুতরভাবে ভাঙার কারণে ভর্তি বাতিল হলে।',
                        en: 'When the enrolment ended because of a serious breach of the code of conduct.',
                    },
                    {
                        bn: 'আমাদের কারণে কোর্স না হলে এই সীমাগুলো চলবে না।',
                        en: 'These limits do not count when the course fails because of us.',
                    },
                ],
            },
            {
                title: { bn: 'ব্যাচ পরিবর্তন', en: 'Changing batch' },
                text: {
                    bn: 'ব্যক্তিগত কারণে ক্লাস চালাতে না পারলে কোর্স চলাকালীন একবার পরের যেকোনো ব্যাচে বিনা খরচে যেতে পারবেন।',
                    en: 'If personal reasons stop you, you can move once, free of charge, to any later batch while the course is running.',
                },
            },
            {
                title: { bn: 'কীভাবে আবেদন করবেন', en: 'How to apply' },
                text: {
                    bn: 'অর্ডার নম্বর (PP- দিয়ে শুরু), নাম, মোবাইল নম্বর ও কারণ লিখে নিচের ইমেইলে পাঠান বা ফোন করুন। অর্ডার নম্বর “আমার কোর্স ও অর্ডার” পেজে আছে। আমরা ৭২ ঘণ্টার মধ্যে সিদ্ধান্ত জানানোর চেষ্টা করব। আবেদন না মানলে কারণ জানানো হবে।',
                    en: 'Email or call us with the order number (it starts with PP-), your name, mobile number and the reason. The order number is under “My Courses & Orders”. We aim to tell you the decision within 72 hours, and give the reason if we say no.',
                },
            },
            {
                title: { bn: 'টাকা কবে ও কীভাবে পাবেন', en: 'When and how you get the money' },
                text: {
                    bn: 'আবেদন অনুমোদনের ১০ দিনের মধ্যে, যে মাধ্যমে পেমেন্ট করেছিলেন সেই মাধ্যমেই টাকা পাঠানো হয়। আমরা কোর্স দিতে না পারলে, যেদিন তা নিশ্চিত হয় সেদিন থেকে ১০ দিন ধরা হয়। ব্যাংক বা পেমেন্ট প্রতিষ্ঠানের নিজস্ব সময় এর সাথে যোগ হতে পারে। ক্যাশ পেমেন্ট অফিস থেকে রসিদসহ ফেরত দেওয়া হয়। টাকা পাঠানো হলে কোর্সটি বন্ধ হয়ে যায়।',
                    en: 'Within 10 days of the approval, by the same method you paid with. When we cannot give the course, the 10 days start on the day that is certain. The bank or payment company may need its own time on top. Cash is returned at our office with a receipt. The course closes when the money has been sent.',
                },
            },
            {
                title: { bn: 'সমাধান না পেলে', en: 'If it is not solved' },
                text: {
                    bn: 'আগে আমাদের জানান, আমরা দ্রুত সমাধানের চেষ্টা করব। তারপরও সমাধান না হলে ঘটনার ৩০ দিনের মধ্যে জাতীয় ভোক্তা-অধিকার সংরক্ষণ অধিদপ্তরে লিখিত অভিযোগ করতে পারেন (হটলাইন ১৬১২১)।',
                    en: 'Tell us first, and we will try to solve it quickly. If that fails, you can complain in writing to the Directorate of National Consumer Rights Protection within 30 days of the event (hotline 16121).',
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
            bn: 'ওয়েবসাইটের তথ্য কোর্স বেছে নিতে সাহায্য করার জন্য। আমরা তা সঠিক ও হালনাগাদ রাখার চেষ্টা করি। কোনো ভুল চোখে পড়লে জানান, ঠিক করে দেব। আইন আপনাকে ভোক্তা হিসেবে যে অধিকার দেয়, এই পেজ তা কমায় না।',
            en: 'The information on this website helps you choose a course. We try to keep it correct and up to date: tell us about a mistake and we will fix it. This page does not reduce the rights the law gives you as a consumer.',
        },
        parts: [
            {
                title: { bn: 'আয় বা চাকরির নিশ্চয়তা নয়', en: 'No guarantee of income or a job' },
                text: {
                    bn: 'কোর্স করলেই নির্দিষ্ট আয়, চাকরি বা ফ্রিল্যান্সিং কাজ পাওয়ার নিশ্চয়তা আমরা দিই না। ফল নির্ভর করে আপনার চেষ্টা, অনুশীলন, দক্ষতা ও বাজারের চাহিদার ওপর। আয় নিয়ে এমন নিশ্চয়তা কেউ আমাদের নামে দিলে আমাদের জানান।',
                    en: 'We do not promise a certain income, job or freelance work after a course. The result depends on your effort, practice, skill and the market. Tell us if anyone makes such a promise in our name.',
                },
            },
            {
                title: { bn: 'সাফল্যের গল্প ও রিভিউ', en: 'Success stories and reviews' },
                text: {
                    bn: 'এগুলো ব্যক্তিগত অভিজ্ঞতা; সবার ফল একরকম হবে না। শিক্ষার্থীদের রিভিউ প্রকাশের আগে আমরা দেখে নিই, যাতে গালাগাল, স্প্যাম বা ব্যক্তিগত তথ্য না থাকে।',
                    en: 'These are personal experiences, and not everyone gets the same result. We read reviews of students before they are published, to keep out abuse, spam and private details.',
                },
            },
            {
                title: { bn: 'দাম, সময়সূচি ও কোর্সের তথ্য', en: 'Prices, schedules and course details' },
                text: {
                    bn: 'এগুলো বদলাতে পারে। তবে অর্ডার করার সময় যে দাম দেখেছেন, আপনার জন্য সেটাই থাকবে।',
                    en: 'These can change. The price you saw when you ordered stays the price for you.',
                },
            },
            {
                title: {
                    bn: 'সাধারণ তথ্য, পেশাদার পরামর্শ নয়',
                    en: 'General information, not professional advice',
                },
                text: {
                    bn: 'ব্লগ, ক্লাস ও সেমিনারের কথা শেখানোর জন্য। আইন, কর, বিনিয়োগ বা চিকিৎসার সিদ্ধান্তের আগে যোগ্য পেশাদারের পরামর্শ নিন।',
                    en: 'Our blog, classes and seminars are for teaching. Ask a qualified professional before a decision about law, tax, investment or health.',
                },
            },
            {
                title: { bn: 'অন্য প্ল্যাটফর্ম ও লিংক', en: 'Other platforms and links' },
                text: {
                    bn: 'Fiverr, Upwork, Facebook, Google-এর মতো প্ল্যাটফর্ম নিজেদের নিয়মে চলে। সেখানে অ্যাকাউন্ট বন্ধ হওয়া বা পেমেন্ট আটকে যাওয়া আমাদের নিয়ন্ত্রণে নেই। আমাদের পেজ থেকে অন্য সাইটে গেলে সেই সাইটের নিয়ম চলবে।',
                    en: 'Platforms such as Fiverr, Upwork, Facebook and Google follow their own rules. A closed account or a held payment there is beyond our control. When you follow a link to another site, the rules of that site count.',
                },
            },
            {
                title: { bn: 'নাম ও লোগো', en: 'Names and logos' },
                text: {
                    bn: 'টুল, সফটওয়্যার ও প্ল্যাটফর্মের নাম ও লোগো তাদের নিজ নিজ মালিকের। কোর্সের বিষয় বোঝাতে এগুলো দেখানো হয়েছে; এর মানে এই নয় যে তারা আমাদের কোর্স অনুমোদন করেছে।',
                    en: 'Names and logos of tools, software and platforms belong to their owners. They show what a course is about, and do not mean that the owners approve our courses.',
                },
            },
            {
                title: { bn: 'ছবি ও উদাহরণ', en: 'Images and examples' },
                text: {
                    bn: 'কিছু ছবি ও উদাহরণ শুধু বোঝানোর জন্য; বাস্তব ক্লাস বা ক্যাম্পাসের সাথে হুবহু নাও মিলতে পারে।',
                    en: 'Some images and examples are only for illustration and may not match the real classes or campus exactly.',
                },
            },
        ],
    },
];
