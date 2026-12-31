/* Texts of the blog page, the post page and the column next to them */

export const blogPage = {
    pageTitle: { bn: 'ব্লগ | প্রযুক্তির পাঠশালা ইনস্টিটিউট', en: 'Blog | Projuktir Pathshala Institute' },
    title: { bn: 'ব্লগ', en: 'Blog' },
    allPosts: { bn: 'সব লেখা', en: 'All posts' },
    minutes: { bn: 'মিনিট পড়া', en: 'min read' },
    readMore: { bn: 'পুরোটা পড়ুন', en: 'Read more' },
    featured: { bn: 'ফিচারড', en: 'Featured' },
    found: { bn: 'টি লেখা পাওয়া গেছে', en: ' posts found' },
    empty: { bn: 'এই নামে কোনো লেখা পাওয়া যায়নি।', en: 'No posts match your search.' },
    showAllPosts: { bn: 'সব লেখা দেখুন', en: 'Show all posts' },
};

export const blogSidebar = {
    categories: { bn: 'ক্যাটাগরি', en: 'Categories' },
    popularPosts: { bn: 'জনপ্রিয় লেখা', en: 'Popular posts' },
    tags: { bn: 'জনপ্রিয় ট্যাগ', en: 'Popular tags' },
    popularCourses: { bn: 'জনপ্রিয় কোর্স', en: 'Popular courses' },
    allCourses: { bn: 'সব কোর্স দেখুন', en: 'See all courses' },
    students: { bn: 'শিক্ষার্থী', en: 'students' },
};

export const coursePromo = {
    label: { bn: 'ফ্রি সেমিনার', en: 'Free seminar' },
    title: { bn: 'শেখা শুরু করুন আজই', en: 'Start learning today' },
    text: {
        bn: 'অভিজ্ঞ মেন্টরের সাথে লাইভ ক্লাসে হাতে-কলমে শিখুন।',
        en: 'Learn hands-on in live classes with experienced mentors.',
    },
    button: { text: { bn: 'কোর্স দেখুন', en: 'View courses' }, link: '/courses' },
};

export const counselling = {
    label: { bn: 'ফ্রি কাউন্সেলিং', en: 'Free counselling' },
    title: { bn: 'কোন কোর্স আপনার জন্য সঠিক?', en: 'Which course is right for you?' },
    text: {
        bn: 'আমাদের ক্যারিয়ার কাউন্সেলরের সাথে কথা বলুন — বিনামূল্যে সঠিক পথ বেছে নিন।',
        en: 'Talk to our career counsellor and pick the right path — free of charge.',
    },
    call: { text: { bn: 'কল করুন', en: 'Call us' }, link: 'tel:+8801733662435' },
    whatsapp: { text: { bn: 'হোয়াটসঅ্যাপ', en: 'WhatsApp' }, link: 'https://wa.me/8801733662435' },
    hours: { bn: 'শনি – বৃহস্পতিবার, সকাল ১০টা – রাত ৮টা', en: 'Sat – Thu, 10 am – 8 pm' },
    photos: [
        '/images/mentors/hasanul-islam-khan.webp',
        '/images/mentors/nipa-manda.png',
        '/images/mentors/shovon-sinha.webp',
    ],
    numbers: [
        { number: { bn: '২৫,০০০+', en: '25,000+' }, text: { bn: 'শিক্ষার্থী', en: 'Learners' } },
        { number: { bn: '৪.৯', en: '4.9' }, text: { bn: 'গড় রেটিং', en: 'Avg. rating' } },
        { number: { bn: '২০+', en: '20+' }, text: { bn: 'কোর্স', en: 'Courses' } },
    ],
};

export const followUs = {
    title: { bn: 'আমাদের সাথে থাকুন', en: 'Stay connected' },
    text: {
        bn: 'নতুন লেখা, ফ্রি ক্লাস আর অফারের খবর সবার আগে পেতে ফলো করুন।',
        en: 'Follow us to hear first about new posts, free classes and offers.',
    },
    links: [
        { name: 'Facebook', icon: 'fa-brands fa-facebook-f', link: 'https://www.facebook.com/projuktirpathshalabd/' },
        { name: 'YouTube', icon: 'fa-brands fa-youtube', link: 'https://www.youtube.com/@projuktirpathshalabd' },
        { name: 'LinkedIn', icon: 'fa-brands fa-linkedin-in', link: 'https://www.linkedin.com/company/projuktir-pathshala-institute/' },
        { name: 'WhatsApp', icon: 'fa-brands fa-whatsapp', link: 'https://wa.me/8801733662435' },
    ],
};

export const newsletter = {
    title: { bn: 'নতুন লেখা সবার আগে পেতে সাবস্ক্রাইব করুন', en: 'Subscribe to get new posts first' },
    text: {
        bn: 'প্রতি সপ্তাহে ক্যারিয়ার টিপস, ফ্রি রিসোর্স আর অফারের খবর সরাসরি আপনার ইনবক্সে।',
        en: 'Career tips, free resources and offer news in your inbox every week.',
    },
    placeholder: { bn: 'আপনার ইমেইল লিখুন', en: 'Enter your email' },
    button: { bn: 'সাবস্ক্রাইব', en: 'Subscribe' },
    subscribed: {
        bn: 'সাবস্ক্রাইব হয়েছে! নতুন লেখা আপনার ইনবক্সে পৌঁছে যাবে।',
        en: 'Subscribed! New posts will reach your inbox.',
    },
    wrongEmail: { bn: 'সঠিক ইমেইল লিখুন', en: 'Enter a valid email' },
};

export const postPage = {
    siteName: { bn: 'প্রযুক্তির পাঠশালা', en: 'Projuktir Pathshala' },
    contents: { bn: 'এই লেখায় যা আছে', en: 'In this article' },
    keyPoints: { bn: 'মনে রাখার মতো কথা', en: 'Key points to remember' },
    share: { bn: 'শেয়ার করুন', en: 'Share' },
    copyLink: { bn: 'লিংক কপি করুন', en: 'Copy link' },
    linkCopied: { bn: 'লিংক কপি হয়েছে!', en: 'Link copied!' },
    writtenBy: { bn: 'লেখক', en: 'Written by' },
    previousPost: { bn: 'আগের লেখা', en: 'Previous post' },
    nextPost: { bn: 'পরের লেখা', en: 'Next post' },
    relatedPosts: { bn: 'আরও পড়ুন', en: 'Read more' },
    courseOnTopic: { bn: 'এই বিষয়ে কোর্স', en: 'Course on this topic' },
    courseButton: { bn: 'বিস্তারিত দেখুন', en: 'View details' },
    backToBlog: { bn: 'ব্লগে ফিরে যান', en: 'Back to blog' },
};
