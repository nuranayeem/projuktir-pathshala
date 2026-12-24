/* What a course teaches. Every course shows the details of its category.
   id: the id in courseCategories
   modules: the curriculum, every module has its own lessons */

export const categoryDetails = [
    {
        id: 'marketing',
        description: {
            bn: 'AI টুলস ব্যবহার করে সোশ্যাল মিডিয়া, SEO, গুগল অ্যাডস আর ইমেইল মার্কেটিং হাতে-কলমে শিখুন। কোর্স শেষে নিজের ব্যবসা, চাকরি কিংবা ফ্রিল্যান্সিং — যেকোনো জায়গায় কাজ করার মতো দক্ষ হয়ে উঠবেন।',
            en: 'Learn social media, SEO, Google Ads and email marketing hands-on, powered by AI tools. By the end you will be ready to work for your own business, a company or freelance clients.',
        },
        learn: [
            {
                bn: 'ফেসবুক ও ইনস্টাগ্রামে সফল অ্যাড ক্যাম্পেইন চালানো',
                en: 'Run successful Facebook and Instagram ad campaigns',
            },
            {
                bn: 'ওয়েবসাইটকে গুগলের প্রথম পাতায় আনার SEO কৌশল',
                en: 'SEO strategies to reach Google’s first page',
            },
            { bn: 'গুগল অ্যাডস দিয়ে টার্গেটেড কাস্টমার আনা', en: 'Bring targeted customers with Google Ads' },
            { bn: 'ইমেইল মার্কেটিং অটোমেশন সেটআপ', en: 'Set up email marketing automation' },
            { bn: 'AI টুলস দিয়ে কনটেন্ট ও ক্রিয়েটিভ তৈরি', en: 'Create content and creatives with AI tools' },
            {
                bn: 'Analytics দেখে রিপোর্ট বানানো ও সিদ্ধান্ত নেওয়া',
                en: 'Read analytics, build reports and make decisions',
            },
        ],
        tools: [
            'Meta Ads Manager',
            'Google Ads',
            'Google Analytics 4',
            'Search Console',
            'Mailchimp',
            'ChatGPT',
            'Canva',
        ],
        modules: [
            {
                title: 'Digital Marketing Foundations',
                lessons: ['Marketing funnel', 'Buyer persona', 'Channel strategy'],
            },
            {
                title: 'Social Media Marketing',
                lessons: ['Page setup & content plan', 'Meta Ads campaigns', 'Retargeting & pixel'],
            },
            {
                title: 'Search Engine Optimization',
                lessons: ['Keyword research', 'On-page & technical SEO', 'Link building'],
            },
            {
                title: 'Google Ads & YouTube Ads',
                lessons: ['Search campaigns', 'Display & video ads', 'Conversion tracking'],
            },
            {
                title: 'Email Marketing & Automation',
                lessons: ['List building', 'Campaign design', 'Automation flows'],
            },
            {
                title: 'Analytics, AI & Freelancing',
                lessons: ['GA4 reports', 'AI content workflow', 'Marketplace profile & gigs'],
            },
        ],
        jobs: [
            { bn: 'ডিজিটাল মার্কেটার', en: 'Digital Marketer' },
            { bn: 'SEO স্পেশালিস্ট', en: 'SEO Specialist' },
            { bn: 'সোশ্যাল মিডিয়া ম্যানেজার', en: 'Social Media Manager' },
            { bn: 'পারফরম্যান্স মার্কেটার', en: 'Performance Marketer' },
            { bn: 'ফ্রিল্যান্সার', en: 'Freelancer' },
        ],
    },
    {
        id: 'design',
        description: {
            bn: 'ফটোশপ, ইলাস্ট্রেটর, ফিগমা আর AI ডিজাইন টুলস দিয়ে লোগো, ব্র্যান্ডিং, সোশ্যাল মিডিয়া পোস্ট ও UI ডিজাইন শিখুন। প্রতিটি মডিউলে বাস্তব প্রজেক্ট করে পোর্টফোলিও তৈরি হবে।',
            en: 'Learn logos, branding, social media posts and UI design with Photoshop, Illustrator, Figma and AI design tools. Every module includes a real project for your portfolio.',
        },
        learn: [
            { bn: 'ডিজাইনের মূলনীতি, কালার ও টাইপোগ্রাফি', en: 'Design principles, colour and typography' },
            { bn: 'প্রফেশনাল লোগো ও ব্র্যান্ড আইডেন্টিটি', en: 'Professional logos and brand identity' },
            { bn: 'সোশ্যাল মিডিয়া ও অ্যাড ব্যানার ডিজাইন', en: 'Social media and ad banner design' },
            { bn: 'ফটো এডিটিং ও ম্যানিপুলেশন', en: 'Photo editing and manipulation' },
            { bn: 'AI দিয়ে দ্রুত ডিজাইন আইডিয়া তৈরি', en: 'Generate design ideas quickly with AI' },
            { bn: 'মার্কেটপ্লেসে ক্লায়েন্টের কাজ ডেলিভারি', en: 'Deliver client work on marketplaces' },
        ],
        tools: ['Photoshop', 'Illustrator', 'Figma', 'Canva', 'Midjourney'],
        modules: [
            { title: 'Design Fundamentals', lessons: ['Colour theory', 'Typography', 'Layout & grid'] },
            { title: 'Adobe Photoshop', lessons: ['Retouching', 'Manipulation', 'Social media posts'] },
            { title: 'Adobe Illustrator', lessons: ['Vector tools', 'Logo design', 'Brand identity'] },
            {
                title: 'Print & Packaging',
                lessons: ['Business card & flyer', 'Packaging mockups', 'Print-ready files'],
            },
            { title: 'UI Design with Figma', lessons: ['Wireframes', 'Components', 'Prototype'] },
            {
                title: 'AI Design & Freelancing',
                lessons: ['AI image tools', 'Portfolio on Behance', 'Client communication'],
            },
        ],
        jobs: [
            { bn: 'গ্রাফিক ডিজাইনার', en: 'Graphic Designer' },
            { bn: 'ব্র্যান্ড ডিজাইনার', en: 'Brand Designer' },
            { bn: 'UI ডিজাইনার', en: 'UI Designer' },
            { bn: 'সোশ্যাল মিডিয়া ডিজাইনার', en: 'Social Media Designer' },
            { bn: 'ফ্রিল্যান্সার', en: 'Freelancer' },
        ],
    },
    {
        id: 'web',
        description: {
            bn: 'HTML, CSS, JavaScript থেকে শুরু করে React, Node.js আর ডাটাবেস — একটি পূর্ণাঙ্গ ওয়েবসাইট বা ওয়েব অ্যাপ নিজে বানানোর সব ধাপ শিখুন। কোর্সে একাধিক লাইভ প্রজেক্ট ডিপ্লয় করবেন।',
            en: 'From HTML, CSS and JavaScript to React, Node.js and databases — learn every step of building a complete website or web app yourself, and deploy several live projects.',
        },
        learn: [
            { bn: 'রেসপন্সিভ ওয়েবসাইট ডিজাইন ও ডেভেলপমেন্ট', en: 'Responsive website design and development' },
            { bn: 'আধুনিক JavaScript (ES6+) ভালোভাবে বোঝা', en: 'A solid grasp of modern JavaScript (ES6+)' },
            { bn: 'React দিয়ে ইন্টারেক্টিভ ফ্রন্টএন্ড', en: 'Interactive front-ends with React' },
            { bn: 'Node.js ও Express দিয়ে API তৈরি', en: 'Build APIs with Node.js and Express' },
            { bn: 'MongoDB ডাটাবেস ও অথেনটিকেশন', en: 'MongoDB databases and authentication' },
            { bn: 'Git, GitHub ও লাইভ সার্ভারে ডিপ্লয়', en: 'Git, GitHub and deploying to a live server' },
        ],
        tools: ['HTML5', 'CSS3', 'JavaScript', 'React', 'Node.js', 'MongoDB', 'Git & GitHub', 'VS Code'],
        modules: [
            {
                title: 'HTML & CSS Mastery',
                lessons: ['Semantic HTML', 'Flexbox & Grid', 'Responsive design'],
            },
            { title: 'JavaScript Essentials', lessons: ['DOM & events', 'ES6+', 'Fetch & async'] },
            { title: 'React Front-end', lessons: ['Components & hooks', 'Routing', 'State management'] },
            { title: 'Back-end with Node & Express', lessons: ['REST API', 'Middleware', 'Authentication'] },
            { title: 'Database with MongoDB', lessons: ['Schema design', 'CRUD', 'Mongoose'] },
            {
                title: 'Projects & Deployment',
                lessons: ['Full stack project', 'Deploy to cloud', 'Portfolio & interview prep'],
            },
        ],
        jobs: [
            { bn: 'ফ্রন্টএন্ড ডেভেলপার', en: 'Front-end Developer' },
            { bn: 'ফুল স্ট্যাক ডেভেলপার', en: 'Full Stack Developer' },
            { bn: 'ওয়েব ডেভেলপার', en: 'Web Developer' },
            { bn: 'ওয়ার্ডপ্রেস ডেভেলপার', en: 'WordPress Developer' },
            { bn: 'ফ্রিল্যান্সার', en: 'Freelancer' },
        ],
    },
    {
        id: 'program',
        description: {
            bn: 'প্রোগ্রামিংয়ের ভিত্তি থেকে শুরু করে বাস্তব প্রজেক্ট পর্যন্ত — সমস্যা সমাধানের চিন্তা আর পরিষ্কার কোড লেখার অভ্যাস তৈরি হবে ধাপে ধাপে।',
            en: 'From programming basics to real projects — build problem-solving skills and the habit of writing clean code, step by step.',
        },
        learn: [
            { bn: 'প্রোগ্রামিংয়ের মৌলিক ধারণা ও লজিক', en: 'Programming basics and logic' },
            { bn: 'ফাংশন, ডেটা স্ট্রাকচার ও OOP', en: 'Functions, data structures and OOP' },
            { bn: 'ফাইল, API ও ডাটাবেস নিয়ে কাজ', en: 'Working with files, APIs and databases' },
            { bn: 'Django দিয়ে ওয়েব অ্যাপ্লিকেশন', en: 'Web applications with Django' },
            { bn: 'ডিবাগিং ও কোড অর্গানাইজেশন', en: 'Debugging and organising code' },
            { bn: 'পোর্টফোলিওর জন্য প্রজেক্ট তৈরি', en: 'Projects for your portfolio' },
        ],
        tools: ['Python', 'VS Code', 'Django', 'SQLite', 'Git', 'Jupyter'],
        modules: [
            {
                title: 'Programming Basics',
                lessons: ['Variables & types', 'Conditions & loops', 'Problem solving'],
            },
            { title: 'Functions & Data Structures', lessons: ['Lists & dicts', 'Functions', 'Modules'] },
            { title: 'Object-Oriented Programming', lessons: ['Classes', 'Inheritance', 'Design basics'] },
            { title: 'Files, APIs & Databases', lessons: ['File I/O', 'Requests & JSON', 'SQL basics'] },
            { title: 'Web with Django', lessons: ['Models & views', 'Templates', 'Admin & auth'] },
            { title: 'Final Project', lessons: ['Planning', 'Build & test', 'Deploy & present'] },
        ],
        jobs: [
            { bn: 'জুনিয়র সফটওয়্যার ইঞ্জিনিয়ার', en: 'Junior Software Engineer' },
            { bn: 'পাইথন ডেভেলপার', en: 'Python Developer' },
            { bn: 'ব্যাকএন্ড ডেভেলপার', en: 'Back-end Developer' },
            { bn: 'অটোমেশন ইঞ্জিনিয়ার', en: 'Automation Engineer' },
        ],
    },
    {
        id: 'video',
        description: {
            bn: 'ইউটিউব, ফেসবুক ও রিলসের জন্য প্রফেশনাল ভিডিও এডিটিং, কালার গ্রেডিং আর মোশন গ্রাফিক্স শিখুন। ক্লায়েন্টের রিয়েল ফুটেজ দিয়ে প্র্যাকটিস করবেন।',
            en: 'Learn professional video editing, colour grading and motion graphics for YouTube, Facebook and Reels — practising with real client footage.',
        },
        learn: [
            { bn: 'ভিডিও এডিটিংয়ের পুরো ওয়ার্কফ্লো', en: 'The complete video editing workflow' },
            { bn: 'কাট, ট্রানজিশন ও স্টোরিটেলিং', en: 'Cuts, transitions and storytelling' },
            { bn: 'কালার কারেকশন ও গ্রেডিং', en: 'Colour correction and grading' },
            { bn: 'সাউন্ড ডিজাইন ও অডিও ক্লিনআপ', en: 'Sound design and audio clean-up' },
            { bn: 'মোশন গ্রাফিক্স ও টাইটেল অ্যানিমেশন', en: 'Motion graphics and title animation' },
            { bn: 'রিলস/শর্টসের জন্য ভার্টিক্যাল ভিডিও', en: 'Vertical videos for Reels and Shorts' },
        ],
        tools: ['Premiere Pro', 'After Effects', 'DaVinci Resolve', 'Audition'],
        modules: [
            {
                title: 'Editing Fundamentals',
                lessons: ['Interface & workflow', 'Cutting techniques', 'Storytelling'],
            },
            { title: 'Advanced Editing', lessons: ['Multicam', 'Transitions', 'Speed ramp'] },
            { title: 'Colour & Audio', lessons: ['Colour grading', 'LUTs', 'Audio mixing'] },
            { title: 'Motion Graphics', lessons: ['Keyframes', 'Text animation', 'Templates'] },
            { title: 'Social Media Video', lessons: ['Reels & Shorts', 'Subtitles', 'Thumbnails'] },
            {
                title: 'Client Projects & Freelancing',
                lessons: ['Client brief', 'Delivery formats', 'Pricing your work'],
            },
        ],
        jobs: [
            { bn: 'ভিডিও এডিটর', en: 'Video Editor' },
            { bn: 'মোশন গ্রাফিক্স আর্টিস্ট', en: 'Motion Graphics Artist' },
            { bn: 'ইউটিউব কনটেন্ট এডিটর', en: 'YouTube Content Editor' },
            { bn: 'ফ্রিল্যান্সার', en: 'Freelancer' },
        ],
    },
    {
        id: 'ai',
        description: {
            bn: 'AI টুলস আর অটোমেশন দিয়ে দৈনন্দিন কাজ কয়েকগুণ দ্রুত করার উপায় শিখুন — প্রম্পট ইঞ্জিনিয়ারিং থেকে শুরু করে নিজের AI এজেন্ট তৈরি পর্যন্ত।',
            en: 'Learn to do everyday work many times faster with AI tools and automation — from prompt engineering to building your own AI agents.',
        },
        learn: [
            { bn: 'কার্যকর প্রম্পট লেখার কৌশল', en: 'Write effective prompts' },
            { bn: 'ChatGPT, Gemini ও Claude দিয়ে কাজ', en: 'Work with ChatGPT, Gemini and Claude' },
            { bn: 'No-code অটোমেশন ওয়ার্কফ্লো তৈরি', en: 'Build no-code automation workflows' },
            { bn: 'API দিয়ে AI অ্যাপের সাথে সংযোগ', en: 'Connect AI apps through APIs' },
            { bn: 'নিজের AI এজেন্ট ও চ্যাটবট বানানো', en: 'Build your own AI agents and chatbots' },
            { bn: 'ব্যবসা ও ক্লায়েন্টের জন্য AI সল্যুশন', en: 'AI solutions for businesses and clients' },
        ],
        tools: ['ChatGPT', 'Claude', 'Gemini', 'n8n', 'Make', 'Zapier', 'Python'],
        modules: [
            { title: 'AI Foundations', lessons: ['How LLMs work', 'Use cases', 'Responsible AI'] },
            {
                title: 'Prompt Engineering',
                lessons: ['Prompt patterns', 'Role & context', 'Evaluating output'],
            },
            { title: 'No-code Automation', lessons: ['n8n & Make', 'Triggers & actions', 'Real workflows'] },
            { title: 'APIs & Integrations', lessons: ['API basics', 'Webhooks', 'Google Sheets & CRM'] },
            { title: 'Building AI Agents', lessons: ['Tools & memory', 'Chatbots', 'Testing agents'] },
            { title: 'AI for Business', lessons: ['Client projects', 'Pricing', 'Portfolio'] },
        ],
        jobs: [
            { bn: 'AI অটোমেশন স্পেশালিস্ট', en: 'AI Automation Specialist' },
            { bn: 'প্রম্পট ইঞ্জিনিয়ার', en: 'Prompt Engineer' },
            { bn: 'নো-কোড ডেভেলপার', en: 'No-code Developer' },
            { bn: 'AI কনসালট্যান্ট', en: 'AI Consultant' },
        ],
    },
    {
        id: 'it',
        description: {
            bn: 'অফিস আর অনলাইন কাজের জন্য জরুরি আইটি দক্ষতা — ডেটা এন্ট্রি, এক্সেল, রিসার্চ থেকে ক্লাউড টুলস পর্যন্ত — হাতে-কলমে শিখুন।',
            en: 'Hands-on IT skills every office and online job needs — from data entry, Excel and research to cloud tools.',
        },
        learn: [
            { bn: 'দ্রুত ও নির্ভুল ডেটা এন্ট্রি', en: 'Fast and accurate data entry' },
            { bn: 'এক্সেলের ফর্মুলা, পিভট টেবিল ও চার্ট', en: 'Excel formulas, pivot tables and charts' },
            { bn: 'ওয়েব রিসার্চ ও লিড জেনারেশন', en: 'Web research and lead generation' },
            { bn: 'গুগল ওয়ার্কস্পেস দিয়ে টিমওয়ার্ক', en: 'Teamwork with Google Workspace' },
            { bn: 'ক্লাউড স্টোরেজ ও সার্ভারের ধারণা', en: 'Cloud storage and server basics' },
            { bn: 'মার্কেটপ্লেসে ডেটা-সংক্রান্ত কাজ পাওয়া', en: 'Find data jobs on marketplaces' },
        ],
        tools: ['MS Excel', 'Google Sheets', 'Google Workspace', 'LinkedIn', 'AWS', 'Linux'],
        modules: [
            { title: 'Computer & Typing Skills', lessons: ['Typing speed', 'File management', 'Shortcuts'] },
            { title: 'Microsoft Excel', lessons: ['Formulas', 'Pivot tables', 'Charts'] },
            {
                title: 'Research & Lead Generation',
                lessons: ['Web research', 'LinkedIn leads', 'Data cleaning'],
            },
            { title: 'Google Workspace', lessons: ['Docs & Sheets', 'Drive', 'Collaboration'] },
            { title: 'Cloud Basics', lessons: ['Cloud concepts', 'Servers', 'Security basics'] },
            { title: 'Freelancing with Data', lessons: ['Gig setup', 'Client work', 'Quality checks'] },
        ],
        jobs: [
            { bn: 'ডেটা এন্ট্রি অপারেটর', en: 'Data Entry Operator' },
            { bn: 'অফিস অ্যাসিস্ট্যান্ট', en: 'Office Assistant' },
            { bn: 'লিড জেনারেশন স্পেশালিস্ট', en: 'Lead Generation Specialist' },
            { bn: 'আইটি সাপোর্ট', en: 'IT Support' },
        ],
    },
    {
        id: 'cyber',
        description: {
            bn: 'নেটওয়ার্ক, লিনাক্স আর ওয়েব সিকিউরিটির ভিত্তি থেকে শুরু করে পেনিট্রেশন টেস্টিং — নৈতিকভাবে সিস্টেমের দুর্বলতা খুঁজে বের করা ও সুরক্ষা দেওয়া শিখুন।',
            en: 'From networking, Linux and web security basics to penetration testing — learn to find and fix weaknesses in systems, ethically.',
        },
        learn: [
            { bn: 'নেটওয়ার্কিং ও লিনাক্সের ভিত্তি', en: 'Networking and Linux fundamentals' },
            { bn: 'তথ্য সংগ্রহ ও স্ক্যানিং', en: 'Reconnaissance and scanning' },
            { bn: 'ওয়েব অ্যাপ্লিকেশনের দুর্বলতা (OWASP)', en: 'Web application vulnerabilities (OWASP)' },
            { bn: 'পেনিট্রেশন টেস্টিংয়ের ধাপ', en: 'Penetration testing steps' },
            { bn: 'রিপোর্ট লেখা ও সুরক্ষার পরামর্শ', en: 'Writing reports and security advice' },
            { bn: 'বাগ বাউন্টি প্রোগ্রামে অংশগ্রহণ', en: 'Taking part in bug bounty programmes' },
        ],
        tools: ['Kali Linux', 'Burp Suite', 'Wireshark', 'Metasploit'],
        modules: [
            { title: 'Networking & Linux', lessons: ['TCP/IP', 'Linux commands', 'Lab setup'] },
            { title: 'Reconnaissance', lessons: ['OSINT', 'Scanning', 'Enumeration'] },
            { title: 'Web Security', lessons: ['OWASP Top 10', 'Burp Suite', 'Hands-on labs'] },
            { title: 'System Security', lessons: ['Password attacks', 'Privilege escalation', 'Hardening'] },
            { title: 'Penetration Testing', lessons: ['Methodology', 'Exploitation', 'Reporting'] },
            { title: 'Career & Bug Bounty', lessons: ['Certifications', 'Bug bounty', 'Interview prep'] },
        ],
        jobs: [
            { bn: 'সাইবার সিকিউরিটি অ্যানালিস্ট', en: 'Cyber Security Analyst' },
            { bn: 'পেনিট্রেশন টেস্টার', en: 'Penetration Tester' },
            { bn: 'SOC অ্যানালিস্ট', en: 'SOC Analyst' },
            { bn: 'বাগ বাউন্টি হান্টার', en: 'Bug Bounty Hunter' },
        ],
    },
    {
        id: 'english',
        description: {
            bn: 'দৈনন্দিন আর প্রফেশনাল জীবনে আত্মবিশ্বাসের সাথে ইংরেজিতে কথা বলা, শোনা ও লেখা শিখুন — প্রতিটি ক্লাসেই থাকছে স্পিকিং প্র্যাকটিস।',
            en: 'Speak, listen and write English with confidence in daily and professional life — every class includes speaking practice.',
        },
        learn: [
            { bn: 'ভয় কাটিয়ে সাবলীলভাবে কথা বলা', en: 'Speak fluently without fear' },
            { bn: 'সঠিক উচ্চারণ ও শব্দভাণ্ডার', en: 'Correct pronunciation and vocabulary' },
            { bn: 'প্রয়োজনীয় গ্রামার সহজভাবে', en: 'Essential grammar made simple' },
            { bn: 'প্রফেশনাল ইমেইল ও মেসেজ লেখা', en: 'Write professional emails and messages' },
            { bn: 'ইন্টারভিউ ও মিটিংয়ে কথা বলা', en: 'Speak in interviews and meetings' },
            { bn: 'ক্লায়েন্টের সাথে যোগাযোগ', en: 'Communicate with clients' },
        ],
        tools: ['Zoom', 'Google Meet', 'Grammarly', 'ChatGPT'],
        modules: [
            {
                title: 'Speaking Confidence',
                lessons: ['Introductions', 'Daily conversation', 'Fluency drills'],
            },
            { title: 'Pronunciation & Vocabulary', lessons: ['Sounds', 'Word stress', 'Useful phrases'] },
            { title: 'Practical Grammar', lessons: ['Tenses', 'Questions', 'Common mistakes'] },
            { title: 'Listening Skills', lessons: ['Accents', 'Note taking', 'Podcasts'] },
            { title: 'Professional Writing', lessons: ['Emails', 'Proposals', 'Chat etiquette'] },
            { title: 'Interview & Client Talk', lessons: ['Mock interviews', 'Meetings', 'Presentations'] },
        ],
        jobs: [
            { bn: 'কাস্টমার সাপোর্ট', en: 'Customer Support' },
            { bn: 'কল সেন্টার এক্সিকিউটিভ', en: 'Call Centre Executive' },
            { bn: 'ভার্চুয়াল অ্যাসিস্ট্যান্ট', en: 'Virtual Assistant' },
            { bn: 'ফ্রিল্যান্সার', en: 'Freelancer' },
        ],
    },
    {
        id: 'app',
        description: {
            bn: 'Flutter দিয়ে একটি কোড থেকেই অ্যান্ড্রয়েড ও iOS অ্যাপ বানানো শিখুন — ডিজাইন থেকে শুরু করে প্লে স্টোরে পাবলিশ পর্যন্ত।',
            en: 'Build Android and iOS apps from a single codebase with Flutter — from design all the way to publishing on the Play Store.',
        },
        learn: [
            { bn: 'Dart প্রোগ্রামিং ভাষা', en: 'The Dart programming language' },
            { bn: 'Flutter উইজেট ও সুন্দর UI', en: 'Flutter widgets and beautiful UI' },
            { bn: 'স্টেট ম্যানেজমেন্ট', en: 'State management' },
            { bn: 'API ও Firebase সংযোগ', en: 'Connecting APIs and Firebase' },
            { bn: 'লোকাল ডাটাবেস ও নোটিফিকেশন', en: 'Local databases and notifications' },
            { bn: 'প্লে স্টোরে অ্যাপ পাবলিশ', en: 'Publishing to the Play Store' },
        ],
        tools: ['Flutter', 'Dart', 'Firebase', 'Android Studio', 'Figma', 'Git'],
        modules: [
            { title: 'Dart Basics', lessons: ['Syntax', 'OOP', 'Async'] },
            { title: 'Flutter UI', lessons: ['Widgets', 'Layouts', 'Themes'] },
            { title: 'State Management', lessons: ['setState', 'Provider', 'Riverpod'] },
            { title: 'APIs & Firebase', lessons: ['REST APIs', 'Auth', 'Firestore'] },
            { title: 'Device Features', lessons: ['Storage', 'Notifications', 'Camera'] },
            { title: 'Publish & Portfolio', lessons: ['Build release', 'Play Store', 'Case study'] },
        ],
        jobs: [
            { bn: 'ফ্লাটার ডেভেলপার', en: 'Flutter Developer' },
            { bn: 'মোবাইল অ্যাপ ডেভেলপার', en: 'Mobile App Developer' },
            { bn: 'ফ্রিল্যান্সার', en: 'Freelancer' },
        ],
    },
    {
        id: 'cad',
        description: {
            bn: 'ইঞ্জিনিয়ারিং ও আর্কিটেকচারাল ড্রয়িংয়ের জন্য AutoCAD-এর 2D ড্রাফটিং থেকে 3D মডেলিং পর্যন্ত হাতে-কলমে শিখুন।',
            en: 'Learn AutoCAD hands-on for engineering and architectural drawings — from 2D drafting to 3D modelling.',
        },
        learn: [
            { bn: 'AutoCAD ইন্টারফেস ও ড্র টুলস', en: 'AutoCAD interface and draw tools' },
            { bn: 'প্রফেশনাল 2D ড্রাফটিং', en: 'Professional 2D drafting' },
            { bn: 'লেয়ার, ডাইমেনশন ও অ্যানোটেশন', en: 'Layers, dimensions and annotation' },
            { bn: 'আর্কিটেকচারাল ও মেকানিক্যাল ড্রয়িং', en: 'Architectural and mechanical drawings' },
            { bn: '3D মডেলিং ও রেন্ডারিং', en: '3D modelling and rendering' },
            { bn: 'প্রিন্ট ও প্লট সেটআপ', en: 'Print and plot setup' },
        ],
        tools: ['AutoCAD', 'AutoCAD 3D', 'SketchUp', 'Blender'],
        modules: [
            { title: 'AutoCAD Basics', lessons: ['Interface', 'Draw tools', 'Modify tools'] },
            { title: '2D Drafting', lessons: ['Precision drawing', 'Blocks', 'Hatching'] },
            { title: 'Layers & Annotation', lessons: ['Layers', 'Dimensions', 'Text & tables'] },
            { title: 'Engineering Drawings', lessons: ['Floor plans', 'Sections', 'Mechanical parts'] },
            { title: '3D Modelling', lessons: ['Solids', 'Surfaces', 'Rendering'] },
            { title: 'Plotting & Projects', lessons: ['Layouts', 'Plotting', 'Final project'] },
        ],
        jobs: [
            { bn: 'CAD ড্রাফটসম্যান', en: 'CAD Draftsman' },
            { bn: 'ডিজাইন অ্যাসিস্ট্যান্ট', en: 'Design Assistant' },
            { bn: 'ফ্রিল্যান্স CAD ডিজাইনার', en: 'Freelance CAD Designer' },
        ],
    },
];
