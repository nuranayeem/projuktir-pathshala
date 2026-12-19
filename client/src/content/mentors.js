/* All mentors. They are also the authors of the blog */

/* id      the address of the profile: /mentors/hasan
   color   colour behind the photo: "blue", "red", "dark" or "dark-red"
   skills  the logos are in content/toolLogos.js */
export const mentors = [
    {
        id: 'hasan',
        name: { bn: 'হাসানুল ইসলাম খান', en: 'Hasanul Islam Khan' },
        role: { bn: 'কম্পিউটার বেসিক ইন্সট্রাক্টর', en: 'Computer Basic Instructor' },
        subject: { bn: 'বেসিক কম্পিউটার', en: 'Basic Computer' },
        image: '/images/mentors/hasanul-islam-khan.webp',
        color: 'blue',
        about: {
            bn: 'নতুনদের কম্পিউটার, অফিস অ্যাপ্লিকেশন আর প্রোডাক্টিভিটি শেখান। জটিল বিষয় সহজ ভাষায় বোঝাতে ভালোবাসেন।',
            en: 'Teaches beginners computers, office applications and productivity, and loves explaining hard things in simple words.',
        },
        topics: [
            { bn: 'কম্পিউটারের মৌলিক ব্যবহার ও ফাইল ব্যবস্থাপনা', en: 'Computer basics and file management' },
            { bn: 'MS Word, Excel ও PowerPoint', en: 'MS Word, Excel and PowerPoint' },
            { bn: 'ইন্টারনেট, ইমেইল ও অনলাইন নিরাপত্তা', en: 'Internet, email and staying safe online' },
            { bn: 'বাংলা ও ইংরেজি টাইপিং', en: 'Bangla and English typing' },
        ],
        skills: ['MS Word', 'MS Excel', 'PowerPoint', 'Google Workspace', 'Zoom'],
    },
    {
        id: 'nipa',
        name: { bn: 'নিপা মানদা', en: 'Nipa Manda' },
        role: { bn: 'সিনিয়র গ্রাফিক ডিজাইন ইন্সট্রাক্টর', en: 'Sr. Graphic Design Instructor' },
        subject: { bn: 'ব্র্যান্ডিং ও UI/UX ডিজাইন', en: 'Branding & UI/UX Design' },
        image: '/images/mentors/nipa-manda.png',
        color: 'red',
        about: {
            bn: 'ব্র্যান্ডিং ও UI/UX ডিজাইনে দীর্ঘ অভিজ্ঞতা। দেশি-বিদেশি ক্লায়েন্টের সাথে কাজ করেছেন, শিক্ষার্থীদের পোর্টফোলিও গড়তে সাহায্য করেন।',
            en: 'Long experience in branding and UI/UX. Has worked with local and overseas clients and helps students build portfolios.',
        },
        topics: [
            { bn: 'লোগো ও ব্র্যান্ড আইডেন্টিটি ডিজাইন', en: 'Logo and brand identity design' },
            { bn: 'সোশ্যাল মিডিয়া ও প্রিন্ট ডিজাইন', en: 'Social media and print design' },
            { bn: 'Figma-তে UI/UX ডিজাইন', en: 'UI/UX design in Figma' },
            {
                bn: 'পোর্টফোলিও তৈরি ও ক্লায়েন্টের সাথে কাজ',
                en: 'Building a portfolio and working with clients',
            },
        ],
        skills: ['Photoshop', 'Illustrator', 'Figma', 'Canva', 'Midjourney'],
    },
    {
        id: 'shovon',
        name: { bn: 'সোভন সিনহা', en: 'Shovon Sinha' },
        role: { bn: 'ওয়ার্ডপ্রেস ইন্সট্রাক্টর', en: 'WordPress Instructor' },
        subject: { bn: 'ওয়ার্ডপ্রেস ওয়েবসাইট ডিজাইন', en: 'WordPress Website Design' },
        image: '/images/mentors/shovon-sinha.webp',
        color: 'dark',
        about: {
            bn: 'শতাধিক ওয়ার্ডপ্রেস ওয়েবসাইট তৈরি করেছেন। কোডিং ছাড়াই প্রফেশনাল সাইট বানানো শেখান।',
            en: 'Has built over a hundred WordPress websites and teaches how to make professional sites without coding.',
        },
        topics: [
            { bn: 'ডোমেইন, হোস্টিং ও ওয়ার্ডপ্রেস সেটআপ', en: 'Domain, hosting and WordPress setup' },
            { bn: 'Elementor দিয়ে পেজ ডিজাইন', en: 'Page design with Elementor' },
            { bn: 'WooCommerce দিয়ে অনলাইন শপ', en: 'Online shops with WooCommerce' },
            { bn: 'ওয়েবসাইটের স্পিড ও নিরাপত্তা', en: 'Website speed and security' },
        ],
        skills: ['WordPress', 'Elementor', 'WooCommerce', 'HTML5', 'CSS3'],
    },
    {
        id: 'belal',
        name: { bn: 'বেলাল হোসেন', en: 'Belal Hossain' },
        role: { bn: 'ডিজিটাল মার্কেটিং ইন্সট্রাক্টর', en: 'Digital Marketing Instructor' },
        subject: { bn: 'ডিজিটাল মার্কেটিং', en: 'Digital Marketing' },
        image: '/images/mentors/belal-hossain.webp',
        color: 'dark-red',
        about: {
            bn: 'SEO, সোশ্যাল মিডিয়া আর পেইড অ্যাডে হাতে-কলমে কাজ করেন। ছোট ব্যবসাকে অনলাইনে বড় করার কৌশল শেখান।',
            en: 'Works hands-on with SEO, social media and paid ads, and teaches small businesses how to grow online.',
        },
        topics: [
            { bn: 'ফেসবুক ও ইনস্টাগ্রাম মার্কেটিং', en: 'Facebook and Instagram marketing' },
            { bn: 'SEO ও গুগল র‍্যাংকিং', en: 'SEO and Google ranking' },
            { bn: 'পেইড অ্যাড ক্যাম্পেইন', en: 'Paid ad campaigns' },
            { bn: 'ইমেইল মার্কেটিং ও রিপোর্টিং', en: 'Email marketing and reporting' },
        ],
        skills: ['Meta Ads Manager', 'Google Ads', 'Google Analytics 4', 'Search Console', 'Mailchimp'],
    },
];

export const mentorsPage = {
    pageTitle: {
        bn: 'আমাদের মেন্টর | প্রযুক্তির পাঠশালা ইনস্টিটিউট',
        en: 'Our Mentors | Projuktir Pathshala Institute',
    },
    title: { bn: 'অভিজ্ঞ', en: 'Our Expert' },
    titleHighlight: { bn: 'মেন্টর টিম', en: 'Mentor Team' },
    text: {
        bn: 'ইন্ডাস্ট্রিতে কাজ করা মেন্টরদের কাছ থেকে সরাসরি শিখুন, প্রয়োজনে সহযোগিতা নিন।',
        en: 'Learn directly from mentors working in the industry, and get help whenever you need it.',
    },
    viewProfile: { bn: 'প্রোফাইল দেখুন', en: 'View Profile' },
};

export const joinAsMentor = {
    title: { bn: 'মেন্টর হিসেবে যোগ দিতে চান?', en: 'Want to join as a mentor?' },
    text: {
        bn: 'আপনার দক্ষতা দিয়ে নতুনদের ক্যারিয়ার গড়তে সাহায্য করুন। শিক্ষক হিসেবে অ্যাকাউন্ট খুলে আবেদন করুন।',
        en: 'Help newcomers build their careers with your skills. Open a teacher account to apply.',
    },
    button: {
        text: { bn: 'শিক্ষক হিসেবে আবেদন', en: 'Apply as a Teacher' },
        link: '/sign-in?mode=signup&role=teacher',
    },
};

export const mentorProfile = {
    siteName: { bn: 'প্রযুক্তির পাঠশালা ইনস্টিটিউট', en: 'Projuktir Pathshala Institute' },
    back: { bn: 'সকল মেন্টর', en: 'All Mentors' },
    about: { bn: 'পরিচিতি', en: 'About' },
    topics: { bn: 'যা শেখান', en: 'What they teach' },
    skills: { bn: 'দক্ষতা ও টুলস', en: 'Skills & Tools' },
    counselling: { text: { bn: 'ফ্রি কাউন্সেলিং নিন', en: 'Get Free Counselling' }, link: '/contact' },
    socialLinks: [
        { name: 'Facebook', icon: 'fa-brands fa-facebook-f', link: '#' },
        { name: 'LinkedIn', icon: 'fa-brands fa-linkedin-in', link: '#' },
        { name: 'YouTube', icon: 'fa-brands fa-youtube', link: '#' },
    ],
};
