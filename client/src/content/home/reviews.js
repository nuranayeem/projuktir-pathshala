/* Home page > Student reviews. "courseId" is the id in content/courses.js.
   A review without an image shows the first letter of the name. */

export const reviews = {
    label: { bn: 'শিক্ষার্থীদের রিভিউ', en: 'Student Reviews' },
    title: { bn: 'যারা শিখেছেন, তারাই বলছেন', en: 'Hear It from Those Who Learned' },
    text: {
        bn: 'প্রযুক্তির পাঠশালা থেকে কোর্স শেষ করে আজ যারা চাকরি, ফ্রিল্যান্সিং বা নিজের ব্যবসায় এগিয়ে যাচ্ছেন, শুনুন তাদের নিজের মুখে।',
        en: 'Students who finished a course at Projuktir Pathshala and are now moving ahead in jobs, freelancing or their own business, in their own words.',
    },
    allCoursesText: { bn: 'সব কোর্স', en: 'All' },
    previousText: { bn: 'আগের রিভিউ', en: 'Previous review' },
    nextText: { bn: 'পরের রিভিউ', en: 'Next review' },
    button: {
        text: { bn: 'আরও রিভিউ দেখুন', en: 'See More Reviews' },
        link: 'reviews.html',
    },
    items: [
        {
            courseId: 1,
            name: { bn: 'আরিফ হোসেন', en: 'Arif Hossain' },
            image: 'https://images.unsplash.com/photo-1690037901153-7fd75205941a?w=160&h=160&fit=crop&crop=faces&q=75&auto=format',
            result: { bn: 'এজেন্সিতে চাকরি', en: 'Hired at an agency' },
            text: {
                bn: 'কোর্সের প্রতিটা ক্লাস ছিল একদম হাতে-কলমে। লাইভ ক্লাসে মেন্টর নিজে অ্যাড ক্যাম্পেইন চালিয়ে দেখিয়েছেন। কোর্স শেষে এখন একটা এজেন্সিতে ডিজিটাল মার্কেটার হিসেবে কাজ করছি।',
                en: 'Every class was hands-on. In the live sessions the mentor ran real ad campaigns in front of us. After the course I now work as a digital marketer at an agency.',
            },
        },
        {
            courseId: 2,
            name: { bn: 'সুমাইয়া আক্তার', en: 'Sumaiya Akter' },
            image: 'https://images.unsplash.com/photo-1764740146693-4955d02c98f9?w=160&h=160&fit=crop&crop=faces&q=75&auto=format',
            result: { bn: 'Fiverr-এ নিয়মিত অর্ডার', en: 'Regular Fiverr orders' },
            text: {
                bn: 'ডিজাইনের কিছুই জানতাম না। ধাপে ধাপে শিখে এখন Fiverr-এ নিয়মিত লোগো আর ব্র্যান্ডিংয়ের কাজ পাচ্ছি। রেকর্ডেড ক্লাস থাকায় বাসা থেকেও সহজে রিভিশন দিতে পেরেছি।',
                en: 'I knew nothing about design. I learned step by step and now get regular logo and branding orders on Fiverr. The recorded classes made revision at home easy.',
            },
        },
        {
            courseId: 3,
            name: { bn: 'তানভীর রহমান', en: 'Tanvir Rahman' },
            image: 'https://images.unsplash.com/photo-1694705157545-2890a070e859?w=160&h=160&fit=crop&crop=faces&q=75&auto=format',
            result: { bn: 'জুনিয়র ডেভেলপার', en: 'Junior Developer' },
            text: {
                bn: 'MERN স্ট্যাকের পুরো প্রজেক্ট নিজে বানিয়েছি, তাই ইন্টারভিউতে আত্মবিশ্বাস নিয়ে কথা বলতে পেরেছি। জব প্লেসমেন্ট টিমের সাহায্যে এখন একটা সফটওয়্যার কোম্পানিতে জুনিয়র ডেভেলপার।',
                en: 'I built a full MERN project myself, so I could talk with confidence in interviews. With help from the placement team I am now a junior developer at a software company.',
            },
        },
        {
            courseId: 8,
            name: { bn: 'রাফসান আহমেদ', en: 'Rafsan Ahmed' },
            image: 'https://images.unsplash.com/photo-1559629819-638a8f0a4303?w=160&h=160&fit=crop&crop=faces&q=75&auto=format',
            result: { bn: 'বিদেশি ক্লায়েন্ট', en: 'Foreign clients' },
            text: {
                bn: 'ইউটিউব চ্যানেলের জন্য ভিডিও এডিটিং শিখতে এসেছিলাম। এখন নিজের চ্যানেলের পাশাপাশি বিদেশি ক্লায়েন্টের ভিডিও এডিট করি। কালার গ্রেডিংয়ের ক্লাসগুলো ছিল অসাধারণ।',
                en: 'I came to learn editing for my YouTube channel. Now I edit for foreign clients as well as my own channel. The colour grading classes were amazing.',
            },
        },
        {
            courseId: 13,
            name: { bn: 'নাদিয়া ইসলাম', en: 'Nadia Islam' },
            image: 'https://images.unsplash.com/photo-1706943262459-3ef6ce03305c?w=160&h=160&fit=crop&crop=faces&q=75&auto=format',
            result: { bn: 'রিমোট UI/UX ডিজাইনার', en: 'Remote UI/UX Designer' },
            text: {
                bn: 'Figma-র ক্লাসগুলো খুব গোছানো ছিল। প্রতিটা মডিউল শেষে রিয়েল প্রজেক্ট করতে হতো, সেগুলো দিয়েই পোর্টফোলিও বানিয়েছি। এখন রিমোট UI/UX ডিজাইনার হিসেবে কাজ করছি।',
                en: 'The Figma classes were very well organised. Each module ended with a real project, and those became my portfolio. I now work remotely as a UI/UX designer.',
            },
        },
        {
            courseId: 11,
            name: { bn: 'মেহেদী হাসান', en: 'Mehedi Hasan' },
            image: 'https://images.unsplash.com/photo-1632736849027-25b799ad1527?w=160&h=160&fit=crop&crop=faces&q=75&auto=format',
            result: { bn: 'অফিসের কাজ অটোমেট', en: 'Automated office work' },
            text: {
                bn: 'AI এজেন্ট বানানো যে এত সহজভাবে শেখানো যায়, ভাবিনি। নিজের অফিসের রিপোর্টিংয়ের কাজ অটোমেট করে ফেলেছি, এতে প্রতিদিন কয়েক ঘণ্টা সময় বাঁচে।',
                en: 'I never thought building AI agents could be taught so simply. I automated the reporting work at my office and now save hours every day.',
            },
        },
        {
            courseId: 6,
            name: { bn: 'ফারহানা ইয়াসমিন', en: 'Farhana Yasmin' },
            image: 'https://images.unsplash.com/photo-1764740128390-4196892b3f61?w=160&h=160&fit=crop&crop=faces&q=75&auto=format',
            result: { bn: 'আত্মবিশ্বাসী স্পিকার', en: 'Confident speaker' },
            text: {
                bn: 'ইংরেজিতে কথা বলতে ভয় পেতাম। ছোট ব্যাচে প্রতিদিন প্র্যাকটিস করার সুযোগ পেয়েছি। এখন ক্লায়েন্ট মিটিংয়ে নিশ্চিন্তে ইংরেজিতে কথা বলতে পারি।',
                en: 'I used to be afraid of speaking English. The small batch gave me daily practice. Now I speak English in client meetings without worry.',
            },
        },
        {
            courseId: 9,
            name: { bn: 'সাকিব মাহমুদ', en: 'Sakib Mahmud' },
            image: 'https://images.unsplash.com/photo-1762709412743-3395ed866302?w=160&h=160&fit=crop&crop=faces&q=75&auto=format',
            result: { bn: 'প্রথম ফ্রিল্যান্স প্রজেক্ট', en: 'First freelance project' },
            text: {
                bn: 'পাইথনের বেসিক থেকে Django দিয়ে পুরো ওয়েব অ্যাপ বানানো পর্যন্ত শিখেছি। মেন্টররা ক্লাসের বাইরেও সাপোর্ট দিয়েছেন। প্রথম ফ্রিল্যান্স প্রজেক্টটা কোর্স চলাকালীনই পেয়ে যাই।',
                en: 'I went from Python basics to building a full web app with Django. The mentors supported me outside class too. I landed my first freelance project while the course was still running.',
            },
        },
        {
            courseId: 1,
            name: { bn: 'নাসরিন সুলতানা', en: 'Nasrin Sultana' },
            result: { bn: 'অনলাইন ব্যবসায় দ্বিগুণ অর্ডার', en: 'Doubled online orders' },
            text: {
                bn: 'নিজের অনলাইন পোশাকের ব্যবসার জন্য ফেসবুক মার্কেটিং শিখতে এসেছিলাম। এখন নিজেই বিজ্ঞাপন চালাই, আর আগের চেয়ে অর্ডার প্রায় দ্বিগুণ।',
                en: 'I came to learn Facebook marketing for my online clothing shop. Now I run the ads myself and orders have nearly doubled.',
            },
        },
        {
            courseId: 1,
            name: { bn: 'ইমরান কবির', en: 'Imran Kabir' },
            result: { bn: 'Upwork-এ প্রথম ক্লায়েন্ট', en: 'First Upwork client' },
            text: {
                bn: 'SEO আর ইমেইল মার্কেটিংয়ের ক্লাসগুলো একদম বাস্তব কাজের মতো ছিল। কোর্স শেষ হওয়ার আগেই Upwork-এ প্রথম ক্লায়েন্ট পেয়েছি।',
                en: 'The SEO and email marketing classes felt just like real work. I got my first Upwork client before the course even ended.',
            },
        },
        {
            courseId: 2,
            name: { bn: 'তাসনিম জাহান', en: 'Tasnim Jahan' },
            result: { bn: 'প্রিন্টিং প্রেসে ডিজাইনার', en: 'Designer at a printing press' },
            text: {
                bn: 'Illustrator-এর টুলগুলো আগে খুব কঠিন মনে হতো। প্রতিটা ক্লাসে ছোট ছোট প্রজেক্ট দিয়ে শেখানো হয়েছে, এখন একটা প্রিন্টিং প্রেসে ডিজাইনার হিসেবে কাজ করছি।',
                en: 'Illustrator used to feel very hard. Every class taught through small projects, and now I work as a designer at a printing press.',
            },
        },
        {
            courseId: 2,
            name: { bn: 'রিয়াদ হাসান', en: 'Riad Hasan' },
            result: { bn: 'পার্ট-টাইম ফ্রিল্যান্সার', en: 'Part-time freelancer' },
            text: {
                bn: 'ক্লাসের সময় অফিস থাকায় রেকর্ডেড ক্লাসই ভরসা ছিল। রাতে দেখে অনুশীলন করতাম, সাপোর্ট সেশনে প্রশ্ন করতাম। এখন পার্ট-টাইম ফ্রিল্যান্সিং করছি।',
                en: 'Work clashed with class times, so the recordings were my lifeline. I practised at night and asked questions in support sessions. Now I freelance part-time.',
            },
        },
        {
            courseId: 3,
            name: { bn: 'জুবায়ের আলম', en: 'Zubayer Alam' },
            result: { bn: 'স্টার্টআপে ইন্টার্নশিপ', en: 'Startup internship' },
            text: {
                bn: 'React আর Node.js দুটোই প্রজেক্ট বানিয়ে শিখেছি। কোড রিভিউতে মেন্টরের ফিডব্যাক খুব কাজে লেগেছে, এখন একটা স্টার্টআপে ইন্টার্নশিপ করছি।',
                en: 'I learned React and Node.js by building projects. The mentor’s code reviews helped a lot, and I am now interning at a startup.',
            },
        },
        {
            courseId: 3,
            name: { bn: 'মারিয়া রহমান', en: 'Maria Rahman' },
            result: { bn: 'নিজের প্রথম ওয়েব অ্যাপ', en: 'My first web app' },
            text: {
                bn: 'প্রোগ্রামিংয়ে একদম নতুন ছিলাম। HTML থেকে শুরু করে ধীরে ধীরে পুরো MERN অ্যাপ বানাতে পেরেছি। কোর্স শেষেও সাপোর্ট গ্রুপে সাহায্য পাই।',
                en: 'I was completely new to programming. Starting from HTML, I gradually built a full MERN app. I still get help in the support group after the course.',
            },
        },
        {
            courseId: 13,
            name: { bn: 'সাদিয়া আফরিন', en: 'Sadia Afrin' },
            result: { bn: 'সফটওয়্যার ফার্মে চাকরি', en: 'Hired at a software firm' },
            text: {
                bn: 'ইউজার রিসার্চ থেকে প্রোটোটাইপ পর্যন্ত পুরো প্রক্রিয়া হাতে-কলমে শিখেছি। কেস স্টাডিগুলো দেখিয়েই একটা সফটওয়্যার ফার্মে চাকরি পেয়েছি।',
                en: 'I learned the whole process hands-on, from user research to prototype. My case studies landed me a job at a software firm.',
            },
        },
        {
            courseId: 13,
            name: { bn: 'আবির চৌধুরী', en: 'Abir Chowdhury' },
            result: { bn: 'আত্মবিশ্বাসী UI ডিজাইনার', en: 'Confident UI designer' },
            text: {
                bn: 'ক্যাম্পাসের ল্যাবে বসে মেন্টরের সাথে সরাসরি কাজ করার অভিজ্ঞতা দারুণ ছিল। Figma-তে এখন যেকোনো অ্যাপের ডিজাইন আত্মবিশ্বাসের সাথে করি।',
                en: 'Working right beside the mentor in the campus lab was a great experience. I now design any app in Figma with confidence.',
            },
        },
        {
            courseId: 11,
            name: { bn: 'শাহরিয়ার ইসলাম', en: 'Shahriar Islam' },
            result: { bn: 'ব্যবসায় অটোমেশন', en: 'Business automation' },
            text: {
                bn: 'ChatGPT আর অটোমেশন টুল দিয়ে কাস্টমারের প্রশ্নের উত্তর দেওয়া অটোমেট করেছি। আমাদের ছোট ব্যবসায় এখন অনেক সময় বাঁচে।',
                en: 'I automated replies to customer questions with ChatGPT and automation tools. Our small business now saves a lot of time.',
            },
        },
        {
            courseId: 11,
            name: { bn: 'নুসরাত জেরিন', en: 'Nusrat Jerin' },
            result: { bn: 'অটোমেশন ফ্রিল্যান্সার', en: 'Automation freelancer' },
            text: {
                bn: 'কোডিং না জেনেও AI এজেন্ট বানানো যায়, এটা এই কোর্সেই শিখেছি। এখন ফ্রিল্যান্সিংয়ে অটোমেশনের কাজ নিচ্ছি।',
                en: 'This course showed me you can build AI agents without knowing how to code. I now take automation jobs as a freelancer.',
            },
        },
    ],
};
