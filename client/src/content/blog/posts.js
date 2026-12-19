/* All blog posts. The newest date comes first on the page by itself */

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

/* id        the address of the post: /blog/ai-future
   category  id in blogCategories
   author    id in content/mentors.js
   courseId  course on the same topic, id in content/courses.js
   tips      shown in the "Key points" box after the second part */
export const blogPosts = [
    {
        id: 'wordpress-site',
        category: 'web',
        author: 'shovon',
        date: '2026-12-10',
        minutes: 7,
        courseId: 19,
        image: '/images/blog/wordpress-site.jpg',
        title: {
            bn: 'কোডিং ছাড়াই ওয়ার্ডপ্রেসে প্রথম ওয়েবসাইট বানানোর সহজ গাইড',
            en: 'A Simple Guide to Building Your First WordPress Website Without Coding',
        },
        excerpt: {
            bn: 'ডোমেইন কেনা থেকে থিম বসানো পর্যন্ত — এক দিনেই নিজের প্রফেশনাল ওয়েবসাইট দাঁড় করানোর ধাপগুলো।',
            en: 'From buying a domain to installing a theme — the steps to launch a professional website in a single day.',
        },
        intro: {
            bn: 'নিজের ব্যবসা, পোর্টফোলিও বা ব্লগের জন্য ওয়েবসাইট বানাতে এখন প্রোগ্রামার হওয়া লাগে না। ওয়ার্ডপ্রেস দিয়ে কয়েক ঘণ্টাতেই একটি সুন্দর, মোবাইল-ফ্রেন্ডলি সাইট তৈরি করা যায়।',
            en: 'You no longer need to be a programmer to build a website for your business, portfolio or blog. With WordPress you can make a clean, mobile-friendly site in a few hours.',
        },
        parts: [
            {
                title: { bn: 'ডোমেইন ও হোস্টিং বেছে নিন', en: 'Choose a domain and hosting' },
                text: {
                    bn: 'ছোট ও মনে রাখার মতো একটি ডোমেইন নাম নিন। হোস্টিং কেনার সময় দেখুন সেখানে এক ক্লিকে ওয়ার্ডপ্রেস ইনস্টলের সুবিধা আর ফ্রি SSL আছে কি না।',
                    en: 'Pick a short, memorable domain name. When buying hosting, check for one-click WordPress install and free SSL.',
                },
            },
            {
                title: { bn: 'সঠিক থিম বসান', en: 'Install the right theme' },
                text: {
                    bn: 'হালকা ও দ্রুত লোড হয় এমন থিম বেছে নিন। Astra বা Kadence-এর মতো থিমে রেডিমেড ডিজাইন থাকে, শুধু লেখা আর ছবি বদলালেই চলে।',
                    en: 'Choose a light, fast-loading theme. Themes like Astra or Kadence come with ready-made designs — just change the text and images.',
                },
            },
            {
                title: { bn: 'জরুরি প্লাগইনগুলো যোগ করুন', en: 'Add the essential plugins' },
                text: {
                    bn: 'নিরাপত্তা, ব্যাকআপ, SEO আর কন্টাক্ট ফর্মের জন্য একটি করে ভালো প্লাগইন যথেষ্ট। অপ্রয়োজনীয় প্লাগইন সাইটকে ধীর করে দেয়।',
                    en: 'One good plugin each for security, backups, SEO and contact forms is enough. Unneeded plugins slow your site down.',
                },
            },
        ],
        tips: [
            { bn: 'প্রতি সপ্তাহে সাইটের ব্যাকআপ রাখুন', en: 'Back up your site every week' },
            { bn: 'ছবি আপলোডের আগে সাইজ কমিয়ে নিন', en: 'Shrink images before uploading' },
            { bn: 'থিম ও প্লাগইন নিয়মিত আপডেট করুন', en: 'Keep themes and plugins updated' },
            {
                bn: 'মোবাইলে সাইট কেমন দেখায় তা অবশ্যই যাচাই করুন',
                en: 'Always check how the site looks on mobile',
            },
        ],
        quote: {
            bn: 'ভালো ওয়েবসাইট মানে জটিল ডিজাইন নয় — দ্রুত, পরিষ্কার আর সহজে ব্যবহারযোগ্য সাইট।',
            en: 'A good website is not a complicated design — it is a fast, clean and easy-to-use site.',
        },
        ending: {
            bn: 'প্রথম সাইটটি নিখুঁত হবে না, আর সেটাই স্বাভাবিক। বানাতে বানাতেই আপনি শিখবেন, আর কয়েকটি প্রজেক্টের পর ক্লায়েন্টের জন্যও কাজ করতে পারবেন।',
            en: 'Your first site will not be perfect, and that is normal. You learn by building, and after a few projects you can start working for clients.',
        },
        tags: [
            { bn: 'ওয়ার্ডপ্রেস', en: 'WordPress' },
            { bn: 'ওয়েবসাইট', en: 'Website' },
            { bn: 'নো-কোড', en: 'No-code' },
            { bn: 'থিম', en: 'Themes' },
        ],
    },
    {
        id: 'design-portfolio',
        category: 'design',
        author: 'nipa',
        date: '2026-12-08',
        minutes: 6,
        courseId: 2,
        image: '/images/blog/design-portfolio.jpg',
        title: {
            bn: 'নতুনদের জন্য গ্রাফিক ডিজাইন পোর্টফোলিও তৈরির টিপস',
            en: 'Tips for Building a Graphic Design Portfolio as a Beginner',
        },
        excerpt: {
            bn: 'ক্লায়েন্ট আগে আপনার কাজ দেখে, তারপর সিদ্ধান্ত নেয়। কীভাবে অল্প কাজ দিয়েও শক্তিশালী পোর্টফোলিও বানাবেন।',
            en: 'Clients look at your work before they decide. How to build a strong portfolio even with only a few projects.',
        },
        intro: {
            bn: 'ডিজাইনারের সবচেয়ে বড় পরিচয় তার পোর্টফোলিও। সার্টিফিকেটের চেয়েও ক্লায়েন্ট বেশি গুরুত্ব দেয় আপনি আগে কী ধরনের কাজ করেছেন তার ওপর।',
            en: 'A designer’s biggest introduction is the portfolio. Clients care more about what you have made than about your certificates.',
        },
        parts: [
            {
                title: { bn: 'পরিমাণ নয়, মান দেখান', en: 'Show quality, not quantity' },
                text: {
                    bn: 'বিশটি সাধারণ কাজের চেয়ে ছয়টি দারুণ কাজ অনেক বেশি কার্যকর। যে কাজগুলো নিয়ে আপনি সবচেয়ে বেশি গর্বিত, শুধু সেগুলোই রাখুন।',
                    en: 'Six great pieces beat twenty ordinary ones. Keep only the work you are most proud of.',
                },
            },
            {
                title: { bn: 'প্রতিটি কাজের গল্প বলুন', en: 'Tell the story of each piece' },
                text: {
                    bn: 'শুধু ছবি নয় — সমস্যা কী ছিল, আপনি কীভাবে ভেবেছেন আর ফলাফল কী হলো তা দুই-তিন লাইনে লিখুন। এতে আপনার চিন্তার ধরন বোঝা যায়।',
                    en: 'Not just images — write two or three lines on the problem, how you thought about it and the result. It shows how you think.',
                },
            },
            {
                title: { bn: 'নিজেই প্রজেক্ট তৈরি করুন', en: 'Create your own projects' },
                text: {
                    bn: 'ক্লায়েন্ট না থাকলেও কাল্পনিক ব্র্যান্ডের লোগো, পোস্টার বা সোশ্যাল মিডিয়া ডিজাইন করুন। এগুলোও পোর্টফোলিওতে রাখা যায়।',
                    en: 'Even without clients, design logos, posters or social media posts for an imaginary brand. These belong in a portfolio too.',
                },
            },
        ],
        tips: [
            { bn: 'Behance ও Dribbble-এ প্রোফাইল খুলুন', en: 'Open Behance and Dribbble profiles' },
            { bn: 'মকআপ ব্যবহার করে কাজ বাস্তব করে দেখান', en: 'Use mockups to show work in real life' },
            { bn: 'একই স্টাইলের কাজ পাশাপাশি সাজান', en: 'Group work with the same style together' },
            { bn: 'প্রতি তিন মাসে পোর্টফোলিও আপডেট করুন', en: 'Update your portfolio every three months' },
        ],
        quote: {
            bn: 'আপনার পোর্টফোলিও এমন হোক, যেটা দেখে ক্লায়েন্ট বলে — ঠিক এমনটাই আমার দরকার।',
            en: 'Make a portfolio that makes a client say — this is exactly what I need.',
        },
        ending: {
            bn: 'পোর্টফোলিও কখনো শেষ হয় না, এটা আপনার দক্ষতার সাথে সাথে বড় হয়। আজই একটি নতুন প্রজেক্ট শুরু করুন।',
            en: 'A portfolio is never finished; it grows with your skills. Start a new project today.',
        },
        tags: [
            { bn: 'গ্রাফিক ডিজাইন', en: 'Graphic Design' },
            { bn: 'পোর্টফোলিও', en: 'Portfolio' },
            { bn: 'Behance', en: 'Behance' },
            { bn: 'ক্লায়েন্ট', en: 'Clients' },
        ],
    },
    {
        id: 'ai-future',
        isFeatured: true,
        category: 'ai',
        author: 'hasan',
        date: '2026-12-03',
        minutes: 8,
        courseId: 11,
        image: '/images/blog/ai-future.jpg',
        title: {
            bn: 'AI প্রযুক্তির ভবিষ্যৎ: নতুন ট্রেন্ড ও সম্ভাবনা',
            en: 'The Future of AI: New Trends and Opportunities',
        },
        excerpt: {
            bn: 'কীভাবে AI আমাদের কাজ, শেখা আর যোগাযোগের ধরন বদলে দিচ্ছে, আর সামনে কী অপেক্ষা করছে।',
            en: 'How AI is changing the way we work, learn and communicate — and what lies ahead.',
        },
        intro: {
            bn: 'কয়েক বছর আগেও AI ছিল শুধু গবেষণাগারের বিষয়। আজ মোবাইলের কিবোর্ড থেকে অফিসের রিপোর্ট পর্যন্ত সবখানে AI কাজ করছে, আর এই পরিবর্তন সবে শুরু।',
            en: 'A few years ago AI was a research-lab topic. Today it works everywhere, from your phone keyboard to office reports, and the change has only just begun.',
        },
        parts: [
            {
                title: { bn: 'কাজের ধরন বদলে দিচ্ছে AI', en: 'AI is changing how we work' },
                text: {
                    bn: 'লেখা, ডিজাইন, কোডিং আর ডেটা বিশ্লেষণের মতো কাজে AI এখন সহকারীর ভূমিকা নিচ্ছে। যারা AI টুলস ব্যবহার জানেন, তারা একই কাজ কয়েক গুণ দ্রুত শেষ করতে পারছেন।',
                    en: 'In writing, design, coding and data analysis, AI now acts as an assistant. People who know AI tools finish the same work several times faster.',
                },
            },
            {
                title: { bn: 'নতুন যে পেশাগুলো তৈরি হচ্ছে', en: 'New jobs are appearing' },
                text: {
                    bn: 'AI অটোমেশন স্পেশালিস্ট, প্রম্পট রাইটার আর AI কনটেন্ট এডিটরের মতো পদ এখন চাকরির বিজ্ঞাপনে নিয়মিত দেখা যায়। এগুলোর বেশিরভাগই কয়েক বছর আগে ছিল না।',
                    en: 'Roles like AI automation specialist, prompt writer and AI content editor now appear in job ads regularly. Most of them did not exist a few years ago.',
                },
            },
            {
                title: {
                    bn: 'বাংলাদেশের তরুণদের জন্য সুযোগ',
                    en: 'Opportunities for young people in Bangladesh',
                },
                text: {
                    bn: 'ফ্রিল্যান্সিং মার্কেটপ্লেসে AI-সংক্রান্ত কাজের চাহিদা দ্রুত বাড়ছে। সঠিক দক্ষতা থাকলে ঘরে বসেই বিদেশি ক্লায়েন্টের সাথে এই কাজগুলো করা সম্ভব।',
                    en: 'Demand for AI work on freelancing marketplaces is rising fast. With the right skills you can do this work for overseas clients from home.',
                },
            },
        ],
        tips: [
            {
                bn: 'প্রতিদিন অন্তত একটি AI টুল ব্যবহারের অভ্যাস গড়ুন',
                en: 'Build a habit of using at least one AI tool every day',
            },
            { bn: 'AI-এর উত্তর সবসময় নিজে যাচাই করে নিন', en: 'Always check AI answers yourself' },
            {
                bn: 'নিজের পেশার কাজে AI কীভাবে লাগে তা আগে শিখুন',
                en: 'Learn how AI helps in your own field first',
            },
            { bn: 'অটোমেশনের মৌলিক ধারণা রাখুন', en: 'Understand the basics of automation' },
        ],
        quote: {
            bn: 'AI আপনার চাকরি নেবে না, কিন্তু যিনি AI ব্যবহার জানেন তিনি হয়তো নেবেন।',
            en: 'AI will not take your job, but someone who knows how to use AI might.',
        },
        ending: {
            bn: 'তাই এখনই সময় AI-কে ভয় না পেয়ে কাজের সঙ্গী বানানোর। ছোট ছোট টুল দিয়ে শুরু করুন, ধীরে ধীরে বড় অটোমেশনের দিকে এগোন।',
            en: 'So now is the time to make AI a work partner instead of fearing it. Start with small tools and move step by step towards bigger automation.',
        },
        tags: [
            { bn: 'AI', en: 'AI' },
            { bn: 'ChatGPT', en: 'ChatGPT' },
            { bn: 'অটোমেশন', en: 'Automation' },
            { bn: 'ভবিষ্যৎ', en: 'Future' },
        ],
    },
    {
        id: 'facebook-ads',
        category: 'marketing',
        author: 'belal',
        date: '2026-12-01',
        minutes: 7,
        courseId: 18,
        image: '/images/blog/facebook-ads.jpg',
        title: {
            bn: 'ফেসবুক অ্যাডে কম খরচে বেশি সেল: বিগিনারদের গাইড',
            en: 'More Sales for Less with Facebook Ads: A Beginner’s Guide',
        },
        excerpt: {
            bn: 'অডিয়েন্স বাছাই, ক্রিয়েটিভ আর বাজেট — ছোট ব্যবসার জন্য ফেসবুক বিজ্ঞাপনের কার্যকর কৌশল।',
            en: 'Audience, creative and budget — practical Facebook ad tactics for small businesses.',
        },
        intro: {
            bn: 'বাংলাদেশে অনলাইন ব্যবসার বড় অংশই চলে ফেসবুকে। কিন্তু অনেকেই বুস্ট বাটনে টাকা খরচ করে আশানুরূপ ফল পান না। সঠিক পরিকল্পনা থাকলে অল্প বাজেটেও ভালো সেল সম্ভব।',
            en: 'A large share of online business in Bangladesh runs on Facebook. Yet many people spend money on the Boost button without good results. With the right plan, even a small budget can sell well.',
        },
        parts: [
            {
                title: { bn: 'বুস্ট নয়, Ads Manager ব্যবহার করুন', en: 'Use Ads Manager, not Boost' },
                text: {
                    bn: 'Ads Manager-এ আপনি লক্ষ্য, অডিয়েন্স আর বাজেট নিজের মতো ঠিক করতে পারেন। এতে খরচের প্রতিটি টাকার হিসাব পরিষ্কার থাকে।',
                    en: 'Ads Manager lets you set the goal, audience and budget yourself, so every taka you spend is clearly tracked.',
                },
            },
            {
                title: { bn: 'সঠিক অডিয়েন্স বাছাই করুন', en: 'Choose the right audience' },
                text: {
                    bn: 'বয়স, এলাকা আর আগ্রহ মিলিয়ে ছোট কিন্তু নির্দিষ্ট অডিয়েন্স তৈরি করুন। যারা আগে আপনার পেজে এসেছে, তাদের আবার দেখানো (রিটার্গেটিং) সবচেয়ে লাভজনক।',
                    en: 'Combine age, location and interests into a small but specific audience. Showing ads again to people who already visited your page (retargeting) pays best.',
                },
            },
            {
                title: { bn: 'ক্রিয়েটিভ পরীক্ষা করুন', en: 'Test your creatives' },
                text: {
                    bn: 'একই পণ্যের দুই-তিনটি ভিন্ন ছবি বা ভিডিও দিয়ে বিজ্ঞাপন চালান। কয়েক দিন পর যেটি ভালো ফল দেয়, বাজেট সেখানে বাড়ান।',
                    en: 'Run ads with two or three different images or videos of the same product. After a few days, move budget to the one that performs best.',
                },
            },
        ],
        tips: [
            { bn: 'প্রথম সপ্তাহে ছোট বাজেটে পরীক্ষা করুন', en: 'Test with a small budget in the first week' },
            { bn: 'Meta Pixel বসিয়ে সেল ট্র্যাক করুন', en: 'Install the Meta Pixel to track sales' },
            { bn: 'ভিডিও অ্যাড সাধারণত বেশি সাড়া পায়', en: 'Video ads usually get more response' },
            { bn: 'প্রতিটি বিজ্ঞাপনে স্পষ্ট কল-টু-অ্যাকশন দিন', en: 'Give every ad a clear call to action' },
        ],
        quote: {
            bn: 'বেশি টাকা খরচ করলেই বেশি সেল হয় না — সঠিক মানুষের কাছে সঠিক বার্তা পৌঁছানোই আসল।',
            en: 'Spending more does not mean selling more — reaching the right people with the right message is what counts.',
        },
        ending: {
            bn: 'বিজ্ঞাপন চালানো একটি চলমান পরীক্ষা। ডেটা দেখুন, শিখুন আর প্রতি সপ্তাহে একটু একটু করে উন্নত করুন।',
            en: 'Advertising is an ongoing experiment. Watch the data, learn and improve a little every week.',
        },
        tags: [
            { bn: 'ফেসবুক অ্যাড', en: 'Facebook Ads' },
            { bn: 'Meta Ads', en: 'Meta Ads' },
            { bn: 'সোশ্যাল মিডিয়া', en: 'Social Media' },
            { bn: 'সেল', en: 'Sales' },
        ],
    },
    {
        id: 'remote-job',
        category: 'freelance',
        author: 'belal',
        date: '2026-11-28',
        minutes: 6,
        courseId: 1,
        image: '/images/blog/remote-job.jpg',
        title: {
            bn: 'বাংলাদেশে রিমোট জব ও ফ্রিল্যান্সিং: শুরু করবেন যেভাবে',
            en: 'Remote Jobs and Freelancing in Bangladesh: How to Start',
        },
        excerpt: {
            bn: 'ঘরে বসে দেশি-বিদেশি প্রতিষ্ঠানে কাজ পাওয়ার ধাপগুলো সহজ ভাষায়।',
            en: 'The steps to land work with local and overseas companies from home, in plain words.',
        },
        intro: {
            bn: 'ইন্টারনেটের কল্যাণে এখন ঢাকার বাইরে থেকেও বিদেশি কোম্পানিতে কাজ করা যায়। তবে শুরুটা সঠিকভাবে করতে পারলে পথটা অনেক সহজ হয়।',
            en: 'Thanks to the internet, you can now work for overseas companies even from outside Dhaka. Starting the right way makes the path much easier.',
        },
        parts: [
            {
                title: { bn: 'একটি দক্ষতায় ভালো হোন', en: 'Get good at one skill' },
                text: {
                    bn: 'সবকিছু একসাথে না শিখে একটি চাহিদাসম্পন্ন দক্ষতা বেছে নিন — যেমন ডিজিটাল মার্কেটিং, ডিজাইন বা ওয়েব ডেভেলপমেন্ট। গভীরভাবে শিখলে কাজ পাওয়া সহজ হয়।',
                    en: 'Instead of learning everything at once, pick one in-demand skill — digital marketing, design or web development. Learning it deeply makes work easier to find.',
                },
            },
            {
                title: { bn: 'প্রোফাইল ও পোর্টফোলিও গুছিয়ে নিন', en: 'Polish your profile and portfolio' },
                text: {
                    bn: 'LinkedIn, Upwork বা Fiverr-এ পরিষ্কার ছবি, স্পষ্ট বিবরণ আর কাজের নমুনা দিয়ে প্রোফাইল সাজান। প্রথম ইমপ্রেশনই অনেক সময় কাজ এনে দেয়।',
                    en: 'Set up LinkedIn, Upwork or Fiverr with a clear photo, a clear description and work samples. A first impression often brings the work.',
                },
            },
            {
                title: { bn: 'যোগাযোগে পেশাদার হোন', en: 'Communicate professionally' },
                text: {
                    bn: 'সময়মতো উত্তর দেওয়া, ডেডলাইন মেনে কাজ জমা দেওয়া আর ভদ্র ইংরেজিতে কথা বলা — এগুলোই দীর্ঘমেয়াদি ক্লায়েন্ট তৈরি করে।',
                    en: 'Replying on time, meeting deadlines and writing polite English — these build long-term clients.',
                },
            },
        ],
        tips: [
            { bn: 'প্রতিদিন নির্দিষ্ট সময় কাজের জন্য রাখুন', en: 'Set fixed working hours every day' },
            {
                bn: 'পেমেন্ট মাধ্যম (Payoneer, ব্যাংক) আগেই ঠিক করুন',
                en: 'Set up payment methods (Payoneer, bank) early',
            },
            { bn: 'ছোট কাজ দিয়ে শুরু করে রিভিউ জমান', en: 'Start with small jobs to collect reviews' },
            { bn: 'ইংরেজি যোগাযোগ দক্ষতা বাড়ান', en: 'Improve your English communication' },
        ],
        quote: {
            bn: 'রিমোট কাজে আপনার ঠিকানা নয়, আপনার দক্ষতা আর বিশ্বস্ততাই আসল পরিচয়।',
            en: 'In remote work, your skills and reliability matter, not your address.',
        },
        ending: {
            bn: 'ধৈর্য ধরে লেগে থাকলে প্রথম কাজটি আসবেই। তারপর একটির পর একটি কাজই আপনার ক্যারিয়ার গড়ে দেবে।',
            en: 'Stay patient and consistent and the first job will come. After that, one job leads to the next and builds your career.',
        },
        tags: [
            { bn: 'রিমোট জব', en: 'Remote Jobs' },
            { bn: 'ফ্রিল্যান্সিং', en: 'Freelancing' },
            { bn: 'Upwork', en: 'Upwork' },
            { bn: 'ক্যারিয়ার', en: 'Career' },
        ],
    },
    {
        id: 'first-order',
        category: 'freelance',
        author: 'nipa',
        date: '2026-11-25',
        minutes: 5,
        courseId: 2,
        image: '/images/blog/first-order.jpg',
        title: {
            bn: 'ফাইভারে প্রথম অর্ডার পাওয়ার কার্যকর কৌশল',
            en: 'Proven Ways to Get Your First Order on Fiverr',
        },
        excerpt: {
            bn: 'নতুন অ্যাকাউন্টে রিভিউ ছাড়া অর্ডার পাওয়া কঠিন মনে হয়? এই কৌশলগুলো প্রথম অর্ডারের পথ খুলে দেবে।',
            en: 'Finding it hard to get orders on a new account with no reviews? These tactics open the way to your first order.',
        },
        intro: {
            bn: 'ফাইভারে হাজারো বিক্রেতার ভিড়ে নতুন অ্যাকাউন্টের গিগ চোখে পড়ানো সত্যিই চ্যালেঞ্জ। কিন্তু সঠিকভাবে গিগ সাজালে প্রথম অর্ডার খুব দূরে নয়।',
            en: 'Getting a new account’s gig noticed among thousands of sellers is a real challenge. But with a well-built gig, the first order is not far away.',
        },
        parts: [
            {
                title: { bn: 'নির্দিষ্ট সার্ভিস নিয়ে গিগ বানান', en: 'Build a gig around a specific service' },
                text: {
                    bn: '"আমি সব ডিজাইন করি" না লিখে "রেস্টুরেন্টের জন্য মিনিমাল লোগো"-এর মতো নির্দিষ্ট সার্ভিস দিন। নির্দিষ্ট গিগ সার্চে সহজে আসে।',
                    en: 'Instead of “I design everything”, offer something specific like “minimal logos for restaurants”. Specific gigs show up in search more easily.',
                },
            },
            {
                title: {
                    bn: 'টাইটেল ও ট্যাগে সঠিক কিওয়ার্ড দিন',
                    en: 'Use the right keywords in title and tags',
                },
                text: {
                    bn: 'ক্রেতারা কী লিখে খোঁজে তা ভাবুন এবং সেই শব্দগুলো টাইটেল, ট্যাগ আর বিবরণে ব্যবহার করুন।',
                    en: 'Think about what buyers type when they search, and use those words in your title, tags and description.',
                },
            },
            {
                title: { bn: 'আকর্ষণীয় গিগ ইমেজ ও ভিডিও দিন', en: 'Add an attractive gig image and video' },
                text: {
                    bn: 'গিগের প্রথম ছবিই ক্রেতাকে ক্লিক করায়। পরিষ্কার, পেশাদার ছবি আর ছোট একটি ভিডিও অর্ডারের সম্ভাবনা বাড়ায়।',
                    en: 'The first gig image is what makes a buyer click. A clean, professional image and a short video raise your chances of an order.',
                },
            },
        ],
        tips: [
            { bn: 'প্রতিদিন নির্দিষ্ট সময় অনলাইনে থাকুন', en: 'Stay online at fixed times every day' },
            { bn: 'ক্রেতাদের ব্রিফে নিয়মিত অফার পাঠান', en: 'Send offers to buyer briefs regularly' },
            { bn: 'মেসেজের উত্তর এক ঘণ্টার মধ্যে দিন', en: 'Reply to messages within an hour' },
            { bn: 'শুরুতে দাম একটু কম রেখে রিভিউ জমান', en: 'Start a little cheaper to collect reviews' },
        ],
        quote: {
            bn: 'প্রথম অর্ডারটাই সবচেয়ে কঠিন — এরপর আপনার কাজই আপনার বিজ্ঞাপন।',
            en: 'The first order is the hardest — after that, your work becomes your advertisement.',
        },
        ending: {
            bn: 'হতাশ হবেন না, গিগ নিয়মিত উন্নত করুন আর শিখতে থাকুন। প্রথম অর্ডার এলে সেটি এমনভাবে করুন যেন ক্লায়েন্ট আবার ফিরে আসে।',
            en: 'Do not lose heart; keep improving your gig and keep learning. When the first order comes, do it so well that the client comes back.',
        },
        tags: [
            { bn: 'Fiverr', en: 'Fiverr' },
            { bn: 'প্রথম অর্ডার', en: 'First Order' },
            { bn: 'গিগ', en: 'Gig' },
            { bn: 'ফ্রিল্যান্সিং', en: 'Freelancing' },
        ],
    },
    {
        id: 'seo-backlink',
        category: 'marketing',
        author: 'belal',
        date: '2026-11-20',
        minutes: 6,
        courseId: 4,
        image: '/images/blog/seo-backlink.jpg',
        title: { bn: 'SEO-তে ব্যাকলিংক অডিট কেন জরুরি?', en: 'Why a Backlink Audit Matters in SEO' },
        excerpt: {
            bn: 'ক্ষতিকর ব্যাকলিংক চেনার উপায় এবং ওয়েবসাইটের র‍্যাংকিং ঠিক রাখার কৌশল।',
            en: 'How to spot harmful backlinks and keep your website’s ranking healthy.',
        },
        intro: {
            bn: 'ব্যাকলিংক এখনো গুগলের র‍্যাংকিংয়ের অন্যতম গুরুত্বপূর্ণ বিষয়। কিন্তু সব লিংক ভালো নয় — কিছু লিংক উল্টো আপনার সাইটের ক্ষতি করতে পারে।',
            en: 'Backlinks are still one of Google’s most important ranking factors. But not every link is good — some can actually hurt your site.',
        },
        parts: [
            {
                title: { bn: 'ব্যাকলিংক অডিট কী', en: 'What a backlink audit is' },
                text: {
                    bn: 'আপনার সাইটে কোন কোন ওয়েবসাইট লিংক দিয়েছে এবং সেগুলোর মান কেমন, তা পরীক্ষা করাকেই ব্যাকলিংক অডিট বলে। এতে ভালো ও খারাপ লিংক আলাদা করা যায়।',
                    en: 'A backlink audit checks which websites link to yours and how good those links are, so you can separate good links from bad ones.',
                },
            },
            {
                title: { bn: 'ক্ষতিকর লিংক চেনার উপায়', en: 'How to spot harmful links' },
                text: {
                    bn: 'অপ্রাসঙ্গিক বিষয়ের সাইট, স্প্যামে ভরা পেজ বা হঠাৎ করে আসা শত শত লিংক সাধারণত বিপদের সংকেত। এ ধরনের লিংক গুগলের পেনাল্টির কারণ হতে পারে।',
                    en: 'Unrelated sites, spam-filled pages or hundreds of links appearing suddenly are usually warning signs. Such links can lead to a Google penalty.',
                },
            },
            {
                title: { bn: 'কীভাবে সমাধান করবেন', en: 'How to fix it' },
                text: {
                    bn: 'প্রথমে সাইটের মালিককে লিংক সরাতে অনুরোধ করুন। কাজ না হলে Google Search Console-এর Disavow টুল ব্যবহার করে লিংকগুলো অগ্রাহ্য করতে বলুন।',
                    en: 'First ask the site owner to remove the link. If that fails, use the Disavow tool in Google Search Console to ask Google to ignore those links.',
                },
            },
        ],
        tips: [
            { bn: 'প্রতি তিন মাসে একবার অডিট করুন', en: 'Run an audit every three months' },
            {
                bn: 'Ahrefs বা Semrush দিয়ে লিংক তালিকা নিন',
                en: 'Pull your link list with Ahrefs or Semrush',
            },
            { bn: 'প্রাসঙ্গিক ও মানসম্মত সাইট থেকে লিংক নিন', en: 'Earn links from relevant, quality sites' },
            { bn: 'লিংক কেনা থেকে বিরত থাকুন', en: 'Avoid buying links' },
        ],
        quote: {
            bn: 'একটি ভালো সাইটের লিংক একশোটি স্প্যাম লিংকের চেয়ে বেশি মূল্যবান।',
            en: 'One link from a good site is worth more than a hundred spam links.',
        },
        ending: {
            bn: 'নিয়মিত অডিট আপনার সাইটকে নিরাপদ রাখে আর র‍্যাংকিং ধরে রাখতে সাহায্য করে। SEO-তে ধারাবাহিকতাই সাফল্যের চাবি।',
            en: 'Regular audits keep your site safe and help you hold your ranking. In SEO, consistency is the key to success.',
        },
        tags: [
            { bn: 'SEO', en: 'SEO' },
            { bn: 'ব্যাকলিংক', en: 'Backlinks' },
            { bn: 'গুগল র‍্যাংকিং', en: 'Google Ranking' },
            { bn: 'অডিট', en: 'Audit' },
        ],
    },
    {
        id: 'excel-formulas',
        category: 'career',
        author: 'hasan',
        date: '2026-11-15',
        minutes: 6,
        courseId: 10,
        image: '/images/blog/excel-formulas.jpg',
        title: {
            bn: 'চাকরির বাজারে এক্সেলের জরুরি ফর্মুলাগুলো',
            en: 'Essential Excel Formulas for the Job Market',
        },
        excerpt: {
            bn: 'অফিসের প্রায় সব কাজেই এক্সেল লাগে। যে ফর্মুলাগুলো জানলে কাজ অর্ধেক সময়ে শেষ হবে।',
            en: 'Almost every office task needs Excel. The formulas that will get your work done in half the time.',
        },
        intro: {
            bn: 'অফিস, ব্যাংক বা এনজিও — প্রায় সব প্রতিষ্ঠানেই এক্সেল জানা কর্মীর চাহিদা বেশি। কয়েকটি ফর্মুলা ভালোভাবে জানলেই আপনি সহকর্মীদের থেকে এগিয়ে থাকবেন।',
            en: 'Offices, banks and NGOs all want staff who know Excel. Master a few formulas and you will be ahead of your colleagues.',
        },
        parts: [
            {
                title: { bn: 'হিসাবের মৌলিক ফর্মুলা', en: 'Basic calculation formulas' },
                text: {
                    bn: 'SUM, AVERAGE, COUNT আর ROUND দিয়ে দৈনন্দিন হিসাবের বেশিরভাগ কাজ হয়ে যায়। এগুলো দিয়েই শুরু করুন।',
                    en: 'SUM, AVERAGE, COUNT and ROUND cover most everyday calculations. Start with these.',
                },
            },
            {
                title: { bn: 'শর্তভিত্তিক ফর্মুলা', en: 'Conditional formulas' },
                text: {
                    bn: 'IF, SUMIF আর COUNTIF দিয়ে শর্ত অনুযায়ী হিসাব করা যায় — যেমন কোন বিভাগের বিক্রি কত বা কতজন টার্গেট পূরণ করেছে।',
                    en: 'IF, SUMIF and COUNTIF calculate by condition — such as sales per department or how many people met a target.',
                },
            },
            {
                title: { bn: 'ডেটা খোঁজার ফর্মুলা', en: 'Lookup formulas' },
                text: {
                    bn: 'XLOOKUP বা VLOOKUP দিয়ে বড় তালিকা থেকে মুহূর্তেই তথ্য খুঁজে আনা যায়। রিপোর্ট বানানোর কাজে এগুলো সবচেয়ে বেশি লাগে।',
                    en: 'XLOOKUP or VLOOKUP pull information from a large list in an instant. They are used most when building reports.',
                },
            },
        ],
        tips: [
            { bn: 'কিবোর্ড শর্টকাট শিখে সময় বাঁচান', en: 'Save time by learning keyboard shortcuts' },
            { bn: 'Pivot Table দিয়ে দ্রুত রিপোর্ট বানান', en: 'Build quick reports with Pivot Tables' },
            { bn: 'ডেটা সবসময় টেবিল আকারে রাখুন', en: 'Always keep data in table form' },
            { bn: 'নিজের কাজের ডেটা দিয়ে অনুশীলন করুন', en: 'Practise with data from your own work' },
        ],
        quote: {
            bn: 'এক্সেল জানা মানে শুধু হিসাব নয় — দ্রুত ও নির্ভুলভাবে সিদ্ধান্ত নেওয়ার ক্ষমতা।',
            en: 'Knowing Excel is not just calculation — it is the power to decide quickly and accurately.',
        },
        ending: {
            bn: 'প্রতিদিন আধা ঘণ্টা অনুশীলন করলে এক মাসেই এক্সেলে আত্মবিশ্বাসী হয়ে উঠবেন। ইন্টারভিউতেও এটি আপনাকে আলাদা করে তুলবে।',
            en: 'Practise half an hour a day and you will feel confident in Excel within a month. It will set you apart in interviews too.',
        },
        tags: [
            { bn: 'এক্সেল', en: 'Excel' },
            { bn: 'অফিস', en: 'Office' },
            { bn: 'ফর্মুলা', en: 'Formulas' },
            { bn: 'চাকরি', en: 'Jobs' },
        ],
    },
    {
        id: 'study-hacks',
        category: 'career',
        author: 'hasan',
        date: '2026-11-10',
        minutes: 5,
        courseId: 20,
        image: '/images/blog/study-hacks.jpg',
        title: {
            bn: 'অনলাইনে শেখার সময় মনোযোগ ধরে রাখার কৌশল',
            en: 'How to Stay Focused While Learning Online',
        },
        excerpt: {
            bn: 'ভিডিও ক্লাসে মন বসে না? কয়েকটি সহজ অভ্যাসে অনলাইন শেখা হবে আরও কার্যকর।',
            en: 'Hard to concentrate in video classes? A few simple habits make online learning far more effective.',
        },
        intro: {
            bn: 'অনলাইনে শেখার সবচেয়ে বড় সুবিধা হলো স্বাধীনতা, আর সবচেয়ে বড় চ্যালেঞ্জও সেটাই। নিজে নিজে মনোযোগ ধরে রাখতে কিছু নিয়ম মেনে চলা দরকার।',
            en: 'Freedom is the biggest advantage of learning online, and also its biggest challenge. Staying focused on your own takes a few rules.',
        },
        parts: [
            {
                title: { bn: 'শেখার জন্য নির্দিষ্ট জায়গা ও সময় রাখুন', en: 'Keep a set place and time to learn' },
                text: {
                    bn: 'প্রতিদিন একই সময়ে, একই জায়গায় বসে পড়লে মস্তিষ্ক দ্রুত শেখার মুডে চলে আসে। বিছানায় শুয়ে ক্লাস করা এড়িয়ে চলুন।',
                    en: 'Studying at the same time and place every day puts your brain into learning mode faster. Avoid taking classes lying in bed.',
                },
            },
            {
                title: { bn: 'ছোট ছোট সেশনে ভাগ করুন', en: 'Split learning into short sessions' },
                text: {
                    bn: '২৫ মিনিট মনোযোগ দিয়ে পড়ে ৫ মিনিট বিরতি নিন (পোমোডোরো পদ্ধতি)। এতে ক্লান্তি কম হয় আর মনে থাকে বেশি।',
                    en: 'Study for 25 focused minutes, then take a 5-minute break (the Pomodoro method). You get less tired and remember more.',
                },
            },
            {
                title: { bn: 'শিখে সাথে সাথে প্রয়োগ করুন', en: 'Apply what you learn right away' },
                text: {
                    bn: 'শুধু ভিডিও দেখলে শেখা অসম্পূর্ণ থাকে। প্রতিটি ক্লাসের পর ছোট একটি অনুশীলন বা প্রজেক্ট করুন।',
                    en: 'Only watching videos leaves learning incomplete. After every class, do a small exercise or project.',
                },
            },
        ],
        tips: [
            { bn: 'পড়ার সময় ফোনের নোটিফিকেশন বন্ধ রাখুন', en: 'Turn off phone notifications while studying' },
            { bn: 'হাতে লিখে নোট নিন', en: 'Take notes by hand' },
            { bn: 'সপ্তাহে একবার আগের পড়া রিভিশন দিন', en: 'Revise earlier lessons once a week' },
            { bn: 'স্টাডি গ্রুপে প্রশ্ন করুন ও উত্তর দিন', en: 'Ask and answer questions in a study group' },
        ],
        quote: {
            bn: 'যা শিখলেন তা কাউকে বুঝিয়ে বলতে পারলেই বুঝবেন সত্যিই শিখেছেন।',
            en: 'If you can explain it to someone else, you have truly learned it.',
        },
        ending: {
            bn: 'অভ্যাস একদিনে তৈরি হয় না। আজ থেকে একটি কৌশল দিয়ে শুরু করুন, দুই সপ্তাহ পর পার্থক্যটা নিজেই টের পাবেন।',
            en: 'Habits are not built in a day. Start with one tip today and you will feel the difference in two weeks.',
        },
        tags: [
            { bn: 'অনলাইন শিক্ষা', en: 'Online Learning' },
            { bn: 'পড়াশোনা', en: 'Study' },
            { bn: 'প্রোডাক্টিভিটি', en: 'Productivity' },
            { bn: 'অভ্যাস', en: 'Habits' },
        ],
    },
];
