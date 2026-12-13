// Projuktir Pathshala Institute — Main Script

/* =========================================================
   ENGLISH TRANSLATIONS
   Key = exact Bangla text on the page, value = English text.
   To add a new line of text to the site, add it here too.
   ========================================================= */
const EN = {
    // Ticker
    'ভর্তি ও কোর্সের বিস্তারিত জানতে যোগাযোগ করুন': 'Contact Us for Admission & Course Details',
    '১২.১২ — আসছে একটি বিশেষ ইভেন্ট!': '12.12 — A Special Event Is Coming!',
    '১১টি প্রফেশনাল কোর্স': '11 Professional Courses',
    'অফলাইন · অনলাইন · রেকর্ডেড': 'Offline · Online · Recorded',

    // Brand + header
    'প্রযুক্তির': 'Projuktir',
    'পাঠশালা': 'Pathshala',
    'ইনস্টিটিউট': 'INSTITUTE',
    'সকল কোর্স': 'All Courses',
    'আইটি লাইভ কোর্স': 'IT Live Courses',
    'ভিডিও কোর্স': 'Video Courses',
    'ফ্রি কোর্স': 'Free Courses',
    'ইন্ডাস্ট্রিয়াল অ্যাটাচমেন্ট': 'Industrial Attachment',
    'অফার': 'Offers',
    'আপকামিং': 'Upcoming',
    'আপকামিং ব্যাচ': 'Upcoming Batches',
    'আপকামিং সেমিনার': 'Upcoming Seminars',
    'ব্লগ': 'Blog',
    'যোগাযোগ': 'Contact',
    '০১৭৩৩-৬৬২৪৩৫': '01733-662435',
    '০১৮০০-০০০০০০': '01800-000000',
    'সাইন ইন': 'Sign In',

    // Hero
    'ফ্রিল্যান্সিং এন্ড আইটি ট্রেইনিং ইনস্টিটিউট': 'Freelancing & IT Training Institute',
    'ক্যারিয়ার যাত্রা শুরু করুন': 'Start Your Career Journey',
    'এখনই': 'Today',
    'সাথে আছে': 'Backed by',
    '৪০টির বেশি ফ্রিল্যান্সিং ও প্রফেশনাল কোর্স — লাইভ ক্লাস, হাতে-কলমে প্রজেক্ট আর ক্যারিয়ার গাইডলাইনসহ।': '40+ freelancing and professional courses — with live classes, hands-on projects and career guidance.',
    'খুঁজুন': 'Search',
    'শিক্ষার্থী': 'Students',
    'ইন্সট্রাক্টর': 'Instructors',
    'কোর্স': 'Courses',
    '২৪/৭': '24/7',
    'লাইফটাইম সাপোর্ট': 'Lifetime Support',
    'জনপ্রিয়:': 'Popular:',
    // New courses
    'NEWLY LAUNCHED | নতুন কোর্স': 'NEWLY LAUNCHED | New Courses',
    'AI ও আধুনিক প্রযুক্তির নতুন সম্ভাবনার সঙ্গে পরিচিত হতে প্রযুক্তির পাঠশালায় সবশেষে যোগ হওয়া কোর্সগুলো দেখে নিন।': 'Explore the latest courses added at Projuktir Pathshala to get to know the new possibilities of AI and modern technology.',
    'সকল কোর্স দেখুন': 'View All Courses',
    // Payment methods
    'সহজ পেমেন্ট মাধ্যম': 'Easy Payment Methods',
    'কোর্স ফি পরিশোধ করুন আপনার সুবিধামতো যেকোনো মাধ্যমে — দ্রুত, নিরাপদ ও ঝামেলামুক্ত।': 'Pay your course fee any way you like — fast, secure and hassle-free.',
    'কার্ড পেমেন্ট': 'Card Payment',
    'মোবাইল ব্যাংকিং ও ওয়ালেট': 'Mobile Banking & Wallets',
    'ব্যাংক': 'Banks',
    // Sister concerns
    'আমাদের পরিবার': 'Our Family',
    'আমাদের সিস্টার কনসার্ন': 'Our Sister Concerns',
    // Footer
    'প্রযুক্তি ও হাতে-কলমে প্রশিক্ষণের মাধ্যমে শিক্ষার্থীদের দক্ষতা গড়ে তুলতে সাহায্য করি।': 'Helping students build skills through technology and practical training.',
    'অভিজ্ঞ মেন্টরদের লাইভ ক্লাস, রিয়েল প্রজেক্ট আর ক্যারিয়ার সাপোর্টের মাধ্যমে আমরা শিক্ষার্থীদের চাকরি, ফ্রিল্যান্সিং ও নিজের ব্যবসার পথে আত্মবিশ্বাসের সাথে এগিয়ে যেতে প্রস্তুত করি।': 'With live classes from experienced mentors, real projects and career support, we prepare students to move confidently towards jobs, freelancing or a business of their own.',
    'গুরুত্বপূর্ণ লিংক': 'Important Links',
    'প্রাইভেসি পলিসি': 'Privacy Policy',
    'জনপ্রিয় কোর্স': 'Popular Courses',
    'কম্পিউটার ও অফিস অ্যাপ্লিকেশন': 'Computer & Office Application',
    'অ্যাডভান্সড এক্সেল': 'Advanced Excel',
    'গ্রাফিক্স ডিজাইন': 'Graphics Design',
    'ফুল স্ট্যাক MERN': 'Full Stack MERN',
    'UI/UX মাস্টারি': 'UI/UX Mastery',
    'যোগাযোগ করুন': 'Contact Us',
    '০১৭৬৮-৫২৭৫০৬': '01768-527506',
    '০১৮৪১-৫১৬৩৫৩': '01841-516353',
    'ফ্ল্যাট ৬/এ, লেভেল ৭, বাড়ি ১০, রোড ০২, সেক্টর ০৬, উত্তরা, ঢাকা ১২৩০': 'Flat 6/A, Level 7, House 10, Road 02, Sector 06, Uttara, Dhaka 1230',
    '© ২০২৬ প্রযুক্তির পাঠশালা ইনস্টিটিউট —': '© 2026 Projuktir Pathshala Institute —',
    'প্র্যাকটিক্যাল প্রজেক্ট, অভিজ্ঞ মেন্টর আর সুবিধামতো শেখার মোডসহ ১১টি প্রফেশনাল কোর্স।': '11 professional courses with practical projects, experienced mentors, and flexible learning modes.',
    'ওয়ার্ডপ্রেস': 'WordPress',
    'কম্পিউটার বেসিক': 'Computer Basic',
    '১১টি কোর্স': '11 Courses',
    'প্রফেশনাল কোর্স': 'Professional Courses',
    '৩টি মোড': '3 Modes',
    'প্র্যাকটিক্যাল': 'Practical',
    'প্রজেক্ট ও অ্যাসাইনমেন্ট': 'Projects & Assignments',
    'মেন্টর সাপোর্ট': 'Mentor Support',
    'লার্নিং সাপোর্ট': 'Learning Support',
    'ফ্রি রি-অ্যাটেনডেন্স': 'Free Re-Attendance',
    'কোর্স রি-অ্যাটেনডেন্স': 'Course Re-Attendance',
    'পেইড ইন্টার্নশিপ': 'Paid Internship',
    'যোগ্যতা ও শর্ত প্রযোজ্য': 'Eligibility & conditions apply',

    // Offer
    'প্রযুক্তির পাঠশালা প্রেজেন্টস · ডিসেম্বর ২০২৬': 'PROJUKTIR PATHSHALA PRESENTS · DECEMBER 2026',
    'উইন্টার': 'Winter',
    'মেগা অফার!': 'Mega Offer!',
    'পুরো ডিসেম্বরজুড়ে বিশেষ সুযোগ! পছন্দের কোর্সে ভর্তি হয়ে পান ফ্ল্যাট ছাড় আর ৩টি ফ্রি গিফট কোর্স।': 'A special chance all December! Enrol in your favourite course and get a flat discount plus 3 free gift courses.',
    'সবার জন্য · সীমিত সময়': 'For everyone · Limited time',
    'BUY 1 GET 3 + ফ্ল্যাট ৩০% ছাড়': 'BUY 1 GET 3 + Flat 30% Off',
    'যেকোনো একটি অনলাইন কোর্সে ভর্তি হলেই ৩টি ফ্রি গিফট কোর্স': 'Get 3 free gift courses with any one online course',
    'অনলাইন কোর্সে রেগুলার ফি-এর ওপর ফ্ল্যাট ৩০% ছাড়': 'Flat 30% off the regular fee for online courses',
    'অফলাইন কোর্সে রেগুলার ফি-এর ওপর ফ্ল্যাট ১০% ছাড়': 'Flat 10% off the regular fee for offline courses',
    'অফারটি চলবে পুরো ডিসেম্বরজুড়ে': 'Offer runs throughout December',
    '৩টি ফ্রি গিফট কোর্স': '3 Free Gift Courses',
    'ভর্তির সঙ্গে থাকছে উপহার': 'Gifts with Every Enrolment',
    'মূল কোর্সের পাশাপাশি বাড়তি দক্ষতা অর্জনের সুযোগ': 'Build extra skills alongside your main course',
    '— ইংরেজিতে সাবলীলভাবে কথা বলার দক্ষতা': '— speak English fluently and confidently',
    '— অফিসের কাজ দ্রুত করার টুলস': '— tools to get office work done faster',
    '— সিভি ও ইন্টারভিউ প্রস্তুতি': '— CV and interview preparation',
    'ফ্ল্যাট ৩০% ছাড় পেতে চেকআউটে কুপন কোড ব্যবহার করুন': 'Use this coupon code at checkout for a flat 30% off',
    'অফারের বিস্তারিত দেখুন': 'See Offer Details',

    // Why us
    'কেন প্রযুক্তির পাঠশালা': 'Why Projuktir Pathshala',
    'এক্সক্লুসিভ কোর্স ফিচার': 'Exclusive Course Features',
    'শেখার শুরু থেকে কাজ পাওয়া পর্যন্ত প্রতিটি ধাপে আমরা পাশে থাকি — ক্লাস, অনুশীলন, মেন্টর সাপোর্ট আর জব প্রস্তুতি একসাথে।': 'We stay with you at every step, from your first class to your first job — classes, practice, mentor support and job preparation together.',
    'AI-ইন্টিগ্রেটেড কারিকুলাম': 'AI-Integrated Curriculum',
    'প্রতিটি কোর্সে AI টুলস দিয়ে কাজ দ্রুত ও স্মার্টভাবে করার কৌশল শেখানো হয়।': 'Every course teaches you to work faster and smarter with AI tools.',
    'অনলাইন ও অফলাইন ক্লাস': 'Online & Offline Classes',
    'নিজের সুবিধামতো মাধ্যম বেছে নিন — দুই জায়গাতেই একই কারিকুলাম।': 'Choose what suits you — the same curriculum in both.',
    'বাস্তব প্রজেক্ট ও পোর্টফোলিও': 'Real Projects & Portfolio',
    'প্র্যাকটিক্যাল প্রজেক্টে শেখা প্রয়োগ করে নিজের কাজের নমুনা তৈরি করুন।': 'Apply what you learn in practical projects and build your own portfolio.',
    'ক্লাস রেকর্ডিং': 'Class Recordings',
    'কোনো ক্লাস মিস হলে রেকর্ডিং দেখে সহজেই শেখা চালিয়ে যান।': 'Missed a class? Catch up easily with the recording.',
    'মেন্টর সাপোর্ট': 'Mentor Support',
    'যেকোনো প্রশ্ন ও সমস্যায় অভিজ্ঞ মেন্টরদের সরাসরি সহযোগিতা।': 'Direct help from experienced mentors with any question or problem.',
    'সার্টিফিকেট ও ইন্টার্নশিপ': 'Certificate & Internship',
    'কোর্স শেষে ভেরিফাইড সার্টিফিকেট এবং যোগ্যদের জন্য ইন্টার্নশিপ।': 'A verified certificate on completion and internships for eligible learners.',
    'জব প্লেসমেন্ট সাপোর্ট': 'Job Placement Support',
    'সিভি রাইটিং, প্রোপোজাল ও ইন্টারভিউ প্রস্তুতির আলাদা ক্লাস।': 'Dedicated classes on CV writing, proposals and interview preparation.',
    'ফ্রি সেমিনার ও লাইভ ক্লাস': 'Free Seminars & Live Classes',
    'ভর্তির আগেই কোর্স সম্পর্কে জানুন, ট্রেন্ডিং বিষয়ে নিয়মিত শিখুন।': 'Learn about a course before enrolling and keep up with trending topics.',

    // Categories
    'আমাদের প্রধান ক্যাটাগরি': 'Our Major Categories',
    'কোর্সের ভিডিও প্রিভিউ': 'Course Video Previews',
    'কোর্স সম্পর্কে আরও ভালোভাবে জানতে নিচের ভিডিওগুলো দেখুন। যেকোনো ভিডিওতে ক্লিক করলেই চালু হবে।': 'To learn more about our courses, watch the videos below. Click any video to play it.',
    'ফ্রি সেমিনারে জয়েন করুন': 'Join a Free Seminar',
    'কোর্সে ভর্তির আগে মেন্টরের সাথে সরাসরি কথা বলুন, প্রশ্ন করুন, আর বুঝে নিন কোন স্কিল আপনার জন্য সঠিক। সব সেমিনার সম্পূর্ণ ফ্রি।': 'Talk to a mentor before you enrol, ask your questions and find out which skill is right for you. Every seminar is completely free.',
    'আপকামিং সেমিনার': 'Upcoming Seminars',
    'রেকর্ডেড সেমিনার': 'Recorded Seminars',
    'শিক্ষার্থীদের রিভিউ': 'Student Reviews',
    'যারা শিখেছেন, তারাই বলছেন': 'Hear It from Those Who Learned',
    'প্রযুক্তির পাঠশালা থেকে কোর্স শেষ করে আজ যারা চাকরি, ফ্রিল্যান্সিং বা নিজের ব্যবসায় এগিয়ে যাচ্ছেন, শুনুন তাদের নিজের মুখে।': 'Students who finished a course at Projuktir Pathshala and are now moving ahead in jobs, freelancing or their own business, in their own words.',
    'দক্ষতা ও ক্যারিয়ার লক্ষ্য অনুযায়ী সাজানো সব কোর্স এক জায়গায়। আগ্রহের ক্যাটাগরি থেকে খুঁজে নিন আপনার কোর্স।': 'All courses in one place, organised by skill and career goal. Find your course in the category you like.',
    '১৩ কোর্স': '13 Courses',
    '১০ কোর্স': '10 Courses',
    '৮ কোর্স': '8 Courses',
    '৭ কোর্স': '7 Courses',
    '৫ কোর্স': '5 Courses',
    '৩ কোর্স': '3 Courses',
    '২ কোর্স': '2 Courses',
    '১ কোর্স': '1 Course',
    'ওয়েব ডেভেলপমেন্ট': 'Web Development',
    'কোর্স দেখুন': 'Explore courses',
    'গ্রাফিক ডিজাইন ও মাল্টিমিডিয়া': 'Graphic Design & Multimedia',
    'ডিজিটাল মার্কেটিং': 'Digital Marketing',
    'প্রোগ্রামিং ও সফটওয়্যার': 'Programming & Software',
    'ভিডিও এডিটিং ও অ্যানিমেশন': 'Video Editing & Animation',
    'এআই ও অটোমেশন': 'AI & Automation',
    'আইটি সাপোর্ট ও ডেটা ম্যানেজমেন্ট': 'IT Support & Data Management',
    'সাইবার সিকিউরিটি ও নেটওয়ার্কিং': 'Cyber Security & Networking',
    'ইংরেজি ও যোগাযোগ দক্ষতা': 'English & Communication Skills',
    'অ্যাপ ডেভেলপমেন্ট': 'App Development',
    'ইঞ্জিনিয়ারিং ও সিএডি ডিজাইন': 'Engineering & CAD Design',

    // New courses
    'NEWLY LAUNCHED | ৯টি নতুন কোর্স': 'NEWLY LAUNCHED | 9 NEW COURSES',
    'প্রযুক্তির সঙ্গে তাল মিলিয়ে আপডেট রাখুন নিজের দক্ষতা!': 'Keep Your Skills Up to Date with Technology!',
    'AI ও আধুনিক প্রযুক্তির নতুন সম্ভাবনার সঙ্গে পরিচিত হতে প্রযুক্তির পাঠশালা নিয়ে এসেছে ৯টি নতুন কোর্স।': 'Projuktir Pathshala brings 9 new courses to help you explore the new possibilities of AI and modern technology.',
    '৩০টি ক্লাস · ৪ মাস': '30 Classes · 4 Months',
    '৪২টি ক্লাস · ৪ মাস': '42 Classes · 4 Months',
    'এনরোল করুন': 'Enroll Now',

    // Who can join
    'কারা ভর্তি হতে পারবেন': 'Who Can Join',
    'আগে অভিজ্ঞতা না থাকলেও শুরু করা যায়': 'You Can Start Without Any Prior Experience',
    'কম্পিউটার ও ইন্টারনেটের প্রাথমিক ধারণা থাকলেই যথেষ্ট। বাকিটা ধাপে ধাপে ক্লাসেই শেখানো হয়।': 'Basic computer and internet knowledge is enough. Everything else is taught step by step in class.',
    'শিক্ষার্থী ও নতুন গ্র্যাজুয়েট': 'Students & New Graduates',
    'চাকরিপ্রার্থী': 'Job Seekers',
    'চাকরিজীবী': 'Working Professionals',
    'ফ্রিল্যান্সিংয়ে আগ্রহী': 'Aspiring Freelancers',
    'উদ্যোক্তা ও ব্যবসায়ী': 'Entrepreneurs & Business Owners',
    'কনটেন্ট ক্রিয়েটর': 'Content Creators',
    'শুরু করতে যা প্রয়োজন': 'What You Need to Start',
    'কম্পিউটার ও ইন্টারনেট ব্যবহারের প্রাথমিক ধারণা': 'Basic knowledge of using a computer and the internet',
    'সাধারণ ইংরেজি পড়া ও বোঝার সক্ষমতা': 'Ability to read and understand simple English',
    'নিয়মিত ক্লাস ও অনুশীলনের আগ্রহ': 'Willingness to attend classes and practise regularly',
    'নিজের কম্পিউটার না থাকলে ক্যাম্পাস ল্যাব ব্যবহারের সুবিধা': 'No computer? Use our campus lab',
    'ফ্রি কাউন্সেলিং: ০১৭৩৩-৬৬২৪৩৫': 'Free Counselling: 01733-662435',

    // Seminar
    'ফ্রি সেমিনার': 'Free Seminar',
    'ভর্তির আগেই জানুন, বুঝুন, তারপর সিদ্ধান্ত নিন': 'Learn, Understand, Then Decide — Before You Enrol',
    'কারিকুলাম, ক্লাসের পদ্ধতি ও ক্যারিয়ার সম্ভাবনা নিয়ে মেন্টরের সঙ্গে সরাসরি প্রশ্নোত্তর।': 'A live Q&A with mentors on the curriculum, teaching method and career prospects.',
    'তারিখ': 'Date',
    'সময়': 'Time',
    'ভেন্যু': 'Venue',
    'রেজিস্ট্রেশন': 'Registration',
    'গ্রাফিক ডিজাইন': 'Graphic Design',
    'শনিবার, ১২ই ডিসেম্বর': 'Saturday, 12 December',
    'বিকাল ৪:০০ টা': '4:00 PM',
    'অফলাইন': 'Offline',
    'রেজিস্ট্রেশন করুন': 'Register Now',
    'সোমবার, ১৪ই ডিসেম্বর': 'Monday, 14 December',
    'রাত ৮:০০ টা': '8:00 PM',
    'অনলাইন': 'Online',
    'বৃহস্পতিবার, ১৭ই ডিসেম্বর': 'Thursday, 17 December',
    'রাত ৭:৩০ টা': '7:30 PM',
    'ভিডিও এডিটিং': 'Video Editing',
    'শনিবার, ১৯শে ডিসেম্বর': 'Saturday, 19 December',
    'বিকাল ৩:০০ টা': '3:00 PM',
    'সোমবার, ২১শে ডিসেম্বর': 'Monday, 21 December',
    'রাত ৮:৩০ টা': '8:30 PM',
    'স্পোকেন ইংলিশ': 'Spoken English',
    'বৃহস্পতিবার, ২৪শে ডিসেম্বর': 'Thursday, 24 December',
    'সন্ধ্যা ৬:০০ টা': '6:00 PM',
    'সকল সেমিনার দেখুন': 'View All Seminars',
    'আজকের লাইভ সেমিনারে জয়েন করুন': "Join Today's Live Seminar",

    // Mentors
    'মেন্টর': 'Mentors',
    'আপনার শেখার যাত্রায় পাশে থাকবেন অভিজ্ঞ মেন্টররা': 'Experienced Mentors by Your Side',
    'ইন্ডাস্ট্রিতে কাজ করা মেন্টরদের কাছ থেকে সরাসরি শিখুন, প্রয়োজনে সহযোগিতা নিন।': 'Learn directly from mentors working in the industry, and get help whenever you need it.',
    'র': 'R', 'ন': 'N', 'ত': 'T', 'স': 'S', 'ম': 'M',
    'রাকিব হাসান': 'Rakib Hasan',
    'MERN Stack ও WordPress বিশেষজ্ঞ': 'MERN Stack & WordPress expert',
    'প্রোফাইল দেখুন': 'View Profile',
    'নুসরাত জাহান': 'Nusrat Jahan',
    'ব্র্যান্ডিং ও UI/UX ডিজাইন': 'Branding & UI/UX design',
    'হাসানুল ইসলাম খান': 'Hasanul Islam Khan',
    'বেসিক কম্পিউটার': 'Basic Computer',
    'নিপা মানদা': 'Nipa Manda',
    'সোভন সিনহা': 'Shovon Sinha',
    'ওয়ার্ডপ্রেস ওয়েবসাইট ডিজাইন': 'WordPress website design',
    'বেলাল হোসেন': 'Belal Hossain',
    'তানভীর আহমেদ': 'Tanvir Ahmed',
    'SEO ও গুগল অ্যাডস': 'SEO & Google Ads',
    'সাবরিনা ইসলাম': 'Sabrina Islam',
    'Premiere Pro ও মোশন গ্রাফিক্স': 'Premiere Pro & motion graphics',
    'মাহমুদুল করিম': 'Mahmudul Karim',
    'Python ও AI এজেন্ট': 'Python & AI agents',
    'সকল ইন্সট্রাক্টর দেখুন': 'View All Instructors',

    // Success stories
    'আগের গল্প': 'Previous story',
    'পরের গল্প': 'Next story',
    'সাকসেস স্টোরি': 'Success Stories',
    'ছোট শুরু থেকে বড় স্বপ্নের গল্প': 'From Small Beginnings to Big Dreams',
    'সবার গল্প আলাদা, কিন্তু সবার মাঝে একটা জিনিস এক — দৃঢ়তা আর নিজের ওপর বিশ্বাস।': 'Every story is different, but they all share one thing — determination and self-belief.',
    'ওয়েব ডেভেলপমেন্ট শিখে পড়াশোনার পাশাপাশি চাকরি': 'Landed a job while still studying, thanks to web development',
    '৩ মাসেই প্রথম ডলার ইনকাম': 'First dollar income in just 3 months',
    'গ্রাফিক ডিজাইনে মাসে লাখ টাকার আয়': 'Earning a lakh taka a month from graphic design',
    'মাত্র ৮ ক্লাসেই প্রথম বিদেশি ক্লায়েন্ট': 'First international client after only 8 classes',
    'গৃহিণী থেকে সফল ফ্রিল্যান্সার': 'From homemaker to successful freelancer',
    'ডিজিটাল মার্কেটিং দিয়ে নিজের এজেন্সি': 'Started her own agency with digital marketing',
    'আরও গল্প দেখুন': 'See More Stories',

    // Career
    'ক্যারিয়ারের সুযোগ': 'Career Opportunities',
    'দক্ষতা কাজে লাগানোর পথ, সাথে ফ্রি কোর্স': 'Put Your Skills to Work, Plus Free Courses',
    'ফ্রিল্যান্সিং, চাকরি বা নিজের ব্যবসা — যে পথই বেছে নিন, ভর্তির সঙ্গে পাচ্ছেন সেই পথে এগোতে সহায়ক ফ্রি কোর্সও।': 'Freelancing, a job or your own business: whichever path you choose, your enrolment also brings free courses to help you along it.',
    '০১': '01', '০২': '02', '০৩': '03',
    'ঘরে বসে ফ্রিল্যান্সিং': 'Freelance from Home',
    'Fiverr, Upwork ও Freelancer.com-এ প্রোফাইল, গিগ ও প্রোপোজাল তৈরি করে আন্তর্জাতিক ক্লায়েন্টের কাজ শুরু করুন।': 'Build your profile, gigs and proposals on Fiverr, Upwork and Freelancer.com and start working with international clients.',
    'চাকরির প্রস্তুতি': 'Get Job-Ready',
    'আইটি কোম্পানিতে চাহিদা বাড়ছে। সিভি রাইটিং, ইন্টারভিউ প্রস্তুতি ও জব প্লেসমেন্ট টিমের সহযোগিতা পাবেন।': 'Demand at IT companies is growing. Get help with CV writing, interview preparation and from our job placement team.',
    'নিজের ব্যবসা': 'Start Your Own Business',
    'নিজের এজেন্সি বা আইটি প্রতিষ্ঠান শুরু করুন, কিংবা চলমান ব্যবসার অনলাইন প্রচার নিজেই চালান।': 'Launch your own agency or IT company, or run online marketing for your existing business yourself.',

    // Bonus courses
    'অতিরিক্ত শেখার সুবিধা': 'Extra Learning Benefits',
    'ইংরেজিতে কথা বলা ও প্রফেশনাল কমিউনিকেশনে আত্মবিশ্বাস তৈরি করুন।': 'Build confidence in spoken English and professional communication.',
    'সুবিধা জানুন': 'Learn More',
    'Docs, Sheets, Drive আর AI টুলস দিয়ে দৈনন্দিন কাজ দ্রুত সারতে শিখুন।': 'Learn to finish everyday work faster with Docs, Sheets, Drive and AI tools.',
    'সিভি, প্রোপোজাল ও ইন্টারভিউ প্রস্তুতির ক্লাসে ক্যারিয়ারের ভিত গড়ুন।': 'Build a strong career foundation with classes on CVs, proposals and interviews.',

    // About
    'প্রযুক্তির পাঠশালা সম্পর্কে': 'About Projuktir Pathshala',
    'নতুন দক্ষতায় নিজেকে গড়ুন': 'Build Yourself with New Skills',
    'বর্তমান চাকরির বাজারে দক্ষতা ছাড়া টিকে থাকা কঠিন। শুরুটা হোক আজই।': "It's hard to compete in today's job market without skills. Start today.",
    '৪০+ কোর্সে ভর্তির সুযোগ': 'Choose from 40+ Courses',
    'পড়াশোনা শেষ, কিন্তু ক্যারিয়ারে এগোতে পারছেন না? শুরু করুন পছন্দের কোর্স দিয়ে।': 'Finished your studies but stuck in your career? Start with a course you love.',
    'চলে আসুন আমাদের ক্যাম্পাসে': 'Visit Our Campus',
    'আধুনিক ক্লাসরুম আর ইন্টারেক্টিভ প্যানেল — শেখার গতি হবে আরও দ্রুত।': 'Modern classrooms and interactive panels — learn even faster.',
    'চলমান অফার দেখুন': 'See Current Offers',

    // Live class
    'ফ্রি লাইভ ক্লাস': 'Free Live Class',
    'প্রিয় মেন্টরদের লাইভ ক্লাস': 'Live Classes with Our Mentors',
    'SEO, AI টুলস, ওয়েব ডিজাইন ও আধুনিক মার্কেটিংয়ের নতুন বিষয় নিয়ে নিয়মিত ফ্রি ক্লাস।': 'Regular free classes on SEO, AI tools, web design and modern marketing.',
    'ডেইলি ফ্রি ক্লাস': 'Daily Free Classes',
    'ফ্রি বেসিক কোর্স': 'Free Basic Courses',
    'ফ্রি কনসালটেন্সি': 'Free Consultancy',
    'লাইভ ক্লাসে রেজিস্ট্রেশন': 'Register for Live Class',

    // FAQ
    'সাধারণ জিজ্ঞাসা': 'FAQ',
    'ভর্তির আগে যা জানতে চান': 'What You Want to Know Before Enrolling',
    'কোর্স, ক্লাস, ফি ও সাপোর্ট সম্পর্কে সবচেয়ে বেশি জিজ্ঞাসিত প্রশ্নগুলোর উত্তর।': 'Answers to the most common questions about courses, classes, fees and support.',
    'কোর্সগুলো অনলাইন না অফলাইন?': 'Are the courses online or offline?',
    'তিনভাবেই কোর্স করা যায় — অফলাইনে আমাদের ক্যাম্পাসে, অনলাইনে লাইভ ক্লাসে, আর রেকর্ডেড ভিডিওতে। সব মোডেই কারিকুলাম ও সাপোর্ট একই।': 'All three ways — offline at our campus, online in live classes, and as recorded videos. The curriculum and support are the same in every mode.',
    'আগে কোনো অভিজ্ঞতা না থাকলে চলবে?': 'Can I join without any prior experience?',
    'হ্যাঁ। কম্পিউটার ও ইন্টারনেটের প্রাথমিক ধারণা থাকলেই যথেষ্ট। একদম শুরু থেকে ধাপে ধাপে শেখানো হয়।': 'Yes. Basic computer and internet knowledge is enough. We teach everything step by step from the very beginning.',
    'ক্লাস মিস হলে কী হবে?': 'What if I miss a class?',
    'প্রতিটি ক্লাসের রেকর্ডিং দেওয়া হয়। এছাড়া সাপোর্ট সেশনে মেন্টরের কাছ থেকে মিস হওয়া বিষয় বুঝে নিতে পারবেন।': 'Every class is recorded. You can also go over anything you missed with a mentor in a support session.',
    'সার্টিফিকেট পাওয়া যাবে?': 'Will I get a certificate?',
    'কোর্সের শর্ত পূরণ করলে অনলাইনে যাচাইযোগ্য সার্টিফিকেট দেওয়া হয়।': 'Yes. When you meet the course requirements you receive a certificate that can be verified online.',
    'কোর্স শেষে চাকরি বা কাজ পেতে সহযোগিতা পাব?': 'Will I get help finding a job or work after the course?',
    'হ্যাঁ। সিভি রাইটিং, মার্কেটপ্লেস প্রোফাইল ও ইন্টারভিউ প্রস্তুতিতে আমাদের জব প্লেসমেন্ট টিম সহযোগিতা করে।': 'Yes. Our job placement team helps with CV writing, marketplace profiles and interview preparation.',
    'কিস্তিতে ফি দেওয়ার সুযোগ আছে?': 'Can I pay the fee in instalments?',
    'বেশিরভাগ কোর্সে কিস্তিতে ফি পরিশোধের সুযোগ আছে। বিস্তারিত জানতে আমাদের হটলাইনে কল করুন।': 'Most courses can be paid in instalments. Call our hotline for details.',
    'কীভাবে ভর্তি হব বা পরামর্শ নেব?': 'How do I enrol or get advice?',
    'ওয়েবসাইট থেকে সরাসরি ভর্তি হতে পারেন, অথবা হটলাইনে কল করে বা ক্যাম্পাসে এসে ফ্রি কাউন্সেলিং নিতে পারেন।': 'Enrol directly on the website, or get free counselling by calling our hotline or visiting the campus.',
    'রেকর্ডেড কোর্স কীভাবে কাজ করে?': 'How do recorded courses work?',
    'রেকর্ডেড মোডে ভিডিও ক্লাস দেখে নিজের সুবিধামতো সময়ে শিখতে পারবেন। কোনো প্রশ্ন থাকলে মেন্টর সাপোর্ট পাবেন।': 'In recorded mode you learn from video classes at your own pace, with mentor support whenever you have a question.',
    'ফ্রি রি-অ্যাটেনডেন্স কী?': 'What is free re-attendance?',
    'কোনো বিষয় ভালোভাবে বুঝতে না পারলে বাড়তি ফি ছাড়াই একই কোর্সের ক্লাসে আবার অংশ নিতে পারবেন। বিস্তারিত নিয়ম জানতে হটলাইনে যোগাযোগ করুন।': 'If a topic did not click, you can attend the same course classes again at no extra fee. Call our hotline for the full rules.',
    'পেইড ইন্টার্নশিপের সুযোগ কারা পাবে?': 'Who can get a paid internship?',
    'যোগ্যতা ও শর্ত পূরণ সাপেক্ষে ভালো পারফরম্যান্স করা শিক্ষার্থীরা পেইড ইন্টার্নশিপের সুযোগ পান।': 'Students who perform well can get a paid internship, subject to eligibility and conditions.',
    'ক্লাসে কি হাতে-কলমে প্রজেক্ট করানো হয়?': 'Do classes include hands-on projects?',
    'হ্যাঁ। প্রতিটি কোর্সে প্র্যাকটিক্যাল প্রজেক্ট ও অ্যাসাইনমেন্ট আছে, যা দিয়ে আপনার নিজের পোর্টফোলিও তৈরি হবে।': 'Yes. Every course has practical projects and assignments that build your own portfolio.',
    'কোর্স চলাকালীন প্রশ্ন থাকলে কোথায় জানাব?': 'Where can I ask questions during the course?',
    'ক্লাসে সরাসরি প্রশ্ন করতে পারবেন। ক্লাসের বাইরেও সাপোর্ট সেশনে মেন্টর ও টেকনিক্যাল সাপোর্ট টিম আপনাকে সাহায্য করবে।': 'Ask directly in class. Outside class, mentors and the technical support team help you in support sessions.',

    // CTA
    'শুরু হোক আজ থেকেই': 'Start Today',
    'আপনার দক্ষতা তৈরির যাত্রা শুরু করুন': 'Begin Your Skill-Building Journey',
    'পছন্দের কোর্সটি বেছে নিন, ফ্রি সেমিনারে অংশ নিন, কিংবা কাউন্সেলরের সঙ্গে কথা বলে সিদ্ধান্ত নিন।': 'Pick your course, join a free seminar, or talk to a counsellor before you decide.',
    'সকল কোর্স দেখুন': 'View All Courses',

    // Blog
    'সর্বশেষ লেখা': 'Latest Posts',
    '০৩ ডিসেম্বর ২০২৬': '03 December 2026',
    'AI প্রযুক্তির ভবিষ্যৎ: নতুন ট্রেন্ড ও সম্ভাবনা': 'The Future of AI: New Trends and Opportunities',
    'কীভাবে AI আমাদের কাজ, শেখা আর যোগাযোগের ধরন বদলে দিচ্ছে, আর সামনে কী অপেক্ষা করছে।': 'How AI is changing the way we work, learn and communicate — and what lies ahead.',
    '২৮ নভেম্বর ২০২৬': '28 November 2026',
    'বাংলাদেশে রিমোট জব ও ফ্রিল্যান্সিং: শুরু করবেন যেভাবে': 'Remote Jobs and Freelancing in Bangladesh: How to Start',
    'ঘরে বসে দেশি-বিদেশি প্রতিষ্ঠানে কাজ পাওয়ার ধাপগুলো সহজ ভাষায়।': 'Simple steps to working from home for local and international companies.',
    '২০ নভেম্বর ২০২৬': '20 November 2026',
    'SEO-তে ব্যাকলিংক অডিট কেন জরুরি?': 'Why Does a Backlink Audit Matter for SEO?',
    'ক্ষতিকর ব্যাকলিংক চেনার উপায় এবং ওয়েবসাইটের র‍্যাংকিং ঠিক রাখার কৌশল।': 'How to spot harmful backlinks and protect your website ranking.',

    // Footer
    'ফ্রিল্যান্সিং ও আইটি বিষয়ে অনলাইন ও অফলাইন প্রশিক্ষণের একটি নির্ভরযোগ্য দক্ষতা উন্নয়ন প্রতিষ্ঠান।': 'A trusted skill development institute offering online and offline training in freelancing and IT.',
    'ঠিকানা': 'Address',
    'আপনার প্রতিষ্ঠানের ঠিকানা, ঢাকা': 'Your institute address, Dhaka',
    'অফিস সময়: সকাল ৯:৩০ – রাত ৯:৩০, প্রতিদিন': 'Office Hours: 9:30 AM – 9:30 PM, Every day',
    'কুইক লিংক': 'Quick Links',
    'কোর্সসমূহ': 'Courses',
    'আমাদের সম্পর্কে': 'About Us',
    'আমাদের মেন্টর': 'Our Mentors',
    'সার্টিফিকেট যাচাই': 'Verify Certificate',
    '© ২০২৬ প্রযুক্তির পাঠশালা ইনস্টিটিউট। সর্বস্বত্ব সংরক্ষিত।': '© 2026 Projuktir Pathshala Institute. All rights reserved.',

    // Floating / misc
    'সাহায্য লাগবে?': 'Need help?',
    'প্রশ্ন করুন': 'Ask us',
    'কুপন কোড কপি হয়েছে!': 'Coupon code copied!',

    // ---- All Courses page ----
    'হোম': 'Home',
    'আপনার স্বপ্নের ক্যারিয়ার শুরু হোক': 'Start Your Dream Career with',
    'সঠিক কোর্সে': 'the Right Course',
    'লাইভ, অফলাইন, ভিডিও আর ফ্রি — সব ধরনের কোর্স এক জায়গায়। ফিল্টার করে মুহূর্তেই খুঁজে নিন আপনার জন্য পারফেক্ট কোর্সটি।': 'Live, offline, video and free — every kind of course in one place. Filter and find your perfect course in seconds.',
    'কোর্সের নাম লিখুন... যেমন: SEO, Python': 'Type a course name... e.g. SEO, Python',
    'লাইভ ক্লাস': 'Live Classes',
    'ভেরিফাইড সার্টিফিকেট': 'Verified Certificate',
    'কিস্তিতে পেমেন্ট': 'Pay in Instalments',
    '4.9 · ১৩,৬৬৯+': '4.9 · 13,669+',
    '4.8 · ৯,৫৫৩+': '4.8 · 9,553+',
    '4.9 · ৭,৪৭৩+': '4.9 · 7,473+',
    '২৫,০০০+': '25,000+',
    '৪০+': '40+',
    'ফিল্টার': 'Filters',
    'রিসেট': 'Reset',
    'কোর্সের ধরন': 'Course Type',
    'মূল্য': 'Price',
    'সব': 'All',
    'পেইড': 'Paid',
    'ফ্রি': 'Free',
    'রেটিং': 'Rating',
    'সব রেটিং': 'All ratings',
    '4.8 বা তার বেশি': '4.8 & above',
    '4.5 বা তার বেশি': '4.5 & above',
    'ক্যাটাগরি': 'Category',
    'কোর্স বাছাইয়ে সাহায্য লাগবে?': 'Need help choosing a course?',
    'ফিল্টার বন্ধ করুন': 'Close filters',
    'ভিউ': 'View',
    'গ্রিড ভিউ': 'Grid view',
    'লিস্ট ভিউ': 'List view',
    'কোনো কোর্স পাওয়া যায়নি': 'No courses found',
    'অন্য কিছু লিখে খুঁজুন অথবা ফিল্টার রিসেট করুন।': 'Try a different search or reset the filters.',
    'সব কোর্স দেখুন': 'Show all courses',
    'আরও কোর্স দেখুন': 'Load more courses',
    'কোন কোর্স বেছে নেবেন বুঝতে পারছেন না?': "Not sure which course to choose?",
    'আমাদের অভিজ্ঞ কাউন্সেলরের সঙ্গে ফ্রি কথা বলুন — আপনার আগ্রহ আর লক্ষ্য অনুযায়ী সঠিক কোর্স বেছে দিতে সাহায্য করবেন।': 'Talk to our experienced counsellors for free — they will help you pick the right course for your interests and goals.',
    'ফ্রি কাউন্সেলিং': 'Free Counselling',
    'ফ্রি সেমিনারে যোগ দিন': 'Join a Free Seminar',

    // Attributes
    'প্রযুক্তির পাঠশালা ইনস্টিটিউট লোগো': 'Projuktir Pathshala Institute logo',
    'প্রযুক্তির পাঠশালা লোগো': 'Projuktir Pathshala logo',
    'কার্ট': 'Cart',
    'মেনু': 'Menu',
    'উপরে যান': 'Back to top',
    'কোর্স খুঁজুন... যেমন: ওয়েব ডেভেলপমেন্ট': 'Search courses... e.g. Web Development',
    'মোবাইলে সকল কোর্সের পেজ': 'All courses page on mobile',
    'মোবাইলে প্রযুক্তির পাঠশালার ওয়েবসাইট': 'Projuktir Pathshala website on mobile',
    'আপনার কোর্স, এখন': 'Your Courses,',
    'আপনার হাতের মুঠোয়': 'Right in Your Hands',
    'লেসনের অগ্রগতি, ক্লাস রেকর্ডিং আর কোর্সের সব তথ্য — এক জায়গায়, আপনার মোবাইলেই।': 'Lesson progress, class recordings and all your course information — in one place, right on your phone.',
    'সুবিধামতো সময়ে শিখুন': 'Learn at Your Convenience',
    'কোর্সের অগ্রগতি': 'Course Progress',
    'রেকর্ডেড ক্লাস': 'Recorded Classes',
    'লার্নিং রিসোর্স': 'Learning Resources',
    'প্রযুক্তির পাঠশালা': 'Projuktir Pathshala',
    'ইন্ডাস্ট্রি পার্টনার ও প্রফেশনাল কানেকশন': 'Industry Partners & Professional Connections',
    'বিভিন্ন প্রতিষ্ঠানের সাথে আমাদের সংযোগ শিক্ষার্থীদের ইন্টার্নশিপ, ওয়ার্কশপ আর ক্যারিয়ারের নতুন সুযোগ তৈরি করে।': 'Our connections with organisations open up internships, workshops and new career opportunities for our students.',
    'ডেমো লোগো': 'Demo logo',
    'পার্টনার ০১': 'Partner 01',
    'পার্টনার ০২': 'Partner 02',
    'পার্টনার ০৩': 'Partner 03',
    'পার্টনার ০৪': 'Partner 04',
    'পার্টনার ০৫': 'Partner 05',
    'পার্টনার ০৬': 'Partner 06',
    'পার্টনার ০৭': 'Partner 07',
    'পার্টনার ০৮': 'Partner 08',
    'সারা বছর জুড়ে': 'Year-round',
    'সিজনাল অফার': 'Seasonal Offers',
    'ব্ল্যাক ফ্রাইডে, বিজয় দিবস, ক্রিসমাস, ঈদ, পহেলা বৈশাখ — প্রতিটি উৎসবে থাকছে বিশেষ ছাড়, ফ্রি গিফট কোর্স আর এক্সক্লুসিভ কুপন কোড।': 'Black Friday, Victory Day, Christmas, Eid, Pohela Boishakh — every festival brings special discounts, free gift courses and exclusive coupon codes.',
    'সব সিজনাল অফার': 'All Seasonal Offers',
    'চলমান অফারে এখনই ভর্তি হোন, আসন্ন অফারের রিমাইন্ডার নিন — কোনো সুযোগই যেন মিস না হয়।': 'Enroll in a live offer now, or set a reminder for the next one — never miss a chance.',
    'সারা বছরের অফার ক্যালেন্ডার': 'Year-round Offer Calendar',
    'কোন মাসে কোন অফার আসছে, আগেই জেনে রাখুন আর পরিকল্পনা করে ভর্তি হোন।': 'See which offer comes in which month and plan your enrollment ahead.',
    'অফারে জনপ্রিয় কোর্সগুলো': 'Popular Courses in the Offer',
    'চলমান অফারের কুপন কোড এই সব কোর্সেই কাজ করবে।': 'The live offer coupon code works on all of these courses.',
    'যেভাবে অফার নেবেন': 'How to Claim an Offer',
    'মাত্র চারটি ধাপে অফারের ছাড়ে ভর্তি সম্পন্ন করুন।': 'Enroll at the offer price in just four steps.',
    'কোর্স বেছে নিন': 'Choose a course',
    'সকল কোর্স পেজ থেকে আপনার পছন্দের কোর্সটি খুঁজে নিন।': 'Find the course you like on the All Courses page.',
    'কুপন কোড কপি করুন': 'Copy the coupon code',
    'চলমান অফারের কার্ড থেকে এক ক্লিকে কুপন কোড কপি করুন।': 'Copy the code from a live offer card in one click.',
    'চেকআউটে কুপন দিন': 'Apply it at checkout',
    'চেকআউটে কুপন বসালেই ছাড়সহ নতুন দাম দেখতে পাবেন।': 'Enter the coupon at checkout to see the discounted price.',
    'পেমেন্ট করে শুরু করুন': 'Pay and start learning',
    'বিকাশ, নগদ, কার্ড বা কিস্তিতে পেমেন্ট করে ক্লাস শুরু করুন।': 'Pay by bKash, Nagad, card or in instalments and start your classes.',
    'অফার সংক্রান্ত প্রশ্ন ও শর্তাবলি': 'Offer Questions & Terms',
    'অফার নেওয়ার আগে জেনে নিন গুরুত্বপূর্ণ কিছু তথ্য।': 'A few important things to know before you claim an offer.',
    'একসাথে একাধিক কুপন ব্যবহার করা যাবে?': 'Can I use more than one coupon?',
    'না, প্রতিটি ভর্তিতে একটি কুপন কোড ব্যবহার করা যাবে। যে অফারে বেশি ছাড়, সেটি বেছে নিন।': 'No, one coupon code per enrollment. Pick the offer with the bigger discount.',
    'অফলাইন কোর্সেও কি অফার প্রযোজ্য?': 'Do offers apply to offline courses?',
    'হ্যাঁ। প্রতিটি অফারের কার্ডে লেখা থাকে কোন ধরনের কোর্সে কত ছাড়। বেশিরভাগ অফার অনলাইন ও অফলাইন দুই ক্ষেত্রেই চলে।': 'Yes. Each offer card shows the discount for each course type. Most offers cover both online and offline courses.',
    'অফারের দামে কিস্তিতে পেমেন্ট করা যাবে?': 'Can I pay the offer price in instalments?',
    'হ্যাঁ, ছাড়ের পর যে দাম দাঁড়ায় সেটি কিস্তিতেও পরিশোধ করা যায়। বিস্তারিত জানতে হটলাইনে কল করুন।': 'Yes, the discounted price can also be paid in instalments. Call our hotline for details.',
    'অফার শেষ হয়ে গেলে কী করব?': 'What if the offer has ended?',
    'নিচের ফর্মে আপনার ইমেইল দিন অথবা ক্যালেন্ডার দেখে রাখুন — পরের অফার শুরু হলেই আপনাকে জানানো হবে।': 'Leave your email in the form below or check the calendar — we will tell you when the next offer starts.',
    'কুপন কোড কাজ না করলে কী করব?': 'What if the coupon code does not work?',
    'কোডটি অফারের সময়ের মধ্যে ব্যবহার করছেন কি না দেখে নিন। তবুও সমস্যা হলে ০১৭৩৩-৬৬২৪৩৫ নম্বরে কল করুন।': 'Check that you are using it during the offer period. If it still fails, call 01733-662435.',
    'ফ্রি গিফট কোর্স কবে পাব?': 'When do I get the free gift courses?',
    'পেমেন্ট সম্পন্ন হওয়ার ২৪ ঘণ্টার মধ্যে গিফট কোর্সগুলো আপনার স্টুডেন্ট ড্যাশবোর্ডে যোগ হয়ে যাবে।': 'Gift courses are added to your student dashboard within 24 hours of payment.',
    'কোনো অফার আর মিস করবেন না': 'Never Miss an Offer Again',
    'নতুন অফার শুরু হলেই সবার আগে খবর পেতে আপনার ইমেইল দিন।': 'Leave your email to be the first to hear when a new offer starts.',
    'আপনার ইমেইল ঠিকানা লিখুন': 'Enter your email address',
    'রিমাইন্ডার নিন': 'Get a reminder',
};

const TYPED_WORDS = {
    bn: ['দেশ সেরা মেন্টর', 'হাতে-কলমে প্রজেক্ট', 'লাইফটাইম সাপোর্ট', 'ক্যারিয়ার গাইডলাইন'],
    en: ['Top Mentors', 'Hands-on Projects', 'Lifetime Support', 'Career Guidance'],
};
const TITLES = {
    home: {
        bn: 'প্রযুক্তির পাঠশালা ইনস্টিটিউট | ফ্রিল্যান্সিং ও আইটি ট্রেইনিং',
        en: 'Projuktir Pathshala Institute | Freelancing & IT Training',
    },
    courses: {
        bn: 'সকল কোর্স | প্রযুক্তির পাঠশালা ইনস্টিটিউট',
        en: 'All Courses | Projuktir Pathshala Institute',
    },
    offers: {
        bn: 'সিজনাল অফার | প্রযুক্তির পাঠশালা ইনস্টিটিউট',
        en: 'Seasonal Offers | Projuktir Pathshala Institute',
    },
};

/* =========================================================
   COURSE DATA (used by the All Courses page)
   Images: Unsplash (free to use under the Unsplash License)
   ========================================================= */
// Curriculum: how many lessons (from the start) are free to watch, and the sample clip they play
// (CC0 clip from MDN — replace with the real class videos).
const FREE_LESSONS = 2;
const LESSON_VIDEO = 'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4';
const IMG = id => `https://images.unsplash.com/${id}?w=800&q=72&auto=format&fit=crop`;

const CATEGORIES = [
    { id: 'web',       icon: 'fa-code',              bn: 'ওয়েব ডেভেলপমেন্ট',            en: 'Web Development' },
    { id: 'design',    icon: 'fa-pen-nib',           bn: 'গ্রাফিক ডিজাইন',              en: 'Graphic Design' },
    { id: 'marketing', icon: 'fa-bullhorn',          bn: 'ডিজিটাল মার্কেটিং',            en: 'Digital Marketing' },
    { id: 'program',   icon: 'fa-terminal',          bn: 'প্রোগ্রামিং',                  en: 'Programming' },
    { id: 'video',     icon: 'fa-film',              bn: 'ভিডিও এডিটিং',                en: 'Video Editing' },
    { id: 'ai',        icon: 'fa-microchip',         bn: 'এআই ও অটোমেশন',              en: 'AI & Automation' },
    { id: 'it',        icon: 'fa-database',          bn: 'আইটি সাপোর্ট ও ডেটা',          en: 'IT Support & Data' },
    { id: 'cyber',     icon: 'fa-shield-halved',     bn: 'সাইবার সিকিউরিটি',            en: 'Cyber Security' },
    { id: 'english',   icon: 'fa-comments',          bn: 'ইংরেজি ও যোগাযোগ',            en: 'English & Communication' },
    { id: 'app',       icon: 'fa-mobile-screen',     bn: 'অ্যাপ ডেভেলপমেন্ট',           en: 'App Development' },
    { id: 'cad',       icon: 'fa-compass-drafting',  bn: 'ইঞ্জিনিয়ারিং ও সিএডি',         en: 'Engineering & CAD' },
];

const TYPES = [
    { id: 'live',    icon: 'fa-tower-broadcast', color: '#e3242b', bn: 'অনলাইন লাইভ',  en: 'Online Live' },
    { id: 'offline', icon: 'fa-school',          color: '#0f5fb4', bn: 'অফলাইন',       en: 'Offline' },
    { id: 'video',   icon: 'fa-circle-play',     color: '#0b1424', bn: 'ভিডিও কোর্স',   en: 'Video Course' },
    { id: 'free',    icon: 'fa-gift',            color: '#16a34a', bn: 'ফ্রি কোর্স',     en: 'Free Course' },
];

// flag: 'best' = bestseller, 'new' = new course
const COURSES = [
    { id: 1,  cat: 'marketing', type: 'live',    flag: 'best', img: 'photo-1460925895917-afdab827c52f', title: 'AI Integrated Complete Digital Marketing (SMM, SEO & Email)', mentor: { bn: 'তানভীর আহমেদ', en: 'Tanvir Ahmed' }, rating: 4.9, reviews: 233, students: 13669, classes: 48, months: 6, price: 4990, old: 5500, added: 20 },
    { id: 2,  cat: 'design',    type: 'live',    flag: 'best', img: 'photo-1626785774573-4b799315345d', title: 'AI Integrated Graphic Design Masterclass', mentor: { bn: 'নুসরাত জাহান', en: 'Nusrat Jahan' }, rating: 4.8, reviews: 115, students: 9553, classes: 45, months: 6, price: 4990, old: 5500, added: 19 },
    { id: 3,  cat: 'web',       type: 'live',    flag: 'best', img: 'photo-1467232004584-a241de8bcf5d', title: 'Full Stack Web Development with MERN Stack', mentor: { bn: 'রাকিব হাসান', en: 'Rakib Hasan' }, rating: 4.9, reviews: 98, students: 7473, classes: 60, months: 7, price: 5990, old: 7000, added: 18 },
    { id: 4,  cat: 'marketing', type: 'live',    img: 'photo-1560472354-b33ff0c44a43', title: 'Advanced SEO & Google Ranking Strategy', mentor: { bn: 'তানভীর আহমেদ', en: 'Tanvir Ahmed' }, rating: 4.8, reviews: 57, students: 5287, classes: 36, months: 4, price: 3990, old: 4500, added: 15 },
    { id: 5,  cat: 'cyber',     type: 'live',    img: 'photo-1519575706483-221027bfbb31', title: 'Ethical Hacking & Cyber Security Certification', mentor: { bn: 'মাহমুদুল করিম', en: 'Mahmudul Karim' }, rating: 4.7, reviews: 53, students: 5153, classes: 40, months: 5, price: 4990, old: 5500, added: 14 },
    { id: 6,  cat: 'english',   type: 'live',    img: 'photo-1509062522246-3755977927d7', title: 'Spoken English: Speaking, Listening & Writing', mentor: { bn: 'সাবরিনা ইসলাম', en: 'Sabrina Islam' }, rating: 4.8, reviews: 21, students: 2947, classes: 30, months: 3, price: 2490, old: 2500, added: 10 },
    { id: 7,  cat: 'marketing', type: 'free',    img: 'photo-1519389950473-47ba0277781c', title: 'Fundamentals of Digital Marketing', mentor: { bn: 'তানভীর আহমেদ', en: 'Tanvir Ahmed' }, rating: 4.7, reviews: 17, students: 2496, classes: 12, months: 1, price: 0, old: 0, added: 9 },
    { id: 8,  cat: 'video',     type: 'live',    flag: 'best', img: 'photo-1574717024653-61fd2cf4d44d', title: 'Professional Video Editing for All Platforms', mentor: { bn: 'সাবরিনা ইসলাম', en: 'Sabrina Islam' }, rating: 4.9, reviews: 160, students: 1808, classes: 36, months: 4, price: 3990, old: 4500, added: 13 },
    { id: 9,  cat: 'program',   type: 'live',    img: 'photo-1542831371-29b0f74f9713', title: 'Python Programming with Django Web Project', mentor: { bn: 'মাহমুদুল করিম', en: 'Mahmudul Karim' }, rating: 4.8, reviews: 34, students: 1660, classes: 42, months: 5, price: 4990, old: 5500, added: 12 },
    { id: 10, cat: 'it',        type: 'offline', img: 'photo-1529078155058-5d716f45d604', title: 'Complete Data Entry, Excel & Research', mentor: { bn: 'রাকিব হাসান', en: 'Rakib Hasan' }, rating: 4.6, reviews: 42, students: 1617, classes: 30, months: 3, price: 2990, old: 3500, added: 8 },
    { id: 11, cat: 'ai',        type: 'live',    flag: 'new', img: 'photo-1697577418970-95d99b5a55cf', title: 'AI Automation & Build AI Agents', mentor: { bn: 'মাহমুদুল করিম', en: 'Mahmudul Karim' }, rating: 4.9, reviews: 12, students: 640, classes: 30, months: 4, price: 5490, old: 6500, added: 30 },
    { id: 12, cat: 'app',       type: 'live',    img: 'photo-1512941937669-90a1b58e7e9c', title: 'Flutter Mobile App Development', mentor: { bn: 'রাকিব হাসান', en: 'Rakib Hasan' }, rating: 4.7, reviews: 26, students: 1120, classes: 40, months: 5, price: 5490, old: 6000, added: 11 },
    { id: 13, cat: 'design',    type: 'offline', img: 'photo-1587440871875-191322ee64b0', title: 'UI/UX Design with Figma', mentor: { bn: 'নুসরাত জাহান', en: 'Nusrat Jahan' }, rating: 4.8, reviews: 38, students: 1385, classes: 32, months: 4, price: 4490, old: 5000, added: 16 },
    { id: 14, cat: 'it',        type: 'video',   img: 'photo-1558494949-ef010cbdcc31', title: 'Cloud Computing & DevOps Essentials', mentor: { bn: 'মাহমুদুল করিম', en: 'Mahmudul Karim' }, rating: 4.6, reviews: 19, students: 870, classes: 28, months: 3, price: 1990, old: 2990, added: 17 },
    { id: 15, cat: 'ai',        type: 'offline', flag: 'new', img: 'photo-1553406830-ef2513450d76', title: 'Arduino-Based Robotics & Automation', mentor: { bn: 'মাহমুদুল করিম', en: 'Mahmudul Karim' }, rating: 4.8, reviews: 9, students: 410, classes: 30, months: 4, price: 5990, old: 6500, added: 29 },
    { id: 16, cat: 'program',   type: 'live',    flag: 'new', img: 'photo-1536148935331-408321065b18', title: 'Programming for Kids (Scratch & Python)', mentor: { bn: 'রাকিব হাসান', en: 'Rakib Hasan' }, rating: 4.9, reviews: 14, students: 520, classes: 30, months: 4, price: 3490, old: 4000, added: 28 },
    { id: 17, cat: 'cad',       type: 'offline', img: 'photo-1581092160562-40aa08e78837', title: 'AutoCAD 2D & 3D for Engineers', mentor: { bn: 'তানভীর আহমেদ', en: 'Tanvir Ahmed' }, rating: 4.7, reviews: 22, students: 760, classes: 32, months: 3, price: 4490, old: 5000, added: 7 },
    { id: 18, cat: 'marketing', type: 'video',   img: 'photo-1724862936518-ae7fcfc052c1', title: 'Social Media Marketing & Meta Ads', mentor: { bn: 'তানভীর আহমেদ', en: 'Tanvir Ahmed' }, rating: 4.7, reviews: 44, students: 2210, classes: 24, months: 2, price: 1490, old: 2490, added: 6 },
    { id: 19, cat: 'web',       type: 'video',   img: 'photo-1499951360447-b19be8fe80f5', title: 'WordPress Website Design without Coding', mentor: { bn: 'রাকিব হাসান', en: 'Rakib Hasan' }, rating: 4.8, reviews: 66, students: 3120, classes: 26, months: 2, price: 1490, old: 2490, added: 5 },
    { id: 20, cat: 'ai',        type: 'free',    img: 'photo-1674027444485-cec3da58eef4', title: 'ChatGPT & AI Tools for Productivity', mentor: { bn: 'মাহমুদুল করিম', en: 'Mahmudul Karim' }, rating: 4.8, reviews: 31, students: 4380, classes: 10, months: 1, price: 0, old: 0, added: 27 },
];

const UI = {
    bn: {
        all: 'সব কোর্স', found: n => `<b>${n}</b>টি কোর্স পাওয়া গেছে`,
        classes: 'ক্লাস', months: 'মাস', students: 'শিক্ষার্থী', reviews: 'রিভিউ',
        details: 'বিস্তারিত', free: 'ফ্রি', best: 'বেস্টসেলার', new: 'নতুন', off: 'ছাড়',
        clearAll: 'সব মুছুন', search: 'খোঁজ', paid: 'পেইড', ratingUp: r => `${r}+ রেটিং`,
        wishAdd: 'উইশলিস্টে যোগ হয়েছে ❤', wishRemove: 'উইশলিস্ট থেকে সরানো হয়েছে',
        sort: { popular: 'জনপ্রিয়', rating: 'সর্বোচ্চ রেটিং', newest: 'নতুন যোগ হয়েছে', low: 'দাম: কম থেকে বেশি', high: 'দাম: বেশি থেকে কম' },
    },
    en: {
        all: 'All Courses', found: n => `<b>${n}</b> courses found`,
        classes: 'Classes', months: 'Months', students: 'Students', reviews: 'reviews',
        details: 'Details', free: 'FREE', best: 'Bestseller', new: 'New', off: 'OFF',
        clearAll: 'Clear all', search: 'Search', paid: 'Paid', ratingUp: r => `${r}+ rating`,
        wishAdd: 'Added to wishlist ❤', wishRemove: 'Removed from wishlist',
        sort: { popular: 'Most Popular', rating: 'Highest Rated', newest: 'Newest', low: 'Price: Low to High', high: 'Price: High to Low' },
    },
};

let currentLang = localStorage.getItem('pp-lang') || 'bn';

/* Format a number with Bangla or English digits */
const fmtNum = n => {
    const s = n.toLocaleString('en-IN');
    return currentLang === 'bn' ? s.replace(/\d/g, d => '০১২৩৪৫৬৭৮৯'[d]) : s;
};

/* Ticker: fill the strip with enough copies that it never runs out, then scroll two
   identical halves so the loop has no visible seam. Runs before the language
   switcher collects text nodes, so every copy gets translated too. */
function initTicker() {
    const track = document.querySelector('.ticker-track');
    if (!track) return;
    const unit = [...track.children];
    const unitWidth = track.scrollWidth || 1;
    const need = Math.max(window.innerWidth, screen.width || 0) * 1.3;
    const copies = Math.max(1, Math.ceil(need / unitWidth));
    const half = document.createElement('div');
    half.className = 'ticker-group';
    for (let i = 0; i < copies; i++) unit.forEach(el => half.appendChild(el.cloneNode(true)));
    track.replaceChildren(half, half.cloneNode(true));
    track.lastChild.setAttribute('aria-hidden', 'true');
    const setSpeed = () => { track.style.animationDuration = (half.offsetWidth / 35) + 's'; };
    setSpeed();
    document.addEventListener('langchange', setSpeed);
}

document.addEventListener('DOMContentLoaded', () => {
    initTicker();
    initReelsClones();

    /* ---------- Sticky header shadow + back-to-top ---------- */
    const header = document.getElementById('siteHeader');
    const toTop = document.getElementById('toTop');
    const onScroll = () => {
        header.classList.toggle('scrolled', window.scrollY > 10);
        toTop.classList.toggle('show', window.scrollY > 600);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
    toTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

    /* ---------- Mobile menu ---------- */
    const burger = document.getElementById('burger');
    const nav = document.getElementById('mainNav');
    burger.addEventListener('click', () => {
        burger.classList.toggle('active');
        nav.classList.toggle('open');
    });
    nav.querySelectorAll('.has-drop > a').forEach(a => {
        a.addEventListener('click', e => {
            if (window.innerWidth <= 1024) {
                e.preventDefault();
                a.parentElement.classList.toggle('open');
            }
        });
    });
    nav.querySelectorAll('a[href^="#"]:not([href="#"])').forEach(a => {
        a.addEventListener('click', () => {
            burger.classList.remove('active');
            nav.classList.remove('open');
        });
    });

    /* ---------- Language switcher ---------- */
    // Remember the original Bangla text of every text node and attribute once.
    const textNodes = [];
    const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, {
        acceptNode: n => (n.parentElement.closest('script, [data-no-i18n], #typed, [data-count]') || !n.nodeValue.trim())
            ? NodeFilter.FILTER_REJECT : NodeFilter.FILTER_ACCEPT
    });
    let node;
    while ((node = walker.nextNode())) textNodes.push({ node, bn: node.nodeValue });

    const attrNodes = [];
    document.querySelectorAll('[placeholder], [alt], [aria-label]').forEach(el => {
        if (el.closest('[data-no-i18n]')) return;
        ['placeholder', 'alt', 'aria-label'].forEach(attr => {
            if (el.hasAttribute(attr)) attrNodes.push({ el, attr, bn: el.getAttribute(attr) });
        });
    });

    const translate = (bnText, lang) => {
        if (lang === 'bn') return bnText;
        const key = bnText.replace(/\s+/g, ' ').trim();
        if (!EN[key]) return bnText;
        const lead = bnText.match(/^\s*/)[0];
        const trail = bnText.match(/\s*$/)[0];
        return lead + EN[key] + trail;
    };

    const langWrap = document.getElementById('lang');
    const langBtn = document.getElementById('langBtn');
    const langFlag = document.getElementById('langFlag');

    function applyLang(lang) {
        currentLang = lang;
        localStorage.setItem('pp-lang', lang);
        document.documentElement.lang = lang;
        document.title = (TITLES[document.body.dataset.page] || TITLES.home)[lang];
        textNodes.forEach(t => { t.node.nodeValue = translate(t.bn, lang); });
        attrNodes.forEach(a => a.el.setAttribute(a.attr, translate(a.bn, lang)));
        langFlag.src = 'images/flags/' + (lang === 'bn' ? 'bd' : 'us') + '.svg';
        langFlag.alt = lang === 'bn' ? 'বাংলা' : 'English';
        langWrap.querySelectorAll('[data-lang]').forEach(b => b.classList.toggle('active', b.dataset.lang === lang));
        // Re-render finished counters in the right digits
        document.querySelectorAll('[data-count].done').forEach(el => {
            el.textContent = fmtNum(+el.dataset.count) + (el.dataset.suffix || '');
        });
        // Text length changes, so resize the open FAQ answer
        document.querySelectorAll('.faq-item.open .faq-a').forEach(a => { a.style.maxHeight = a.scrollHeight + 'px'; });
        restartTyping();
        document.dispatchEvent(new CustomEvent('langchange', { detail: lang }));
    }

    langBtn.addEventListener('click', e => {
        e.stopPropagation();
        const open = langWrap.classList.toggle('open');
        langBtn.setAttribute('aria-expanded', open);
    });
    langWrap.querySelectorAll('[data-lang]').forEach(btn => {
        btn.addEventListener('click', () => {
            applyLang(btn.dataset.lang);
            langWrap.classList.remove('open');
            langBtn.setAttribute('aria-expanded', 'false');
        });
    });
    document.addEventListener('click', e => {
        if (!langWrap.contains(e.target)) langWrap.classList.remove('open');
    });
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') langWrap.classList.remove('open');
    });

    /* ---------- Typing effect in hero ---------- */
    const typedEl = document.getElementById('typed');
    let typeTimer, w = 0, c = 0, deleting = false;
    function type() {
        const word = Array.from(TYPED_WORDS[currentLang][w]); // keeps Bangla characters intact
        typedEl.textContent = word.slice(0, c).join('');
        if (!deleting && c < word.length) { c++; typeTimer = setTimeout(type, 110); }
        else if (!deleting) { deleting = true; typeTimer = setTimeout(type, 1600); }
        else if (c > 0) { c--; typeTimer = setTimeout(type, 55); }
        else { deleting = false; w = (w + 1) % TYPED_WORDS[currentLang].length; typeTimer = setTimeout(type, 300); }
    }
    function restartTyping() {
        if (!typedEl) return;
        clearTimeout(typeTimer);
        w = 0; c = 0; deleting = false;
        type();
    }

    /* ---------- Counter animation ---------- */
    const countObs = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            const el = entry.target;
            const target = +el.dataset.count;
            const suffix = el.dataset.suffix || '';
            const start = performance.now();
            const dur = 1800;
            (function tick(now) {
                const p = Math.min((now - start) / dur, 1);
                const eased = 1 - Math.pow(1 - p, 3);
                el.textContent = fmtNum(Math.floor(target * eased)) + suffix;
                if (p < 1) requestAnimationFrame(tick);
                else el.classList.add('done');
            })(start);
            countObs.unobserve(el);
        });
    }, { threshold: .5 });
    document.querySelectorAll('[data-count]').forEach(el => countObs.observe(el));

    /* ---------- Scroll reveal ---------- */
    const revealObs = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('in');
                revealObs.unobserve(entry.target);
            }
        });
    }, { threshold: .12, rootMargin: '0px 0px -40px 0px' });
    document.querySelectorAll('.reveal').forEach((el, i) => {
        el.style.transitionDelay = (i % 4) * 80 + 'ms';
        revealObs.observe(el);
    });

    /* ---------- FAQ accordion ---------- */
    const items = document.querySelectorAll('.faq-item');
    const setHeight = item => {
        const a = item.querySelector('.faq-a');
        a.style.maxHeight = item.classList.contains('open') ? a.scrollHeight + 'px' : '0';
    };
    items.forEach(item => {
        setHeight(item);
        item.querySelector('.faq-q').addEventListener('click', () => {
            const wasOpen = item.classList.contains('open');
            items.forEach(i => { i.classList.remove('open'); setHeight(i); });
            if (!wasOpen) { item.classList.add('open'); setHeight(item); }
        });
    });

    /* ---------- Copy coupon ---------- */
    const toast = document.getElementById('toast');
    let toastTimer;
    window.showToast = msg => {
        if (msg) toast.textContent = msg;
        toast.classList.add('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('show'), 2000);
    };
    const couponBtn = document.getElementById('couponBtn');
    if (couponBtn) couponBtn.addEventListener('click', e => {
        navigator.clipboard?.writeText(e.currentTarget.dataset.code).catch(() => {});
        showToast(currentLang === 'en' ? EN['কুপন কোড কপি হয়েছে!'] : 'কুপন কোড কপি হয়েছে!');
    });

    /* ---------- All Courses page ---------- */
    if (document.getElementById('courseGrid')) initCoursesPage();
    if (document.getElementById('coursePage')) initCoursePage();
    if (document.getElementById('newCourses')) initNewCourses();
    if (document.getElementById('courseVideos')) initCourseVideos();
    if (document.getElementById('srCarousel')) initReviews();
    if (document.getElementById('smGrid')) initSeminars();
    if (document.getElementById('reels')) initReels();
    if (document.getElementById('ofGrid')) initOffersPage();

    /* ---------- Start in the saved language ---------- */
    applyLang(currentLang);
});


/* =========================================================
   ALL COURSES PAGE — filters, search, sort, grid/list
   ========================================================= */
function initCoursesPage() {
    const $ = id => document.getElementById(id);
    const grid = $('courseGrid');
    const PAGE = 9;

    const params = new URLSearchParams(location.search);
    const state = {
        q: params.get('q') || '',
        cats: new Set(params.get('cat') ? [params.get('cat')] : []),
        types: new Set(),
        price: 'all',
        rating: 0,
        sort: 'popular',
        view: localStorage.getItem('pp-view') || 'grid',
        shown: PAGE,
    };
    // ?type=free from the menu means "price: free"; other types become a type filter
    const typeParam = params.get('type');
    if (typeParam === 'free') state.price = 'free';
    else if (typeParam) state.types.add(typeParam);

    const wish = new Set(JSON.parse(localStorage.getItem('pp-wish') || '[]'));
    const t = () => UI[currentLang];
    const L = o => o[currentLang];
    const catOf = id => CATEGORIES.find(c => c.id === id);
    const typeOf = id => TYPES.find(x => x.id === id);
    const money = n => '৳' + fmtNum(n);
    const stars = r => {
        let s = '';
        for (let i = 1; i <= 5; i++) {
            s += r >= i ? '<i class="fa-solid fa-star"></i>'
               : r >= i - .5 ? '<i class="fa-solid fa-star-half-stroke"></i>'
               : '<i class="fa-regular fa-star"></i>';
        }
        return s;
    };
    const isFree = c => c.price === 0;

    $('courseSearch').value = state.q;

    /* ----- Filtering & sorting ----- */
    function filtered() {
        const q = state.q.trim().toLowerCase();
        let list = COURSES.filter(c => {
            if (state.cats.size && !state.cats.has(c.cat)) return false;
            if (state.types.size && !state.types.has(c.type)) return false;
            if (state.price === 'free' && !isFree(c)) return false;
            if (state.price === 'paid' && isFree(c)) return false;
            if (c.rating < state.rating) return false;
            if (q) {
                const cat = catOf(c.cat);
                const hay = [c.title, cat.bn, cat.en, c.mentor.bn, c.mentor.en, typeOf(c.type).bn, typeOf(c.type).en].join(' ').toLowerCase();
                if (!hay.includes(q)) return false;
            }
            return true;
        });
        const by = {
            popular: (a, b) => b.students - a.students,
            rating:  (a, b) => b.rating - a.rating || b.reviews - a.reviews,
            newest:  (a, b) => b.added - a.added,
            low:     (a, b) => a.price - b.price,
            high:    (a, b) => b.price - a.price,
        };
        return list.sort(by[state.sort]);
    }

    const card = courseCard;

    /* ----- Sidebar + pills (rebuilt on language change) ----- */
    function buildControls() {
        // counts per category / type
        const countCat = id => COURSES.filter(c => c.cat === id).length;
        const countType = id => COURSES.filter(c => c.type === id).length;

        $('catPills').innerHTML =
            `<button class="cat-pill ${state.cats.size === 0 ? 'active' : ''}" data-cat="" title="${t().all}"><i class="fa-solid fa-layer-group"></i><span class="lbl">${t().all}</span><span class="n">${fmtNum(COURSES.length)}</span></button>` +
            CATEGORIES.map(c => `<button class="cat-pill ${state.cats.size === 1 && state.cats.has(c.id) ? 'active' : ''}" data-cat="${c.id}" title="${L(c)}"><i class="fa-solid ${c.icon}"></i><span class="lbl">${L(c)}</span><span class="n">${fmtNum(countCat(c.id))}</span></button>`).join('');
        layoutPills();

        $('typeFilters').innerHTML = TYPES.filter(x => x.id !== 'free').map(x => `
            <label class="check"><input type="checkbox" value="${x.id}" ${state.types.has(x.id) ? 'checked' : ''}><span></span>
            <span class="dot" style="background:${x.color}"></span>${L(x)}<span class="cnt-s">${fmtNum(countType(x.id))}</span></label>`).join('');

        $('catFilters').innerHTML = CATEGORIES.map(c => `
            <label class="check"><input type="checkbox" value="${c.id}" ${state.cats.has(c.id) ? 'checked' : ''}><span></span>
            ${L(c)}<span class="cnt-s">${fmtNum(countCat(c.id))}</span></label>`).join('');

        $('sortSelect').innerHTML = Object.entries(t().sort).map(([k, v]) => `<option value="${k}" ${state.sort === k ? 'selected' : ''}>${v}</option>`).join('');

        document.querySelectorAll('#priceFilter button').forEach(b => b.classList.toggle('active', b.dataset.price === state.price));
        document.querySelectorAll('#ratingFilter input').forEach(r => { r.checked = +r.value === state.rating; });
        document.querySelectorAll('.view-toggle button').forEach(b => b.classList.toggle('active', b.dataset.view === state.view));
    }

    /* ----- Active filter chips ----- */
    function chips() {
        const out = [];
        if (state.q) out.push({ k: 'q', label: `${t().search}: “${state.q}”` });
        state.cats.forEach(id => out.push({ k: 'cat', v: id, label: L(catOf(id)) }));
        state.types.forEach(id => out.push({ k: 'type', v: id, label: L(typeOf(id)) }));
        if (state.price !== 'all') out.push({ k: 'price', label: state.price === 'free' ? t().free : t().paid });
        if (state.rating) out.push({ k: 'rating', label: t().ratingUp(state.rating) });
        $('activeChips').innerHTML = out.map(c => `<span class="achip">${c.label}<button data-k="${c.k}" data-v="${c.v || ''}" aria-label="remove">✕</button></span>`).join('')
            + (out.length > 1 ? `<span class="achip clear" id="clearAll">${t().clearAll}</span>` : '');
    }

    /* ----- Render results ----- */
    function render() {
        const list = filtered();
        const visible = list.slice(0, state.shown);
        grid.classList.toggle('list', state.view === 'list');
        grid.innerHTML = visible.map(card).join('');
        $('resultCount').innerHTML = t().found(fmtNum(list.length));
        $('emptyState').hidden = list.length > 0;
        $('loadMore').parentElement.hidden = list.length <= state.shown;
        chips();
        // pill highlight
        document.querySelectorAll('.cat-pill').forEach(p => {
            const id = p.dataset.cat;
            p.classList.toggle('active', id === '' ? state.cats.size === 0 : (state.cats.size === 1 && state.cats.has(id)));
        });
    }

    const update = () => { state.shown = PAGE; render(); };
    function resetAll() {
        state.q = ''; state.cats.clear(); state.types.clear(); state.price = 'all'; state.rating = 0;
        $('courseSearch').value = '';
        buildControls(); update();
    }

    /* ----- Events ----- */
    let searchTimer;
    $('courseSearch').addEventListener('input', e => {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => { state.q = e.target.value; update(); }, 200);
    });
    $('courseSearchForm').addEventListener('submit', () => {
        state.q = $('courseSearch').value; update();
        document.querySelector('.course-browser').scrollIntoView({ behavior: 'smooth' });
    });

    $('catPills').addEventListener('click', e => {
        const p = e.target.closest('.cat-pill'); if (!p) return;
        state.cats.clear();
        if (p.dataset.cat) state.cats.add(p.dataset.cat);
        document.querySelectorAll('#catFilters input').forEach(i => { i.checked = state.cats.has(i.value); });
        update();
    });

    /* ----- Category strip: whole pills only, mouse-wheel slides left/right ----- */
    const pills = $('catPills'), pillPrev = $('pillPrev'), pillNext = $('pillNext');
    const PILL_MIN = 210;           // smallest width a pill may get
    function layoutPills() {
        const gap = 10;
        const per = Math.max(1, Math.floor((pills.clientWidth + gap) / (PILL_MIN + gap)));
        pills.style.setProperty('--per', per);
        updatePillArrows();
    }
    const step = () => {
        const first = pills.querySelector('.cat-pill');
        return first ? first.getBoundingClientRect().width + 10 : 200;
    };
    function updatePillArrows() {
        const max = pills.scrollWidth - pills.clientWidth - 2;
        pillPrev.disabled = pills.scrollLeft <= 2;
        pillNext.disabled = pills.scrollLeft >= max;
    }
    // Move by whole pills: work out the current pill index, then scroll to an exact pill edge
    let pillTarget = 0, wheelLock = false;
    function slidePills(by) {
        const s = step();
        const maxIdx = Math.round((pills.scrollWidth - pills.clientWidth) / s);
        const from = wheelLock ? pillTarget : Math.round(pills.scrollLeft / s);
        pillTarget = Math.min(maxIdx, Math.max(0, from + by));
        animatePills(Math.min(pillTarget * s, pills.scrollWidth - pills.clientWidth));
    }
    // Own easing animation (snap is paused while moving so the two don't fight)
    let pillAnim;
    function animatePills(to) {
        cancelAnimationFrame(pillAnim);
        const from = pills.scrollLeft, dist = to - from, dur = 420, t0 = performance.now();
        pills.style.scrollSnapType = 'none';
        (function frame(now) {
            const p = Math.min((now - t0) / dur, 1);
            pills.scrollLeft = from + dist * (1 - Math.pow(1 - p, 3));
            if (p < 1) pillAnim = requestAnimationFrame(frame);
            else { pills.style.scrollSnapType = ''; updatePillArrows(); }
        })(t0);
    }
    pills.addEventListener('wheel', e => {
        // let a real horizontal trackpad swipe scroll natively
        if (Math.abs(e.deltaX) > Math.abs(e.deltaY)) return;
        if (pills.scrollWidth <= pills.clientWidth) return;
        e.preventDefault();
        if (wheelLock) return;
        slidePills(e.deltaY > 0 ? 1 : -1);
        wheelLock = true;
        setTimeout(() => { wheelLock = false; }, 450);
    }, { passive: false });
    pills.addEventListener('scroll', updatePillArrows, { passive: true });
    const perNow = () => Math.max(1, +getComputedStyle(pills).getPropertyValue('--per') || 1);
    pillPrev.addEventListener('click', () => slidePills(-perNow()));
    pillNext.addEventListener('click', () => slidePills(perNow()));
    window.addEventListener('resize', layoutPills);

    $('catFilters').addEventListener('change', e => {
        e.target.checked ? state.cats.add(e.target.value) : state.cats.delete(e.target.value); update();
    });
    $('typeFilters').addEventListener('change', e => {
        e.target.checked ? state.types.add(e.target.value) : state.types.delete(e.target.value); update();
    });
    $('priceFilter').addEventListener('click', e => {
        const b = e.target.closest('button'); if (!b) return;
        state.price = b.dataset.price;
        document.querySelectorAll('#priceFilter button').forEach(x => x.classList.toggle('active', x === b));
        update();
    });
    $('ratingFilter').addEventListener('change', e => { state.rating = +e.target.value; update(); });
    $('sortSelect').addEventListener('change', e => { state.sort = e.target.value; update(); });
    document.querySelectorAll('.view-toggle button').forEach(b => b.addEventListener('click', () => {
        state.view = b.dataset.view; localStorage.setItem('pp-view', state.view);
        document.querySelectorAll('.view-toggle button').forEach(x => x.classList.toggle('active', x === b));
        render();
    }));
    $('loadMore').addEventListener('click', () => { state.shown += 6; render(); });
    $('resetFilters').addEventListener('click', resetAll);
    $('emptyReset').addEventListener('click', resetAll);

    $('activeChips').addEventListener('click', e => {
        if (e.target.id === 'clearAll') return resetAll();
        const b = e.target.closest('button'); if (!b) return;
        const { k, v } = b.dataset;
        if (k === 'q') { state.q = ''; $('courseSearch').value = ''; }
        if (k === 'cat') state.cats.delete(v);
        if (k === 'type') state.types.delete(v);
        if (k === 'price') state.price = 'all';
        if (k === 'rating') state.rating = 0;
        buildControls(); update();
    });

    grid.addEventListener('click', e => {
        const w = e.target.closest('.wish'); if (!w) return;
        e.preventDefault();
        const id = +w.dataset.id;
        const on = !wish.has(id);
        on ? wish.add(id) : wish.delete(id);
        localStorage.setItem('pp-wish', JSON.stringify([...wish]));
        w.classList.toggle('on', on);
        w.querySelector('i').className = (on ? 'fa-solid' : 'fa-regular') + ' fa-heart';
        window.showToast?.(on ? t().wishAdd : t().wishRemove);
    });

    // Mobile filter drawer
    const filters = $('filters'), backdrop = $('filtersBackdrop');
    const openF = o => { filters.classList.toggle('open', o); backdrop.classList.toggle('show', o); };
    $('filterToggle').addEventListener('click', () => openF(true));
    $('filtersClose').addEventListener('click', () => openF(false));
    backdrop.addEventListener('click', () => openF(false));

    // Language change → rebuild everything that is generated
    document.addEventListener('langchange', () => { buildControls(); render(); });

    buildControls();
    render();
}


/* =========================================================
   SHARED COURSE HELPERS (cards are used on several pages)
   ========================================================= */
const catOf = id => CATEGORIES.find(c => c.id === id);
const typeOf = id => TYPES.find(x => x.id === id);
const Lng = o => o[currentLang];
const money = n => '৳' + fmtNum(n);
const digits = s => currentLang === 'bn' ? String(s).replace(/\d/g, d => '০১২৩৪৫৬৭৮৯'[d]) : String(s);
const starsHTML = r => {
    let s = '';
    for (let i = 1; i <= 5; i++) {
        s += r >= i ? '<i class="fa-solid fa-star"></i>'
           : r >= i - .5 ? '<i class="fa-solid fa-star-half-stroke"></i>'
           : '<i class="fa-regular fa-star"></i>';
    }
    return s;
};
const wishSet = () => new Set(JSON.parse(localStorage.getItem('pp-wish') || '[]'));
const discountOf = c => c.old > c.price && c.price > 0 ? Math.round((1 - c.price / c.old) * 100) : 0;

function courseCard(c, i = 0) {
    const t = UI[currentLang];
    const cat = catOf(c.cat), type = typeOf(c.type);
    const disc = discountOf(c);
    const wished = wishSet().has(c.id);
    const url = `course.html?id=${c.id}`;
    const flag = c.flag ? `<span class="cflag ${c.flag}">${c.flag === 'new' ? '✦ ' + t.new : '★ ' + t.best}</span>` : '';
    const price = c.price === 0
        ? `<b class="free-txt">${t.free}</b>`
        : `${c.old > c.price ? `<del>${money(c.old)}</del>` : ''}<b>${money(c.price)}</b>`;
    return `
    <article class="ccard" style="animation-delay:${(i % 9) * 50}ms">
        <a href="${url}" class="ccard-media">
            <img src="${IMG(c.img)}" alt="${c.title}" loading="lazy">
            <span class="ctype ${c.type}">${c.type === 'live' ? '' : `<i class="fa-solid ${type.icon}"></i>`}${Lng(type)}</span>
            ${flag}
            ${disc ? `<span class="cdisc">${fmtNum(disc)}% ${t.off}</span>` : ''}
        </a>
        <button class="wish ${wished ? 'on' : ''}" data-id="${c.id}" aria-label="Wishlist">
            <i class="${wished ? 'fa-solid' : 'fa-regular'} fa-heart"></i>
        </button>
        <div class="ccard-body">
            <span class="ccat"><i class="fa-solid ${cat.icon}"></i> ${Lng(cat)}</span>
            <h3><a href="${url}">${c.title}</a></h3>
            <div class="cmeta">
                <span><i class="fa-solid fa-video"></i>${fmtNum(c.classes)} ${t.classes}</span>
                <span><i class="fa-regular fa-calendar"></i>${fmtNum(c.months)} ${t.months}</span>
                <span><i class="fa-solid fa-user-group"></i>${fmtNum(c.students)}</span>
            </div>
            <div class="crate"><b>${c.rating.toFixed(1)}</b><span class="stars">${starsHTML(c.rating)}</span><small>(${fmtNum(c.reviews)} ${t.reviews})</small></div>
            <div class="cmentor"><span class="av">${Lng(c.mentor).charAt(0)}</span>${Lng(c.mentor)}</div>
            <div class="cfoot">
                <div class="cprice">${price}</div>
                <a href="${url}" class="cbtn">${t.details} <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </article>`;
}

/* Real tool logos, saved in images/tools (Simple Icons & SVGL) */
const TOOL_LOGOS = {
    'Meta Ads Manager': 'meta', 'Google Ads': 'googleads', 'Google Analytics 4': 'googleanalytics', 'Search Console': 'searchconsole',
    'Mailchimp': 'mailchimp', 'ChatGPT': 'chatgpt', 'Canva': 'canva', 'Photoshop': 'photoshop', 'Illustrator': 'illustrator',
    'Figma': 'figma', 'Midjourney': 'midjourney', 'HTML5': 'html5', 'CSS3': 'css', 'JavaScript': 'javascript', 'React': 'react',
    'Node.js': 'nodejs', 'MongoDB': 'mongodb', 'Git & GitHub': 'github', 'VS Code': 'vscode', 'Python': 'python', 'Django': 'django',
    'SQLite': 'sqlite', 'Git': 'git', 'Jupyter': 'jupyter', 'Premiere Pro': 'premiere', 'After Effects': 'aftereffects',
    'DaVinci Resolve': 'davinci', 'Audition': 'audition', 'Claude': 'claude', 'Gemini': 'gemini', 'n8n': 'n8n', 'Make': 'make',
    'Zapier': 'zapier', 'MS Excel': 'excel', 'Google Sheets': 'googlesheets', 'Google Workspace': 'google', 'LinkedIn': 'linkedin',
    'AWS': 'aws', 'Linux': 'linux', 'Kali Linux': 'kali', 'Burp Suite': 'burpsuite', 'Wireshark': 'wireshark', 'Metasploit': 'metasploit',
    'Zoom': 'zoom', 'Google Meet': 'googlemeet', 'Grammarly': 'grammarly', 'Flutter': 'flutter', 'Dart': 'dart', 'Firebase': 'firebase',
    'Android Studio': 'androidstudio', 'AutoCAD': 'autocad', 'AutoCAD 3D': 'autocad', 'SketchUp': 'sketchup', 'Blender': 'blender',
};
const toolChip = name => TOOL_LOGOS[name]
    ? `<span><img src="images/tools/${TOOL_LOGOS[name]}.svg" alt="" loading="lazy">${name}</span>`
    : `<span><i class="fa-solid fa-screwdriver-wrench"></i>${name}</span>`;

/* =========================================================
   COURSE DETAILS PER CATEGORY
   (each course uses its category's outline; edit freely)
   modules: [title, [topics...]]
   ========================================================= */
const CDETAIL = {
    marketing: {
        desc: { bn: 'AI টুলস ব্যবহার করে সোশ্যাল মিডিয়া, SEO, গুগল অ্যাডস আর ইমেইল মার্কেটিং হাতে-কলমে শিখুন। কোর্স শেষে নিজের ব্যবসা, চাকরি কিংবা ফ্রিল্যান্সিং — যেকোনো জায়গায় কাজ করার মতো দক্ষ হয়ে উঠবেন।', en: 'Learn social media, SEO, Google Ads and email marketing hands-on, powered by AI tools. By the end you will be ready to work for your own business, a company or freelance clients.' },
        learn: { bn: ['ফেসবুক ও ইনস্টাগ্রামে সফল অ্যাড ক্যাম্পেইন চালানো', 'ওয়েবসাইটকে গুগলের প্রথম পাতায় আনার SEO কৌশল', 'গুগল অ্যাডস দিয়ে টার্গেটেড কাস্টমার আনা', 'ইমেইল মার্কেটিং অটোমেশন সেটআপ', 'AI টুলস দিয়ে কনটেন্ট ও ক্রিয়েটিভ তৈরি', 'Analytics দেখে রিপোর্ট বানানো ও সিদ্ধান্ত নেওয়া'], en: ['Run successful Facebook and Instagram ad campaigns', 'SEO strategies to reach Google’s first page', 'Bring targeted customers with Google Ads', 'Set up email marketing automation', 'Create content and creatives with AI tools', 'Read analytics, build reports and make decisions'] },
        tools: ['Meta Ads Manager', 'Google Ads', 'Google Analytics 4', 'Search Console', 'Mailchimp', 'ChatGPT', 'Canva'],
        modules: [['Digital Marketing Foundations', ['Marketing funnel', 'Buyer persona', 'Channel strategy']], ['Social Media Marketing', ['Page setup & content plan', 'Meta Ads campaigns', 'Retargeting & pixel']], ['Search Engine Optimization', ['Keyword research', 'On-page & technical SEO', 'Link building']], ['Google Ads & YouTube Ads', ['Search campaigns', 'Display & video ads', 'Conversion tracking']], ['Email Marketing & Automation', ['List building', 'Campaign design', 'Automation flows']], ['Analytics, AI & Freelancing', ['GA4 reports', 'AI content workflow', 'Marketplace profile & gigs']]],
        roles: { bn: ['ডিজিটাল মার্কেটার', 'SEO স্পেশালিস্ট', 'সোশ্যাল মিডিয়া ম্যানেজার', 'পারফরম্যান্স মার্কেটার', 'ফ্রিল্যান্সার'], en: ['Digital Marketer', 'SEO Specialist', 'Social Media Manager', 'Performance Marketer', 'Freelancer'] },
    },
    design: {
        desc: { bn: 'ফটোশপ, ইলাস্ট্রেটর, ফিগমা আর AI ডিজাইন টুলস দিয়ে লোগো, ব্র্যান্ডিং, সোশ্যাল মিডিয়া পোস্ট ও UI ডিজাইন শিখুন। প্রতিটি মডিউলে বাস্তব প্রজেক্ট করে পোর্টফোলিও তৈরি হবে।', en: 'Learn logos, branding, social media posts and UI design with Photoshop, Illustrator, Figma and AI design tools. Every module includes a real project for your portfolio.' },
        learn: { bn: ['ডিজাইনের মূলনীতি, কালার ও টাইপোগ্রাফি', 'প্রফেশনাল লোগো ও ব্র্যান্ড আইডেন্টিটি', 'সোশ্যাল মিডিয়া ও অ্যাড ব্যানার ডিজাইন', 'ফটো এডিটিং ও ম্যানিপুলেশন', 'AI দিয়ে দ্রুত ডিজাইন আইডিয়া তৈরি', 'মার্কেটপ্লেসে ক্লায়েন্টের কাজ ডেলিভারি'], en: ['Design principles, colour and typography', 'Professional logos and brand identity', 'Social media and ad banner design', 'Photo editing and manipulation', 'Generate design ideas quickly with AI', 'Deliver client work on marketplaces'] },
        tools: ['Photoshop', 'Illustrator', 'Figma', 'Canva', 'Midjourney'],
        modules: [['Design Fundamentals', ['Colour theory', 'Typography', 'Layout & grid']], ['Adobe Photoshop', ['Retouching', 'Manipulation', 'Social media posts']], ['Adobe Illustrator', ['Vector tools', 'Logo design', 'Brand identity']], ['Print & Packaging', ['Business card & flyer', 'Packaging mockups', 'Print-ready files']], ['UI Design with Figma', ['Wireframes', 'Components', 'Prototype']], ['AI Design & Freelancing', ['AI image tools', 'Portfolio on Behance', 'Client communication']]],
        roles: { bn: ['গ্রাফিক ডিজাইনার', 'ব্র্যান্ড ডিজাইনার', 'UI ডিজাইনার', 'সোশ্যাল মিডিয়া ডিজাইনার', 'ফ্রিল্যান্সার'], en: ['Graphic Designer', 'Brand Designer', 'UI Designer', 'Social Media Designer', 'Freelancer'] },
    },
    web: {
        desc: { bn: 'HTML, CSS, JavaScript থেকে শুরু করে React, Node.js আর ডাটাবেস — একটি পূর্ণাঙ্গ ওয়েবসাইট বা ওয়েব অ্যাপ নিজে বানানোর সব ধাপ শিখুন। কোর্সে একাধিক লাইভ প্রজেক্ট ডিপ্লয় করবেন।', en: 'From HTML, CSS and JavaScript to React, Node.js and databases — learn every step of building a complete website or web app yourself, and deploy several live projects.' },
        learn: { bn: ['রেসপন্সিভ ওয়েবসাইট ডিজাইন ও ডেভেলপমেন্ট', 'আধুনিক JavaScript (ES6+) ভালোভাবে বোঝা', 'React দিয়ে ইন্টারেক্টিভ ফ্রন্টএন্ড', 'Node.js ও Express দিয়ে API তৈরি', 'MongoDB ডাটাবেস ও অথেনটিকেশন', 'Git, GitHub ও লাইভ সার্ভারে ডিপ্লয়'], en: ['Responsive website design and development', 'A solid grasp of modern JavaScript (ES6+)', 'Interactive front-ends with React', 'Build APIs with Node.js and Express', 'MongoDB databases and authentication', 'Git, GitHub and deploying to a live server'] },
        tools: ['HTML5', 'CSS3', 'JavaScript', 'React', 'Node.js', 'MongoDB', 'Git & GitHub', 'VS Code'],
        modules: [['HTML & CSS Mastery', ['Semantic HTML', 'Flexbox & Grid', 'Responsive design']], ['JavaScript Essentials', ['DOM & events', 'ES6+', 'Fetch & async']], ['React Front-end', ['Components & hooks', 'Routing', 'State management']], ['Back-end with Node & Express', ['REST API', 'Middleware', 'Authentication']], ['Database with MongoDB', ['Schema design', 'CRUD', 'Mongoose']], ['Projects & Deployment', ['Full stack project', 'Deploy to cloud', 'Portfolio & interview prep']]],
        roles: { bn: ['ফ্রন্টএন্ড ডেভেলপার', 'ফুল স্ট্যাক ডেভেলপার', 'ওয়েব ডেভেলপার', 'ওয়ার্ডপ্রেস ডেভেলপার', 'ফ্রিল্যান্সার'], en: ['Front-end Developer', 'Full Stack Developer', 'Web Developer', 'WordPress Developer', 'Freelancer'] },
    },
    program: {
        desc: { bn: 'প্রোগ্রামিংয়ের ভিত্তি থেকে শুরু করে বাস্তব প্রজেক্ট পর্যন্ত — সমস্যা সমাধানের চিন্তা আর পরিষ্কার কোড লেখার অভ্যাস তৈরি হবে ধাপে ধাপে।', en: 'From programming basics to real projects — build problem-solving skills and the habit of writing clean code, step by step.' },
        learn: { bn: ['প্রোগ্রামিংয়ের মৌলিক ধারণা ও লজিক', 'ফাংশন, ডেটা স্ট্রাকচার ও OOP', 'ফাইল, API ও ডাটাবেস নিয়ে কাজ', 'Django দিয়ে ওয়েব অ্যাপ্লিকেশন', 'ডিবাগিং ও কোড অর্গানাইজেশন', 'পোর্টফোলিওর জন্য প্রজেক্ট তৈরি'], en: ['Programming basics and logic', 'Functions, data structures and OOP', 'Working with files, APIs and databases', 'Web applications with Django', 'Debugging and organising code', 'Projects for your portfolio'] },
        tools: ['Python', 'VS Code', 'Django', 'SQLite', 'Git', 'Jupyter'],
        modules: [['Programming Basics', ['Variables & types', 'Conditions & loops', 'Problem solving']], ['Functions & Data Structures', ['Lists & dicts', 'Functions', 'Modules']], ['Object-Oriented Programming', ['Classes', 'Inheritance', 'Design basics']], ['Files, APIs & Databases', ['File I/O', 'Requests & JSON', 'SQL basics']], ['Web with Django', ['Models & views', 'Templates', 'Admin & auth']], ['Final Project', ['Planning', 'Build & test', 'Deploy & present']]],
        roles: { bn: ['জুনিয়র সফটওয়্যার ইঞ্জিনিয়ার', 'পাইথন ডেভেলপার', 'ব্যাকএন্ড ডেভেলপার', 'অটোমেশন ইঞ্জিনিয়ার'], en: ['Junior Software Engineer', 'Python Developer', 'Back-end Developer', 'Automation Engineer'] },
    },
    video: {
        desc: { bn: 'ইউটিউব, ফেসবুক ও রিলসের জন্য প্রফেশনাল ভিডিও এডিটিং, কালার গ্রেডিং আর মোশন গ্রাফিক্স শিখুন। ক্লায়েন্টের রিয়েল ফুটেজ দিয়ে প্র্যাকটিস করবেন।', en: 'Learn professional video editing, colour grading and motion graphics for YouTube, Facebook and Reels — practising with real client footage.' },
        learn: { bn: ['ভিডিও এডিটিংয়ের পুরো ওয়ার্কফ্লো', 'কাট, ট্রানজিশন ও স্টোরিটেলিং', 'কালার কারেকশন ও গ্রেডিং', 'সাউন্ড ডিজাইন ও অডিও ক্লিনআপ', 'মোশন গ্রাফিক্স ও টাইটেল অ্যানিমেশন', 'রিলস/শর্টসের জন্য ভার্টিক্যাল ভিডিও'], en: ['The complete video editing workflow', 'Cuts, transitions and storytelling', 'Colour correction and grading', 'Sound design and audio clean-up', 'Motion graphics and title animation', 'Vertical videos for Reels and Shorts'] },
        tools: ['Premiere Pro', 'After Effects', 'DaVinci Resolve', 'Audition'],
        modules: [['Editing Fundamentals', ['Interface & workflow', 'Cutting techniques', 'Storytelling']], ['Advanced Editing', ['Multicam', 'Transitions', 'Speed ramp']], ['Colour & Audio', ['Colour grading', 'LUTs', 'Audio mixing']], ['Motion Graphics', ['Keyframes', 'Text animation', 'Templates']], ['Social Media Video', ['Reels & Shorts', 'Subtitles', 'Thumbnails']], ['Client Projects & Freelancing', ['Client brief', 'Delivery formats', 'Pricing your work']]],
        roles: { bn: ['ভিডিও এডিটর', 'মোশন গ্রাফিক্স আর্টিস্ট', 'ইউটিউব কনটেন্ট এডিটর', 'ফ্রিল্যান্সার'], en: ['Video Editor', 'Motion Graphics Artist', 'YouTube Content Editor', 'Freelancer'] },
    },
    ai: {
        desc: { bn: 'AI টুলস আর অটোমেশন দিয়ে দৈনন্দিন কাজ কয়েকগুণ দ্রুত করার উপায় শিখুন — প্রম্পট ইঞ্জিনিয়ারিং থেকে শুরু করে নিজের AI এজেন্ট তৈরি পর্যন্ত।', en: 'Learn to do everyday work many times faster with AI tools and automation — from prompt engineering to building your own AI agents.' },
        learn: { bn: ['কার্যকর প্রম্পট লেখার কৌশল', 'ChatGPT, Gemini ও Claude দিয়ে কাজ', 'No-code অটোমেশন ওয়ার্কফ্লো তৈরি', 'API দিয়ে AI অ্যাপের সাথে সংযোগ', 'নিজের AI এজেন্ট ও চ্যাটবট বানানো', 'ব্যবসা ও ক্লায়েন্টের জন্য AI সল্যুশন'], en: ['Write effective prompts', 'Work with ChatGPT, Gemini and Claude', 'Build no-code automation workflows', 'Connect AI apps through APIs', 'Build your own AI agents and chatbots', 'AI solutions for businesses and clients'] },
        tools: ['ChatGPT', 'Claude', 'Gemini', 'n8n', 'Make', 'Zapier', 'Python'],
        modules: [['AI Foundations', ['How LLMs work', 'Use cases', 'Responsible AI']], ['Prompt Engineering', ['Prompt patterns', 'Role & context', 'Evaluating output']], ['No-code Automation', ['n8n & Make', 'Triggers & actions', 'Real workflows']], ['APIs & Integrations', ['API basics', 'Webhooks', 'Google Sheets & CRM']], ['Building AI Agents', ['Tools & memory', 'Chatbots', 'Testing agents']], ['AI for Business', ['Client projects', 'Pricing', 'Portfolio']]],
        roles: { bn: ['AI অটোমেশন স্পেশালিস্ট', 'প্রম্পট ইঞ্জিনিয়ার', 'নো-কোড ডেভেলপার', 'AI কনসালট্যান্ট'], en: ['AI Automation Specialist', 'Prompt Engineer', 'No-code Developer', 'AI Consultant'] },
    },
    it: {
        desc: { bn: 'অফিস আর অনলাইন কাজের জন্য জরুরি আইটি দক্ষতা — ডেটা এন্ট্রি, এক্সেল, রিসার্চ থেকে ক্লাউড টুলস পর্যন্ত — হাতে-কলমে শিখুন।', en: 'Hands-on IT skills every office and online job needs — from data entry, Excel and research to cloud tools.' },
        learn: { bn: ['দ্রুত ও নির্ভুল ডেটা এন্ট্রি', 'এক্সেলের ফর্মুলা, পিভট টেবিল ও চার্ট', 'ওয়েব রিসার্চ ও লিড জেনারেশন', 'গুগল ওয়ার্কস্পেস দিয়ে টিমওয়ার্ক', 'ক্লাউড স্টোরেজ ও সার্ভারের ধারণা', 'মার্কেটপ্লেসে ডেটা-সংক্রান্ত কাজ পাওয়া'], en: ['Fast and accurate data entry', 'Excel formulas, pivot tables and charts', 'Web research and lead generation', 'Teamwork with Google Workspace', 'Cloud storage and server basics', 'Find data jobs on marketplaces'] },
        tools: ['MS Excel', 'Google Sheets', 'Google Workspace', 'LinkedIn', 'AWS', 'Linux'],
        modules: [['Computer & Typing Skills', ['Typing speed', 'File management', 'Shortcuts']], ['Microsoft Excel', ['Formulas', 'Pivot tables', 'Charts']], ['Research & Lead Generation', ['Web research', 'LinkedIn leads', 'Data cleaning']], ['Google Workspace', ['Docs & Sheets', 'Drive', 'Collaboration']], ['Cloud Basics', ['Cloud concepts', 'Servers', 'Security basics']], ['Freelancing with Data', ['Gig setup', 'Client work', 'Quality checks']]],
        roles: { bn: ['ডেটা এন্ট্রি অপারেটর', 'অফিস অ্যাসিস্ট্যান্ট', 'লিড জেনারেশন স্পেশালিস্ট', 'আইটি সাপোর্ট'], en: ['Data Entry Operator', 'Office Assistant', 'Lead Generation Specialist', 'IT Support'] },
    },
    cyber: {
        desc: { bn: 'নেটওয়ার্ক, লিনাক্স আর ওয়েব সিকিউরিটির ভিত্তি থেকে শুরু করে পেনিট্রেশন টেস্টিং — নৈতিকভাবে সিস্টেমের দুর্বলতা খুঁজে বের করা ও সুরক্ষা দেওয়া শিখুন।', en: 'From networking, Linux and web security basics to penetration testing — learn to find and fix weaknesses in systems, ethically.' },
        learn: { bn: ['নেটওয়ার্কিং ও লিনাক্সের ভিত্তি', 'তথ্য সংগ্রহ ও স্ক্যানিং', 'ওয়েব অ্যাপ্লিকেশনের দুর্বলতা (OWASP)', 'পেনিট্রেশন টেস্টিংয়ের ধাপ', 'রিপোর্ট লেখা ও সুরক্ষার পরামর্শ', 'বাগ বাউন্টি প্রোগ্রামে অংশগ্রহণ'], en: ['Networking and Linux fundamentals', 'Reconnaissance and scanning', 'Web application vulnerabilities (OWASP)', 'Penetration testing steps', 'Writing reports and security advice', 'Taking part in bug bounty programmes'] },
        tools: ['Kali Linux', 'Burp Suite', 'Wireshark', 'Metasploit'],
        modules: [['Networking & Linux', ['TCP/IP', 'Linux commands', 'Lab setup']], ['Reconnaissance', ['OSINT', 'Scanning', 'Enumeration']], ['Web Security', ['OWASP Top 10', 'Burp Suite', 'Hands-on labs']], ['System Security', ['Password attacks', 'Privilege escalation', 'Hardening']], ['Penetration Testing', ['Methodology', 'Exploitation', 'Reporting']], ['Career & Bug Bounty', ['Certifications', 'Bug bounty', 'Interview prep']]],
        roles: { bn: ['সাইবার সিকিউরিটি অ্যানালিস্ট', 'পেনিট্রেশন টেস্টার', 'SOC অ্যানালিস্ট', 'বাগ বাউন্টি হান্টার'], en: ['Cyber Security Analyst', 'Penetration Tester', 'SOC Analyst', 'Bug Bounty Hunter'] },
    },
    english: {
        desc: { bn: 'দৈনন্দিন আর প্রফেশনাল জীবনে আত্মবিশ্বাসের সাথে ইংরেজিতে কথা বলা, শোনা ও লেখা শিখুন — প্রতিটি ক্লাসেই থাকছে স্পিকিং প্র্যাকটিস।', en: 'Speak, listen and write English with confidence in daily and professional life — every class includes speaking practice.' },
        learn: { bn: ['ভয় কাটিয়ে সাবলীলভাবে কথা বলা', 'সঠিক উচ্চারণ ও শব্দভাণ্ডার', 'প্রয়োজনীয় গ্রামার সহজভাবে', 'প্রফেশনাল ইমেইল ও মেসেজ লেখা', 'ইন্টারভিউ ও মিটিংয়ে কথা বলা', 'ক্লায়েন্টের সাথে যোগাযোগ'], en: ['Speak fluently without fear', 'Correct pronunciation and vocabulary', 'Essential grammar made simple', 'Write professional emails and messages', 'Speak in interviews and meetings', 'Communicate with clients'] },
        tools: ['Zoom', 'Google Meet', 'Grammarly', 'ChatGPT'],
        modules: [['Speaking Confidence', ['Introductions', 'Daily conversation', 'Fluency drills']], ['Pronunciation & Vocabulary', ['Sounds', 'Word stress', 'Useful phrases']], ['Practical Grammar', ['Tenses', 'Questions', 'Common mistakes']], ['Listening Skills', ['Accents', 'Note taking', 'Podcasts']], ['Professional Writing', ['Emails', 'Proposals', 'Chat etiquette']], ['Interview & Client Talk', ['Mock interviews', 'Meetings', 'Presentations']]],
        roles: { bn: ['কাস্টমার সাপোর্ট', 'কল সেন্টার এক্সিকিউটিভ', 'ভার্চুয়াল অ্যাসিস্ট্যান্ট', 'ফ্রিল্যান্সার'], en: ['Customer Support', 'Call Centre Executive', 'Virtual Assistant', 'Freelancer'] },
    },
    app: {
        desc: { bn: 'Flutter দিয়ে একটি কোড থেকেই অ্যান্ড্রয়েড ও iOS অ্যাপ বানানো শিখুন — ডিজাইন থেকে শুরু করে প্লে স্টোরে পাবলিশ পর্যন্ত।', en: 'Build Android and iOS apps from a single codebase with Flutter — from design all the way to publishing on the Play Store.' },
        learn: { bn: ['Dart প্রোগ্রামিং ভাষা', 'Flutter উইজেট ও সুন্দর UI', 'স্টেট ম্যানেজমেন্ট', 'API ও Firebase সংযোগ', 'লোকাল ডাটাবেস ও নোটিফিকেশন', 'প্লে স্টোরে অ্যাপ পাবলিশ'], en: ['The Dart programming language', 'Flutter widgets and beautiful UI', 'State management', 'Connecting APIs and Firebase', 'Local databases and notifications', 'Publishing to the Play Store'] },
        tools: ['Flutter', 'Dart', 'Firebase', 'Android Studio', 'Figma', 'Git'],
        modules: [['Dart Basics', ['Syntax', 'OOP', 'Async']], ['Flutter UI', ['Widgets', 'Layouts', 'Themes']], ['State Management', ['setState', 'Provider', 'Riverpod']], ['APIs & Firebase', ['REST APIs', 'Auth', 'Firestore']], ['Device Features', ['Storage', 'Notifications', 'Camera']], ['Publish & Portfolio', ['Build release', 'Play Store', 'Case study']]],
        roles: { bn: ['ফ্লাটার ডেভেলপার', 'মোবাইল অ্যাপ ডেভেলপার', 'ফ্রিল্যান্সার'], en: ['Flutter Developer', 'Mobile App Developer', 'Freelancer'] },
    },
    cad: {
        desc: { bn: 'ইঞ্জিনিয়ারিং ও আর্কিটেকচারাল ড্রয়িংয়ের জন্য AutoCAD-এর 2D ড্রাফটিং থেকে 3D মডেলিং পর্যন্ত হাতে-কলমে শিখুন।', en: 'Learn AutoCAD hands-on for engineering and architectural drawings — from 2D drafting to 3D modelling.' },
        learn: { bn: ['AutoCAD ইন্টারফেস ও ড্র টুলস', 'প্রফেশনাল 2D ড্রাফটিং', 'লেয়ার, ডাইমেনশন ও অ্যানোটেশন', 'আর্কিটেকচারাল ও মেকানিক্যাল ড্রয়িং', '3D মডেলিং ও রেন্ডারিং', 'প্রিন্ট ও প্লট সেটআপ'], en: ['AutoCAD interface and draw tools', 'Professional 2D drafting', 'Layers, dimensions and annotation', 'Architectural and mechanical drawings', '3D modelling and rendering', 'Print and plot setup'] },
        tools: ['AutoCAD', 'AutoCAD 3D', 'SketchUp', 'Blender'],
        modules: [['AutoCAD Basics', ['Interface', 'Draw tools', 'Modify tools']], ['2D Drafting', ['Precision drawing', 'Blocks', 'Hatching']], ['Layers & Annotation', ['Layers', 'Dimensions', 'Text & tables']], ['Engineering Drawings', ['Floor plans', 'Sections', 'Mechanical parts']], ['3D Modelling', ['Solids', 'Surfaces', 'Rendering']], ['Plotting & Projects', ['Layouts', 'Plotting', 'Final project']]],
        roles: { bn: ['CAD ড্রাফটসম্যান', 'ডিজাইন অ্যাসিস্ট্যান্ট', 'ফ্রিল্যান্স CAD ডিজাইনার'], en: ['CAD Draftsman', 'Design Assistant', 'Freelance CAD Designer'] },
    },
};

const CUI = {
    bn: {
        home: 'হোম', courses: 'সকল কোর্স', tabs: ['ওভারভিউ', 'কারিকুলাম', 'ব্যাচ', 'মেন্টর', 'রিভিউ', 'প্রশ্নোত্তর'],
        students: 'শিক্ষার্থী', classes: 'টি ক্লাস', months: 'মাস', lang: 'বাংলা', updated: 'আপডেট: ডিসেম্বর ২০২৬', mentorBy: 'মেন্টর',
        reviews: 'রিভিউ', ratings: 'রেটিং',
        offerEnds: 'অফার শেষ হতে বাকি', d: 'দিন', h: 'ঘণ্টা', m: 'মিনিট', s: 'সেকেন্ড',
        chooseBatch: 'ব্যাচ বেছে নিন', online: 'অনলাইন', offline: 'অফলাইন', liveClass: 'লাইভ ক্লাস', campus: 'ক্যাম্পাসে ক্লাস',
        enroll: 'এখনই ভর্তি হোন', freeEnroll: 'ফ্রিতে শুরু করুন', wish: 'উইশলিস্ট', share: 'শেয়ার', save: 'সাশ্রয়',
        includes: 'এই কোর্সে যা পাচ্ছেন', inc: ['টি লাইভ ক্লাস', ' মাসের কোর্স', 'সব ক্লাসের রেকর্ডিং', 'প্র্যাকটিক্যাল প্রজেক্ট', 'লাইফটাইম সাপোর্ট', 'ভেরিফাইড সার্টিফিকেট'],
        callHelp: 'ভর্তি নিয়ে প্রশ্ন আছে?', learn: 'এই কোর্সে যা শিখবেন',
        ovTitle: 'কোর্স ওভারভিউ', ovTag: 'ভিডিও পরিচিতি', ovCap: 'ভর্তির আগে দেখে নিন পুরো কোর্সে কী কী থাকছে', ovLen: '৩:২৪ মিনিট',
        perks: [['fa-tower-broadcast', 'লাইভ ক্লাস', 'মেন্টরের সাথে সরাসরি'], ['fa-circle-play', 'রেকর্ডিং', 'মিস হলেও চিন্তা নেই'], ['fa-diagram-project', 'বাস্তব প্রজেক্ট', 'পোর্টফোলিওর জন্য'], ['fa-headset', 'সাপোর্ট সেশন', 'প্রতিদিন সাহায্য'], ['fa-certificate', 'সার্টিফিকেট', 'অনলাইনে যাচাইযোগ্য'], ['fa-briefcase', 'জব সাপোর্ট', 'সিভি ও ইন্টারভিউ']],
        tools: 'যেসব টুলস শিখবেন', batchTitle: 'আপকামিং ব্যাচ', batchSub: 'আসন সীমিত — আগে ভর্তি হলে আগে আসন নিশ্চিত',
        start: 'শুরু', seats: 'আসন বাকি', of: 'আসনের মধ্যে', bookSeat: 'আসন নিশ্চিত করুন',
        onlineSched: 'শনি, সোম, বুধ · রাত ৮:৩০–১০:০০', offlineSched: 'শুক্র ও শনি · সকাল ১০:০০–১:০০',
        onlineDate: '১৫ ডিসেম্বর ২০২৬', offlineDate: '২০ ডিসেম্বর ২০২৬',
        selfPaced: 'নিজের সময়ে শিখুন', selfPacedTxt: 'ভর্তির সাথে সাথেই সব ভিডিও আনলক — যেকোনো সময়, যেকোনো ডিভাইসে।', anytime: 'এখনই শুরু', lifetime: 'লাইফটাইম অ্যাক্সেস', startNow: 'এখনই শুরু করুন',
        curriculum: 'কোর্স কারিকুলাম', modules: 'টি মডিউল', expand: 'সব খুলুন', collapse: 'সব বন্ধ করুন', classShort: 'ক্লাস',
        freePreview: 'ফ্রি প্রিভিউ', locked: 'লক করা', videoClass: 'ভিডিও ক্লাস', lockedTitle: 'এই ক্লাসটি লক করা আছে', lockedMsg: 'কোর্সে ভর্তি হলেই এই ক্লাসসহ সব ভিডিও আনলক হয়ে যাবে।', freeCount: 'টি ফ্রি ভিডিও',
        who: 'কাদের জন্য এই কোর্স', whoList: ['একদম নতুন যারা শুরু করতে চান', 'শিক্ষার্থী ও সদ্য গ্র্যাজুয়েট', 'চাকরির পাশাপাশি দক্ষতা বাড়াতে চান যারা', 'ফ্রিল্যান্সিং ক্যারিয়ার গড়তে আগ্রহী', 'নিজের ব্যবসা অনলাইনে বড় করতে চান যারা'],
        req: 'শুরু করতে যা লাগবে', reqList: ['কম্পিউটার বা ল্যাপটপ (না থাকলে ক্যাম্পাস ল্যাব)', 'ইন্টারনেট সংযোগ', 'কম্পিউটারের প্রাথমিক ধারণা', 'প্রতিদিন ১–২ ঘণ্টা অনুশীলনের আগ্রহ'],
        career: 'ক্যারিয়ার ও সার্টিফিকেট', careerSub: 'কোর্স শেষে যেসব পদে কাজ করতে পারবেন',
        certTitle: 'ভেরিফাইড সার্টিফিকেট', certTxt: 'সব ক্লাস, অ্যাসাইনমেন্ট ও ফাইনাল প্রজেক্ট শেষ করলে পাবেন অনলাইনে যাচাইযোগ্য সার্টিফিকেট — সিভি আর লিংকডইনে যোগ করতে পারবেন।',
        mentorTitle: 'আপনার মেন্টর', mentorBio: 'ইন্ডাস্ট্রিতে বহু বছরের অভিজ্ঞতাসম্পন্ন মেন্টর। দেশি-বিদেশি ক্লায়েন্টের সাথে কাজ করেছেন এবং হাজারো শিক্ষার্থীকে হাতে-কলমে শিখিয়েছেন।', yrs: '৮+ বছর অভিজ্ঞতা', taught: 'শিক্ষার্থী শিখিয়েছেন',
        rvTitle: 'শিক্ষার্থীদের রিভিউ', rvBased: 'টি রিভিউয়ের ভিত্তিতে',
        rv: [['সাদিয়া রহমান', '২ সপ্তাহ আগে', 'ক্লাসগুলো খুব গোছানো। মেন্টর প্রতিটা বিষয় হাতে-কলমে দেখিয়েছেন, আর সাপোর্ট সেশনে সব প্রশ্নের উত্তর পেয়েছি।'], ['আরিফ হোসেন', '১ মাস আগে', 'কোর্স শেষ হওয়ার আগেই প্রথম ক্লায়েন্ট পেয়েছি। প্রজেক্টগুলো পোর্টফোলিওতে অনেক কাজে লেগেছে।'], ['মিম আক্তার', '২ মাস আগে', 'একদম শূন্য থেকে শুরু করেছিলাম। রেকর্ডিং থাকায় মিস হওয়া ক্লাস পরে দেখে নিতে পেরেছি।']],
        faq: 'কোর্স নিয়ে প্রশ্নোত্তর',
        faqs: c => [['কোর্সটি কত দিনের?', `কোর্সটি ${digits(c.months)} মাসের, মোট ${digits(c.classes)}টি ক্লাস। প্রতি সপ্তাহে নিয়মিত ক্লাসের পাশাপাশি সাপোর্ট সেশন থাকে।`], ['আগে অভিজ্ঞতা না থাকলে পারব?', 'অবশ্যই। কোর্সটি একদম শুরু থেকে সাজানো, তাই নতুনরাও সহজে বুঝতে পারবেন।'], ['ক্লাস মিস হলে কী করব?', 'প্রতিটি ক্লাসের রেকর্ডিং কোর্স প্যানেলে পাবেন, আর সাপোর্ট সেশনে মেন্টরের কাছ থেকে বুঝে নিতে পারবেন।'], ['কিস্তিতে ফি দেওয়া যাবে?', 'হ্যাঁ, দুই কিস্তিতে ফি পরিশোধ করা যায়। বিস্তারিত জানতে হটলাইনে কল করুন।'], ['সার্টিফিকেট কীভাবে পাব?', 'সব শর্ত পূরণ করলে অনলাইনে যাচাইযোগ্য সার্টিফিকেট দেওয়া হয়।']],
        semTitle: 'এই কোর্সের ফ্রি সেমিনার', semName: 'ফ্রি সেমিনার: কোর্সটি কেমন, কাদের জন্য',
        vidTitle: 'সফল শিক্ষার্থীদের ভিডিও রিভিউ', vids: [['সাদিয়া রহমান — কোর্স শেষে প্রথম ক্লায়েন্ট', '২:১৫'], ['আরিফ হোসেন — এখন এজেন্সিতে চাকরি', '৩:৪০'], ['মিম আক্তার — ঘরে বসেই আয়', '৪:০৫']],
        related: 'আরও কিছু কোর্স যা আপনার ভালো লাগবে', notFound: 'কোর্সটি পাওয়া যায়নি', back: 'সকল কোর্সে ফিরে যান',
        enrollSoon: 'অনলাইন পেমেন্ট শীঘ্রই চালু হবে — এখন হটলাইনে কল করে ভর্তি হোন', linkCopied: 'কোর্সের লিংক কপি হয়েছে!',
        wishAdd: 'উইশলিস্টে যোগ হয়েছে ❤', wishRemove: 'উইশলিস্ট থেকে সরানো হয়েছে', free: 'ফ্রি', off: 'ছাড়', best: 'বেস্টসেলার', new: 'নতুন',
    },
    en: {
        home: 'Home', courses: 'All Courses', tabs: ['Overview', 'Curriculum', 'Batches', 'Mentor', 'Reviews', 'FAQ'],
        students: 'students', classes: ' classes', months: 'months', lang: 'Bangla', updated: 'Updated: December 2026', mentorBy: 'Mentor',
        reviews: 'reviews', ratings: 'rating',
        offerEnds: 'Offer ends in', d: 'd', h: 'h', m: 'm', s: 's',
        chooseBatch: 'Choose a batch', online: 'Online', offline: 'Offline', liveClass: 'Live classes', campus: 'Classes on campus',
        enroll: 'Enroll Now', freeEnroll: 'Start for Free', wish: 'Wishlist', share: 'Share', save: 'Save',
        includes: 'This course includes', inc: [' live classes', '-month course', 'Recordings of every class', 'Practical projects', 'Lifetime support', 'Verified certificate'],
        callHelp: 'Questions about enrolling?', learn: 'What you will learn',
        ovTitle: 'Course Overview', ovTag: 'Video intro', ovCap: 'See everything this course covers before you enrol', ovLen: '3:24 min',
        perks: [['fa-tower-broadcast', 'Live Classes', 'Directly with mentors'], ['fa-circle-play', 'Recordings', 'Never miss a class'], ['fa-diagram-project', 'Real Projects', 'For your portfolio'], ['fa-headset', 'Support Sessions', 'Help every day'], ['fa-certificate', 'Certificate', 'Verifiable online'], ['fa-briefcase', 'Job Support', 'CV and interviews']],
        tools: 'Tools you will learn', batchTitle: 'Upcoming Batches', batchSub: 'Seats are limited — enrol early to secure yours',
        start: 'Starts', seats: 'seats left', of: 'seats total', bookSeat: 'Book Your Seat',
        onlineSched: 'Sat, Mon, Wed · 8:30–10:00 PM', offlineSched: 'Fri & Sat · 10:00 AM–1:00 PM',
        onlineDate: '15 December 2026', offlineDate: '20 December 2026',
        selfPaced: 'Learn at your own pace', selfPacedTxt: 'All videos unlock as soon as you enrol — any time, on any device.', anytime: 'Start now', lifetime: 'Lifetime access', startNow: 'Start Now',
        curriculum: 'Course Curriculum', modules: ' modules', expand: 'Expand all', collapse: 'Collapse all', classShort: 'classes',
        freePreview: 'Free preview', locked: 'Locked', videoClass: 'Video class', lockedTitle: 'This class is locked', lockedMsg: 'Enrol in the course to unlock this class and every other video.', freeCount: ' free videos',
        who: 'Who this course is for', whoList: ['Complete beginners who want to start', 'Students and recent graduates', 'Professionals building skills alongside work', 'Anyone aiming for a freelancing career', 'Business owners growing online'],
        req: 'What you need to start', reqList: ['A computer or laptop (or use our campus lab)', 'An internet connection', 'Basic computer knowledge', 'Willingness to practise 1–2 hours a day'],
        career: 'Career & Certificate', careerSub: 'Roles you can work in after this course',
        certTitle: 'Verified Certificate', certTxt: 'Complete all classes, assignments and the final project to receive a certificate that can be verified online — add it to your CV and LinkedIn.',
        mentorTitle: 'Your Mentor', mentorBio: 'A mentor with many years of industry experience who has worked with local and international clients and taught thousands of students hands-on.', yrs: '8+ years experience', taught: 'students taught',
        rvTitle: 'Student Reviews', rvBased: ' reviews',
        rv: [['Sadia Rahman', '2 weeks ago', 'The classes are very well organised. The mentor showed everything hands-on, and I got every question answered in support sessions.'], ['Arif Hossain', '1 month ago', 'I got my first client before the course even ended. The projects were a huge help for my portfolio.'], ['Mim Akter', '2 months ago', 'I started from zero. Thanks to the recordings I could catch up on the classes I missed.']],
        faq: 'Course FAQ',
        faqs: c => [['How long is the course?', `The course runs for ${c.months} months with ${c.classes} classes in total, plus regular support sessions every week.`], ['Can I join without experience?', 'Absolutely. The course starts from the very beginning, so newcomers can follow easily.'], ['What if I miss a class?', 'Every class recording is available in your course panel, and you can go over it with a mentor in a support session.'], ['Can I pay in instalments?', 'Yes, you can pay the fee in two instalments. Call our hotline for details.'], ['How do I get the certificate?', 'Meet all the requirements and you will receive a certificate that can be verified online.']],
        semTitle: 'Free seminar for this course', semName: 'Free Seminar: What This Course Is and Who It Is For',
        vidTitle: 'Successful Student Video Reviews', vids: [['Sadia Rahman — first client after the course', '2:15'], ['Arif Hossain — now working at an agency', '3:40'], ['Mim Akter — earning from home', '4:05']],
        related: 'More courses you may like', notFound: 'Course not found', back: 'Back to all courses',
        enrollSoon: 'Online payment is coming soon — please call our hotline to enrol', linkCopied: 'Course link copied!',
        wishAdd: 'Added to wishlist ❤', wishRemove: 'Removed from wishlist', free: 'FREE', off: 'OFF', best: 'Bestseller', new: 'New',
    },
};

/* =========================================================
   SINGLE COURSE PAGE
   ========================================================= */
/* =========================================================
   HOME — newest courses (same photo cards as the courses page)
   ========================================================= */
/* =========================================================
   HOME — success-story reels: endless carousel with arrows
   ========================================================= */
// Clones go in before the language switcher collects text, so they translate too.
function initReelsClones() {
    const track = document.querySelector('#reels .reels-track');
    if (!track) return;
    const real = [...track.children];
    const mark = el => { el.classList.add('clone'); el.setAttribute('aria-hidden', 'true'); el.tabIndex = -1; return el; };
    real.slice().reverse().forEach(el => track.prepend(mark(el.cloneNode(true))));
    real.forEach(el => track.append(mark(el.cloneNode(true))));
    track.dataset.count = real.length;
}

function initReels() {
    const root = document.getElementById('reels');
    const track = root.querySelector('.reels-track');
    const n = +track.dataset.count;
    let index = n;            // first real card
    let busy = false;

    const step = () => {
        const card = track.children[0];
        return card.getBoundingClientRect().width + parseFloat(getComputedStyle(track).columnGap || 0);
    };
    const place = animate => {
        track.classList.toggle('anim', animate);
        track.style.transform = `translateX(${-index * step()}px)`;
    };
    const go = dir => {
        if (busy) return;
        busy = true;
        index += dir;
        place(true);
    };
    track.addEventListener('transitionend', e => {
        if (e.target !== track) return;
        // jumped into the clones: snap back to the matching real card without animation
        if (index >= 2 * n) index -= n;
        if (index < n) index += n;
        place(false);
        busy = false;
    });

    root.querySelector('.prev').addEventListener('click', () => { go(-1); restart(); });
    root.querySelector('.next').addEventListener('click', () => { go(1); restart(); });

    // swipe on touch screens
    let x0 = null;
    track.addEventListener('pointerdown', e => { if (e.pointerType !== 'mouse') x0 = e.clientX; });
    track.addEventListener('pointerup', e => {
        if (x0 === null) return;
        const dx = e.clientX - x0; x0 = null;
        if (Math.abs(dx) > 40) { go(dx < 0 ? 1 : -1); restart(); }
    });

    // gentle autoplay, paused while the pointer or focus is inside
    let timer = null, paused = false;
    const restart = () => {
        clearInterval(timer);
        timer = setInterval(() => { if (!paused && !document.hidden) go(1); }, 4000);
    };
    root.addEventListener('mouseenter', () => { paused = true; });
    root.addEventListener('mouseleave', () => { paused = false; });
    root.addEventListener('focusin', () => { paused = true; });
    root.addEventListener('focusout', () => { paused = false; });

    window.addEventListener('resize', () => place(false));
    place(false);
    restart();
}

/* Course video previews: a grid of tinted video cards; a click opens the video in a popup player
   (sample clip until the real class videos are added) */
const PREVIEW_VIDEOS = [
    { course: 1,  bn: 'ফেসবুক অ্যাড ক্যাম্পেইন সেটআপ',      en: 'Setting Up a Facebook Ad Campaign' },
    { course: 2,  bn: 'লোগো ডিজাইনের প্রথম ধাপ',            en: 'First Steps in Logo Design' },
    { course: 3,  bn: 'React দিয়ে প্রথম কম্পোনেন্ট',          en: 'Your First React Component' },
    { course: 8,  bn: 'Premiere Pro-তে ভিডিও কাটিং',        en: 'Cutting Video in Premiere Pro' },
    { course: 11, bn: 'AI এজেন্ট কীভাবে কাজ করে',            en: 'How an AI Agent Works' },
    { course: 13, bn: 'Figma-তে প্রথম ওয়্যারফ্রেম',           en: 'Your First Wireframe in Figma' },
    { course: 4,  bn: 'গুগলের প্রথম পাতায় আসার SEO কৌশল',     en: 'SEO Tactics to Reach Google’s First Page' },
    { course: 5,  bn: 'সাইবার সিকিউরিটির মৌলিক ধারণা',        en: 'Cyber Security Fundamentals' },
];

function initCourseVideos() {
    const root = document.getElementById('courseVideos');
    const T = {
        bn: { tag: 'ফ্রি প্রিভিউ', mentor: 'মেন্টর', view: 'কোর্সটি দেখুন', close: 'বন্ধ করুন' },
        en: { tag: 'Free Preview', mentor: 'Mentor', view: 'View Course', close: 'Close' },
    };
    const items = PREVIEW_VIDEOS.map(v => ({ ...v, c: COURSES.find(c => c.id === v.course) })).filter(v => v.c);

    // popup player, created once and shared by every card
    const modal = document.createElement('div');
    modal.className = 'vp-modal';
    modal.setAttribute('data-no-i18n', '');
    modal.innerHTML = `
        <div class="vp-dialog" role="dialog" aria-modal="true">
            <button type="button" class="vp-close"><i class="fa-solid fa-xmark"></i></button>
            <div class="vp-frame"><video controls playsinline preload="none"></video></div>
            <div class="vp-meta"><div><span class="ccat"></span><h3></h3><p></p></div><a class="btn btn-primary"></a></div>
        </div>`;
    document.body.appendChild(modal);
    const mv = modal.querySelector('video');
    const close = () => { modal.classList.remove('open'); mv.pause(); document.body.style.overflow = ''; };
    modal.addEventListener('click', e => { if (e.target === modal || e.target.closest('.vp-close')) close(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && modal.classList.contains('open')) close(); });

    const open = i => {
        const t = T[currentLang], v = items[i], c = v.c, cat = catOf(c.cat);
        modal.querySelector('.vp-close').setAttribute('aria-label', t.close);
        modal.querySelector('.ccat').innerHTML = `<i class="fa-solid ${cat.icon}"></i> ${Lng(cat)}`;
        modal.querySelector('h3').textContent = Lng(v);
        modal.querySelector('p').textContent = `${c.title} · ${t.mentor}: ${Lng(c.mentor)}`;
        const link = modal.querySelector('.vp-meta .btn');
        link.href = `course.html?id=${c.id}`;
        link.innerHTML = `${t.view} <i class="fa-solid fa-arrow-right"></i>`;
        mv.poster = IMG(c.img);
        mv.src = LESSON_VIDEO;
        modal.classList.add('open');
        document.body.style.overflow = 'hidden';
        mv.play().catch(() => {});
    };

    const render = () => {
        const t = T[currentLang];
        root.innerHTML = items.map((v, i) => {
            const c = v.c, cat = catOf(c.cat), m = Lng(c.mentor);
            return `
            <button type="button" class="vp-card vt${i % 4}" data-i="${i}">
                <span class="vp-thumb">
                    <img src="${IMG(c.img)}" alt="" loading="lazy">
                    <span class="vp-tag">${t.tag}</span>
                    <span class="vp-play"><i class="fa-solid fa-play"></i></span>
                </span>
                <b class="vp-title">${Lng(v)}</b>
                <span class="vp-person">
                    <span class="vp-av">${m.charAt(0)}</span>
                    <span><b>${m}</b><small>${Lng(cat)} ${t.mentor}</small></span>
                </span>
            </button>`;
        }).join('');
    };

    root.addEventListener('click', e => {
        const b = e.target.closest('.vp-card'); if (b) open(+b.dataset.i);
    });
    document.addEventListener('langchange', () => { render(); if (modal.classList.contains('open')) close(); });
    render();
}

/* Student reviews (sample text and photos: replace with real student reviews) */
const RV_FACE = id => `https://images.unsplash.com/${id}?w=160&h=160&fit=crop&crop=faces&q=75&auto=format`;
const REVIEWS = [
    { course: 1,  img: 'photo-1690037901153-7fd75205941a', name: { bn: 'আরিফ হোসেন', en: 'Arif Hossain' },
      bn: 'কোর্সের প্রতিটা ক্লাস ছিল একদম হাতে-কলমে। লাইভ ক্লাসে মেন্টর নিজে অ্যাড ক্যাম্পেইন চালিয়ে দেখিয়েছেন। কোর্স শেষে এখন একটা এজেন্সিতে ডিজিটাল মার্কেটার হিসেবে কাজ করছি।',
      en: 'Every class was hands-on. In the live sessions the mentor ran real ad campaigns in front of us. After the course I now work as a digital marketer at an agency.',
      result: { bn: 'এজেন্সিতে চাকরি', en: 'Hired at an agency' } },
    { course: 2,  img: 'photo-1764740146693-4955d02c98f9', name: { bn: 'সুমাইয়া আক্তার', en: 'Sumaiya Akter' },
      bn: 'ডিজাইনের কিছুই জানতাম না। ধাপে ধাপে শিখে এখন Fiverr-এ নিয়মিত লোগো আর ব্র্যান্ডিংয়ের কাজ পাচ্ছি। রেকর্ডেড ক্লাস থাকায় বাসা থেকেও সহজে রিভিশন দিতে পেরেছি।',
      en: 'I knew nothing about design. I learned step by step and now get regular logo and branding orders on Fiverr. The recorded classes made revision at home easy.',
      result: { bn: 'Fiverr-এ নিয়মিত অর্ডার', en: 'Regular Fiverr orders' } },
    { course: 3,  img: 'photo-1694705157545-2890a070e859', name: { bn: 'তানভীর রহমান', en: 'Tanvir Rahman' },
      bn: 'MERN স্ট্যাকের পুরো প্রজেক্ট নিজে বানিয়েছি, তাই ইন্টারভিউতে আত্মবিশ্বাস নিয়ে কথা বলতে পেরেছি। জব প্লেসমেন্ট টিমের সাহায্যে এখন একটা সফটওয়্যার কোম্পানিতে জুনিয়র ডেভেলপার।',
      en: 'I built a full MERN project myself, so I could talk with confidence in interviews. With help from the placement team I am now a junior developer at a software company.',
      result: { bn: 'জুনিয়র ডেভেলপার', en: 'Junior Developer' } },
    { course: 8,  img: 'photo-1559629819-638a8f0a4303', name: { bn: 'রাফসান আহমেদ', en: 'Rafsan Ahmed' },
      bn: 'ইউটিউব চ্যানেলের জন্য ভিডিও এডিটিং শিখতে এসেছিলাম। এখন নিজের চ্যানেলের পাশাপাশি বিদেশি ক্লায়েন্টের ভিডিও এডিট করি। কালার গ্রেডিংয়ের ক্লাসগুলো ছিল অসাধারণ।',
      en: 'I came to learn editing for my YouTube channel. Now I edit for foreign clients as well as my own channel. The colour grading classes were amazing.',
      result: { bn: 'বিদেশি ক্লায়েন্ট', en: 'Foreign clients' } },
    { course: 13, img: 'photo-1706943262459-3ef6ce03305c', name: { bn: 'নাদিয়া ইসলাম', en: 'Nadia Islam' },
      bn: 'Figma-র ক্লাসগুলো খুব গোছানো ছিল। প্রতিটা মডিউল শেষে রিয়েল প্রজেক্ট করতে হতো, সেগুলো দিয়েই পোর্টফোলিও বানিয়েছি। এখন রিমোট UI/UX ডিজাইনার হিসেবে কাজ করছি।',
      en: 'The Figma classes were very well organised. Each module ended with a real project, and those became my portfolio. I now work remotely as a UI/UX designer.',
      result: { bn: 'রিমোট UI/UX ডিজাইনার', en: 'Remote UI/UX Designer' } },
    { course: 11, img: 'photo-1632736849027-25b799ad1527', name: { bn: 'মেহেদী হাসান', en: 'Mehedi Hasan' },
      bn: 'AI এজেন্ট বানানো যে এত সহজভাবে শেখানো যায়, ভাবিনি। নিজের অফিসের রিপোর্টিংয়ের কাজ অটোমেট করে ফেলেছি, এতে প্রতিদিন কয়েক ঘণ্টা সময় বাঁচে।',
      en: 'I never thought building AI agents could be taught so simply. I automated the reporting work at my office and now save hours every day.',
      result: { bn: 'অফিসের কাজ অটোমেট', en: 'Automated office work' } },
    { course: 6,  img: 'photo-1764740128390-4196892b3f61', name: { bn: 'ফারহানা ইয়াসমিন', en: 'Farhana Yasmin' },
      bn: 'ইংরেজিতে কথা বলতে ভয় পেতাম। ছোট ব্যাচে প্রতিদিন প্র্যাকটিস করার সুযোগ পেয়েছি। এখন ক্লায়েন্ট মিটিংয়ে নিশ্চিন্তে ইংরেজিতে কথা বলতে পারি।',
      en: 'I used to be afraid of speaking English. The small batch gave me daily practice. Now I speak English in client meetings without worry.',
      result: { bn: 'আত্মবিশ্বাসী স্পিকার', en: 'Confident speaker' } },
    { course: 9,  img: 'photo-1762709412743-3395ed866302', name: { bn: 'সাকিব মাহমুদ', en: 'Sakib Mahmud' },
      bn: 'পাইথনের বেসিক থেকে Django দিয়ে পুরো ওয়েব অ্যাপ বানানো পর্যন্ত শিখেছি। মেন্টররা ক্লাসের বাইরেও সাপোর্ট দিয়েছেন। প্রথম ফ্রিল্যান্স প্রজেক্টটা কোর্স চলাকালীনই পেয়ে যাই।',
      en: 'I went from Python basics to building a full web app with Django. The mentors supported me outside class too. I landed my first freelance project while the course was still running.',
      result: { bn: 'প্রথম ফ্রিল্যান্স প্রজেক্ট', en: 'First freelance project' } },
];

function initReviews() {
    const root = document.getElementById('srCarousel');
    const T = {
        bn: { prev: 'আগের রিভিউ', next: 'পরের রিভিউ' },
        en: { prev: 'Previous review', next: 'Next review' },
    };
    const items = REVIEWS.map(r => ({ ...r, c: COURSES.find(c => c.id === r.course) })).filter(r => r.c);
    const n = items.length;
    const stars = '<i class="fa-solid fa-star"></i>'.repeat(5);

    const card = (r, clone) => `
        <article class="sr-card"${clone ? ' aria-hidden="true"' : ''}>
            <div class="sr-card-top">
                <span class="sr-quote"><i class="fa-solid fa-quote-left"></i></span>
                <span class="stars" aria-label="5/5">${stars}</span>
            </div>
            <p class="sr-text">${Lng(r)}</p>
            <div class="sr-person">
                <span class="sr-avatar"><img src="${RV_FACE(r.img)}" alt="${Lng(r.name)}" loading="lazy"></span>
                <div>
                    <b>${Lng(r.name)}</b>
                    <span class="sr-role">${Lng(r.result)}</span>
                    <span class="sr-course">${r.c.title}</span>
                </div>
            </div>
        </article>`;

    let index = n, busy = false, track;
    const step = () => {
        const first = track.children[0];
        return first.getBoundingClientRect().width + parseFloat(getComputedStyle(track).columnGap || 0);
    };
    const place = animate => {
        track.classList.toggle('anim', animate);
        track.style.transform = `translateX(${-index * step()}px)`;
    };
    const go = to => { if (busy) return; busy = true; index = to; place(true); };

    const render = () => {
        const t = T[currentLang];
        root.innerHTML = `
            <button type="button" class="sr-arrow prev" aria-label="${t.prev}"><i class="fa-solid fa-arrow-left"></i></button>
            <div class="sr-viewport"><div class="sr-track">
                ${items.map(r => card(r, true)).join('')}${items.map(r => card(r, false)).join('')}${items.map(r => card(r, true)).join('')}
            </div></div>
            <button type="button" class="sr-arrow next" aria-label="${t.next}"><i class="fa-solid fa-arrow-right"></i></button>`;
        track = root.querySelector('.sr-track');
        busy = false;
        track.addEventListener('transitionend', e => {
            if (e.target !== track) return;
            if (index >= 2 * n) index -= n;
            if (index < n) index += n;
            place(false);
            busy = false;
        });
        place(false);
    };

    root.addEventListener('click', e => {
        if (e.target.closest('.sr-arrow.prev')) { go(index - 1); restart(); }
        else if (e.target.closest('.sr-arrow.next')) { go(index + 1); restart(); }
    });

    // swipe on touch screens
    let x0 = null;
    root.addEventListener('pointerdown', e => { if (e.pointerType !== 'mouse' && e.target.closest('.sr-track')) x0 = e.clientX; });
    root.addEventListener('pointerup', e => {
        if (x0 === null) return;
        const dx = e.clientX - x0; x0 = null;
        if (Math.abs(dx) > 40) { go(index + (dx < 0 ? 1 : -1)); restart(); }
    });

    // autoplay, paused while the pointer or focus is inside
    let timer = null, paused = false;
    const restart = () => {
        clearInterval(timer);
        timer = setInterval(() => { if (!paused && !document.hidden) go(index + 1); }, 5000);
    };
    root.addEventListener('mouseenter', () => { paused = true; });
    root.addEventListener('mouseleave', () => { paused = false; });
    root.addEventListener('focusin', () => { paused = true; });
    root.addEventListener('focusout', () => { paused = false; });

    window.addEventListener('resize', () => place(false));
    document.addEventListener('langchange', render);
    render();
    restart();
}

/* Free seminars (sample schedule: replace with the real seminar dates) */
const SEMINARS = [
    { course: 2,  venue: 'off', at: '2026-12-12T16:00', seats: 40,  left: 8,
      bn: 'গ্রাফিক ডিজাইনে ক্যারিয়ার: শুরু থেকে আয় পর্যন্ত', en: 'A Career in Graphic Design: From Start to Earning' },
    { course: 3,  venue: 'on',  at: '2026-12-14T20:00', seats: 100, left: 23,
      bn: 'ওয়েব ডেভেলপমেন্ট শুরু করবেন যেভাবে', en: 'How to Get Started with Web Development' },
    { course: 1,  venue: 'on',  at: '2026-12-17T19:30', seats: 100, left: 41,
      bn: 'ডিজিটাল মার্কেটিংয়ে আয়ের ৫টি পথ', en: '5 Ways to Earn with Digital Marketing' },
    { course: 8,  venue: 'off', at: '2026-12-19T15:00', seats: 40,  left: 12,
      bn: 'ভিডিও এডিটিং দিয়ে ফ্রিল্যান্সিং', en: 'Freelancing with Video Editing' },
    { course: 11, venue: 'on',  at: '2026-12-21T20:30', seats: 100, left: 37,
      bn: 'AI দিয়ে প্রতিদিনের কাজ অটোমেট করুন', en: 'Automate Everyday Work with AI' },
    { course: 6,  venue: 'off', at: '2026-12-24T18:00', seats: 40,  left: 15,
      bn: 'স্পোকেন ইংলিশ: জড়তা কাটানোর কৌশল', en: 'Spoken English: Beat the Hesitation' },
];
const SEMINARS_RECORDED = [
    { course: 13, len: '58:20', bn: 'UI/UX ডিজাইনারের এক দিনের কাজ', en: 'A Day in the Life of a UI/UX Designer' },
    { course: 9,  len: '1:04:10', bn: 'পাইথন দিয়ে প্রোগ্রামিং শুরু', en: 'Starting Programming with Python' },
    { course: 5,  len: '49:45', bn: 'সাইবার সিকিউরিটিতে ক্যারিয়ার', en: 'A Career in Cyber Security' },
];

/* seminar card (home page list and the course page sidebar) */
const SM = (() => {
    const T = {
        bn: { free: 'ফ্রি', on: 'অনলাইন লাইভ', off: 'অফলাইন ক্যাম্পাস', mentor: 'মেন্টর', left: 'শুরু হতে বাকি',
              d: 'দিন', h: 'ঘণ্টা', m: 'মিনিট', seatsLeft: n => `${fmtNum(n)}টি আসন বাকি`, of: n => `${fmtNum(n)} আসনের মধ্যে`,
              reg: 'ফ্রি রেজিস্ট্রেশন করুন', watch: 'রেকর্ডিং দেখুন', started: 'সেমিনার চলছে / শেষ',
              months: ['জানুয়ারি','ফেব্রুয়ারি','মার্চ','এপ্রিল','মে','জুন','জুলাই','আগস্ট','সেপ্টেম্বর','অক্টোবর','নভেম্বর','ডিসেম্বর'],
              days: ['রবিবার','সোমবার','মঙ্গলবার','বুধবার','বৃহস্পতিবার','শুক্রবার','শনিবার'] },
        en: { free: 'FREE', on: 'Online Live', off: 'Offline Campus', mentor: 'Mentor', left: 'Starts in',
              d: 'Days', h: 'Hrs', m: 'Min', seatsLeft: n => `${n} seats left`, of: n => `of ${n} seats`,
              reg: 'Register Free', watch: 'Watch Recording', started: 'Live now / ended',
              months: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
              days: ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'] },
    };
    const pad = n => digits(String(n).padStart(2, '0'));
    const clock = d => {
        let h = d.getHours(), m = d.getMinutes();
        if (currentLang === 'en') return `${(h % 12) || 12}:${String(m).padStart(2, '0')} ${h < 12 ? 'AM' : 'PM'}`;
        const part = h < 12 ? 'সকাল' : h < 15 ? 'দুপুর' : h < 17 ? 'বিকাল' : h < 19 ? 'সন্ধ্যা' : 'রাত';
        return `${part} ${digits((h % 12) || 12)}:${pad(m)}`;
    };
    const timer = at => {
        const t = T[currentLang], ms = new Date(at) - Date.now();
        if (ms <= 0) return `<span class="sm-done">${t.started}</span>`;
        const d = Math.floor(ms / 864e5), h = Math.floor(ms / 36e5) % 24, m = Math.floor(ms / 6e4) % 60;
        return `<span><b>${pad(d)}</b><small>${t.d}</small></span><span><b>${pad(h)}</b><small>${t.h}</small></span><span><b>${pad(m)}</b><small>${t.m}</small></span>`;
    };
    const head = c => {
        const cat = catOf(c.cat);
        return `<span class="ccat"><i class="fa-solid ${cat.icon}"></i> ${Lng(cat)}</span>`;
    };
    const mentor = c => `<div class="sm-mentor"><span class="av">${Lng(c.mentor).charAt(0)}</span><span>${Lng(c.mentor)}<small>${T[currentLang].mentor}</small></span></div>`;
    
    const upcoming = s => {
        const t = T[currentLang], c = COURSES.find(x => x.id === s.course), d = new Date(s.at);
        const taken = Math.round((1 - s.left / s.seats) * 100);
        return `
        <article class="sm-card">
            <div class="sm-media">
                <img src="${IMG(c.img)}" alt="" loading="lazy">
                <span class="sm-free">${t.free}</span>
                <span class="sm-venue ${s.venue}"><i class="fa-solid ${s.venue === 'on' ? 'fa-circle' : 'fa-location-dot'}"></i> ${t[s.venue]}</span>
                <span class="sm-date"><b>${digits(d.getDate())}</b><small>${t.months[d.getMonth()]}</small></span>
            </div>
            <div class="sm-body">
                ${head(c)}
                <h3>${Lng(s)}</h3>
                <div class="sm-meta">
                    <span><i class="fa-regular fa-calendar"></i>${t.days[d.getDay()]}</span>
                    <span><i class="fa-regular fa-clock"></i>${clock(d)}</span>
                </div>
                ${mentor(c)}
                <div class="sm-count"><span><i class="fa-solid fa-stopwatch"></i>${t.left}</span><div class="sm-timer" data-at="${s.at}">${timer(s.at)}</div></div>
                <div class="sm-seats">
                    <div class="sm-seats-top"><b>${t.seatsLeft(s.left)}</b><span>${t.of(s.seats)}</span></div>
                    <div class="sm-bar"><span style="width:${taken}%"></span></div>
                </div>
                <a href="#" class="btn btn-accent">${t.reg} <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </article>`;
    };
    return { T, pad, clock, timer, head, mentor, upcoming };
})();

/* this course's next free seminar; a course with none on the list gets a sample one */
function courseSeminar(c) {
    const s = SEMINARS.find(x => x.course === c.id);
    if (s && new Date(s.at) > Date.now()) return s;
    const d = new Date(); d.setDate(d.getDate() + 3 + c.id % 5); d.setHours(19, 0, 0, 0);
    const pad2 = n => String(n).padStart(2, '0');
    return { course: c.id, venue: c.id % 2 ? 'on' : 'off', seats: 100, left: 20 + c.id % 30,
             at: `${d.getFullYear()}-${pad2(d.getMonth() + 1)}-${pad2(d.getDate())}T19:00`,
             bn: CUI.bn.semName, en: CUI.en.semName };
}

function initSeminars() {
    const { T, timer, head, mentor, upcoming } = SM;
    const grid = document.getElementById('smGrid');
    const tabs = document.getElementById('smTabs');
    const recorded = s => {
        const t = T[currentLang], c = COURSES.find(x => x.id === s.course);
        return `
        <article class="sm-card">
            <a href="course.html?id=${c.id}" class="sm-media">
                <img src="${IMG(c.img)}" alt="" loading="lazy">
                <span class="sm-free">${t.free}</span>
                <span class="sm-play"><i class="fa-solid fa-play"></i></span>
                <span class="sm-len">${digits(s.len)}</span>
            </a>
            <div class="sm-body">
                ${head(c)}
                <h3>${Lng(s)}</h3>
                ${mentor(c)}
                <a href="course.html?id=${c.id}" class="btn btn-primary">${t.watch} <i class="fa-solid fa-circle-play"></i></a>
            </div>
        </article>`;
    };

    let current = 'upcoming';
    const render = () => {
        grid.innerHTML = current === 'upcoming'
            ? SEMINARS.filter(s => COURSES.some(c => c.id === s.course)).map(upcoming).join('')
            : SEMINARS_RECORDED.filter(s => COURSES.some(c => c.id === s.course)).map(recorded).join('');
        grid.classList.remove('nc-fade'); void grid.offsetWidth; grid.classList.add('nc-fade');
    };
    tabs.addEventListener('click', e => {
        const b = e.target.closest('.sm-tab'); if (!b || b.dataset.t === current) return;
        current = b.dataset.t;
        tabs.querySelectorAll('.sm-tab').forEach(x => { x.classList.toggle('active', x === b); x.setAttribute('aria-selected', x === b); });
        render();
    });
    // keep the countdowns ticking
    setInterval(() => grid.querySelectorAll('.sm-timer').forEach(el => { el.innerHTML = timer(el.dataset.at); }), 30000);
    document.addEventListener('langchange', render);
    render();
}

function initNewCourses() {
    const grid = document.getElementById('newCourses');
    const byNewest = [...COURSES].sort((a, b) => b.added - a.added);
    // "all" = the 9 newest; the other tabs show every course of that kind, newest first
    const FILTERS = {
        all: () => true,
        it: c => c.cat === 'it',
        marketing: c => c.cat === 'marketing',
        design: c => c.cat === 'design',
        wordpress: c => /wordpress/i.test(c.title),
        ai: c => c.cat === 'ai',
    };
    let current = 'all';
    const render = () => {
        const list = byNewest.filter(FILTERS[current]);
        grid.innerHTML = (current === 'all' ? list.slice(0, 9) : list).map(courseCard).join('');
        grid.classList.remove('nc-fade'); void grid.offsetWidth; grid.classList.add('nc-fade');
    };

    const tabs = document.getElementById('ncTabs');
    if (tabs) tabs.addEventListener('click', e => {
        const b = e.target.closest('.nc-tab'); if (!b || b.dataset.f === current) return;
        current = b.dataset.f;
        tabs.querySelectorAll('.nc-tab').forEach(t => {
            const on = t === b;
            t.classList.toggle('active', on);
            t.setAttribute('aria-selected', on);
        });
        render();
    });

    grid.addEventListener('click', e => {
        const btn = e.target.closest('.wish'); if (!btn) return;
        const set = wishSet(), id = +btn.dataset.id;
        set.has(id) ? set.delete(id) : set.add(id);
        localStorage.setItem('pp-wish', JSON.stringify([...set]));
        const on = set.has(id);
        btn.classList.toggle('on', on);
        btn.querySelector('i').className = (on ? 'fa-solid' : 'fa-regular') + ' fa-heart';
    });
    document.addEventListener('langchange', render);
    render();
}

function initCoursePage() {
    const root = document.getElementById('coursePage');
    const id = +new URLSearchParams(location.search).get('id') || COURSES[0].id;
    const c = COURSES.find(x => x.id === id);
    const OFFER_END = new Date('2026-12-31T23:59:59+06:00');
    let batch = 'online', timer;

    if (!c) {
        const showMissing = () => {
            const u = CUI[currentLang];
            root.innerHTML = `<section class="sec"><div class="wrap"><div class="empty"><div class="empty-ico"><i class="fa-solid fa-circle-question"></i></div>
                <h3>${u.notFound}</h3><p></p><a href="courses.html" class="btn btn-primary">${u.back}</a></div></div></section>`;
        };
        document.addEventListener('langchange', showMissing);
        showMissing();
        return;
    }
    const det = CDETAIL[c.cat];
    const selfPaced = c.type === 'video' || c.type === 'free';
    const isFree = c.price === 0;
    // offline batch costs a little more (campus facilities)
    const priceFor = b => b === 'offline' ? { price: c.price + 1000, old: c.old + 1000 } : { price: c.price, old: c.old };

    function render() {
        const u = CUI[currentLang];
        const cat = catOf(c.cat), type = typeOf(c.type);
        const p = priceFor(selfPaced ? 'online' : batch);
        const disc = isFree ? 0 : Math.round((1 - p.price / p.old) * 100);
        const mentor = Lng(c.mentor);
        const per = Math.floor(c.classes / det.modules.length);
        const wished = wishSet().has(c.id);
        document.title = `${c.title} | ${currentLang === 'bn' ? 'প্রযুক্তির পাঠশালা' : 'Projuktir Pathshala'}`;

        const priceBlock = isFree
            ? `<b class="free-txt">${u.free}</b>`
            : `<b>${money(p.price)}</b>${p.old > p.price ? `<del>${money(p.old)}</del><span class="ec-save">${u.save} ${money(p.old - p.price)}</span>` : ''}`;

        // rating distribution derived from the average
        const five = Math.min(95, Math.round((c.rating - 4) * 100 * .85));
        const dist = [five, 100 - five - 6, 4, 1, 1].map(v => Math.max(0, v));

        const related = COURSES.filter(x => x.id !== c.id && x.cat === c.cat)
            .concat(COURSES.filter(x => x.id !== c.id && x.cat !== c.cat).sort((a, b) => b.students - a.students))
            .slice(0, 3);

        root.innerHTML = `
        <section class="cp-hero">
            <div class="wrap">
                <div class="cp-hero-text">
                    <nav class="crumbs"><a href="index.html"><i class="fa-solid fa-house"></i> ${u.home}</a><i class="fa-solid fa-chevron-right"></i><a href="courses.html">${u.courses}</a><i class="fa-solid fa-chevron-right"></i><span>${Lng(cat)}</span></nav>
                    <div class="cp-tags">
                        <span class="ctype ${c.type}">${c.type === 'live' ? '' : `<i class="fa-solid ${type.icon}"></i>`}${Lng(type)}</span>
                        ${c.flag ? `<span class="cflag ${c.flag}">${c.flag === 'new' ? '✦ ' + u.new : '★ ' + u.best}</span>` : ''}
                        <span><i class="fa-solid ${cat.icon}"></i> ${Lng(cat)}</span>
                    </div>
                    <h1>${c.title}</h1>
                    <p class="cp-lead">${Lng(det.desc)}</p>
                    <div class="cp-stats">
                        <span><b>${c.rating.toFixed(1)}</b><span class="stars">${starsHTML(c.rating)}</span>(${fmtNum(c.reviews)} ${u.reviews})</span>
                        <span><i class="fa-solid fa-user-group"></i>${fmtNum(c.students)} ${u.students}</span>
                        <span><i class="fa-solid fa-video"></i>${fmtNum(c.classes)}${u.classes}</span>
                        <span><i class="fa-regular fa-calendar"></i>${fmtNum(c.months)} ${u.months}</span>
                        <span><i class="fa-solid fa-language"></i>${u.lang}</span>
                        <span><i class="fa-solid fa-rotate"></i>${u.updated}</span>
                    </div>
                    <div class="cp-mentor-mini"><span class="av">${mentor.charAt(0)}</span><div><small>${u.mentorBy}</small><b>${mentor}</b></div></div>
                </div>
            </div>
        </section>

        <div class="wrap cp-layout">
            <div class="cp-main">
                <nav class="cp-tabs" id="cpTabs">
                    ${['overview', 'curriculum', 'batches', 'mentor', 'reviews', 'faq'].map((k, i) => `<a href="#${k}" class="${i === 0 ? 'active' : ''}">${u.tabs[i]}</a>`).join('')}
                </nav>

                <section class="cp-block" id="overview">
                    <h2><i class="fa-solid fa-circle-play"></i>${u.ovTitle}</h2>
                    <div class="cv-player cp-ov-player">
                        <video src="${LESSON_VIDEO}" poster="${IMG(c.img)}" controls playsinline preload="none"></video>
                        <button type="button" class="cv-cover" aria-label="${u.ovTitle}">
                            <img src="${IMG(c.img)}" alt="">
                            <span class="cv-tag"><i class="fa-solid fa-circle-play"></i> ${u.ovTag}</span>
                            <span class="cv-play"><i class="fa-solid fa-play"></i></span>
                            <span class="cp-ov-cap"><b>${c.title}</b><small>${u.ovCap}</small></span>
                            <span class="cp-ov-len"><i class="fa-regular fa-clock"></i> ${u.ovLen}</span>
                        </button>
                    </div>
                    <h2 class="cp-learn-h"><i class="fa-solid fa-lightbulb"></i>${u.learn}</h2>
                    <ul class="learn-grid">${Lng(det.learn).map(x => `<li><i class="fa-solid fa-circle-check"></i>${x}</li>`).join('')}</ul>
                    <div class="inc-grid">
                        ${u.perks.map(([ic, b, s], i) => `<div class="inc-item"><span class="ico ${['ico-red', 'ico-blue', 'ico-sky', 'ico-dark', 'ico-blue', 'ico-red'][i]}"><i class="fa-solid ${ic}"></i></span><div><b>${b}</b><small>${s}</small></div></div>`).join('')}
                    </div>
                    <p class="tools-title">${u.tools}</p>
                    <div class="tools">${det.tools.map(toolChip).join('')}</div>
                </section>

                <section class="cp-block" id="curriculum">
                    <h2><i class="fa-solid fa-list-ol"></i>${u.curriculum}</h2>
                    <div class="cur-head"><span>${fmtNum(det.modules.length)}${u.modules} · ${fmtNum(c.classes)}${u.classes} · <b class="free-count"><i class="fa-solid fa-circle-play"></i> ${fmtNum(FREE_LESSONS)}${u.freeCount}</b></span><button class="link-btn" id="modToggle">${u.expand}</button></div>
                    ${(() => { let k = 0; return det.modules.map(([title, topics], i) => `
                    <div class="module ${i === 0 ? 'open' : ''}">
                        <button class="mod-q"><span class="mod-n">${digits(String(i + 1).padStart(2, '0'))}</span><span class="mod-t"><b>${title}</b><small>${fmtNum(i === det.modules.length - 1 ? c.classes - per * (det.modules.length - 1) : per)} ${u.classShort}</small></span><i class="fa-solid fa-chevron-down"></i></button>
                        <div class="mod-a"><div class="lessons">${topics.map((tp, t) => {
                            const free = k++ < FREE_LESSONS;
                            return `
                            <div class="lesson ${free ? 'free' : 'locked'}">
                                <button class="lesson-q" aria-expanded="false">
                                    <span class="lesson-ico"><i class="fa-solid ${free ? 'fa-play' : 'fa-lock'}"></i></span>
                                    <span class="lesson-t"><b>${tp}</b><small>${u.classShort} ${digits(i + 1)}.${digits(t + 1)} · ${u.videoClass}</small></span>
                                    ${free ? `<span class="lesson-tag">${u.freePreview}</span>` : `<span class="lesson-tag lock">${u.locked}</span>`}
                                    <i class="fa-solid fa-chevron-down lesson-arrow"></i>
                                </button>
                                <div class="lesson-a">${free
                                    ? `<div class="lesson-video"><video controls preload="none" playsinline poster="${IMG(c.img)}" src="${LESSON_VIDEO}"></video></div>`
                                    : `<div class="lesson-lock"><i class="fa-solid fa-lock"></i><div><b>${u.lockedTitle}</b><p>${u.lockedMsg}</p></div><button class="btn btn-accent js-enroll">${u.enroll}</button></div>`}
                                </div>
                            </div>`; }).join('')}</div></div>
                    </div>`).join(''); })()}
                </section>

                <section class="cp-block" id="batches">
                    <h2><i class="fa-solid fa-calendar-check"></i>${u.batchTitle}</h2>
                    <p class="cp-sub">${selfPaced ? u.selfPacedTxt : u.batchSub}</p>
                    ${selfPaced ? `
                    <div class="batch-grid"><div class="batch">
                        <span class="ctype ${c.type}"><i class="fa-solid ${type.icon}"></i>${Lng(type)}</span>
                        <h3>${u.selfPaced}</h3>
                        <ul><li><i class="fa-solid fa-play"></i>${u.anytime}</li><li><i class="fa-solid fa-infinity"></i>${u.lifetime}</li><li><i class="fa-solid fa-tag"></i><b>${isFree ? u.free : money(c.price)}</b></li></ul>
                        <button class="btn btn-accent js-enroll">${u.startNow}</button>
                    </div></div>` : `
                    <div class="batch-grid">
                        ${[['online', 'live', u.onlineDate, u.onlineSched, 8, 40], ['offline', 'offline', u.offlineDate, u.offlineSched, 5, 25]].map(([k, ty, date, sched, left, total]) => `
                        <div class="batch">
                            <span class="ctype ${ty}">${ty === 'live' ? '' : '<i class="fa-solid fa-school"></i>'}${k === 'online' ? u.online : u.offline}</span>
                            <h3>${k === 'online' ? u.liveClass : u.campus}</h3>
                            <ul>
                                <li><i class="fa-regular fa-calendar"></i>${u.start}: <b>${date}</b></li>
                                <li><i class="fa-regular fa-clock"></i>${sched}</li>
                                <li><i class="fa-solid fa-tag"></i><b>${money(priceFor(k).price)}</b></li>
                            </ul>
                            <div class="seats"><span><b>${fmtNum(left)}</b> ${u.seats}</span><span>${fmtNum(total)} ${u.of}</span></div>
                            <div class="seat-bar"><span style="width:${100 - left / total * 100}%"></span></div>
                            <button class="btn ${k === 'online' ? 'btn-accent' : 'btn-primary'} js-book" data-batch="${k}">${u.bookSeat}</button>
                        </div>`).join('')}
                    </div>`}
                </section>

                <section class="cp-block">
                    <div class="two-col">
                        <div><h3><i class="fa-solid fa-users" style="color:var(--blue)"></i> ${u.who}</h3><ul class="dot-list">${u.whoList.map(x => `<li>${x}</li>`).join('')}</ul></div>
                        <div><h3><i class="fa-solid fa-laptop" style="color:var(--red)"></i> ${u.req}</h3><ul class="dot-list">${u.reqList.map(x => `<li>${x}</li>`).join('')}</ul></div>
                    </div>
                </section>

                <section class="cp-block" id="mentor">
                    <h2><i class="fa-solid fa-chalkboard-user"></i>${u.mentorTitle}</h2>
                    <div class="mentor-row">
                        <div class="avatar a1">${mentor.charAt(0)}</div>
                        <div>
                            <h3>${mentor}</h3>
                            <span class="role">${Lng(cat)}</span>
                            <p>${u.mentorBio}</p>
                            <div class="mentor-stats"><span><i class="fa-solid fa-star"></i>${c.rating.toFixed(1)} ${u.ratings}</span><span><i class="fa-solid fa-user-graduate" style="color:var(--blue)"></i>${fmtNum(c.students * 2)}+ ${u.taught}</span><span><i class="fa-solid fa-award" style="color:var(--red)"></i>${u.yrs}</span></div>
                        </div>
                    </div>
                </section>

                <section class="cp-block">
                    <h2><i class="fa-solid fa-briefcase"></i>${u.career}</h2>
                    <p class="cp-sub">${u.careerSub}</p>
                    <div class="roles">${Lng(det.roles).map(r => `<span><i class="fa-solid fa-user-tie"></i>${r}</span>`).join('')}</div>
                    <div class="cert-box">
                        <div class="cert-paper"><div><img src="images/logo.png" alt=""><b>CERTIFICATE</b><small>${c.title}</small></div></div>
                        <div><h3>${u.certTitle}</h3><p>${u.certTxt}</p></div>
                    </div>
                </section>

                <section class="cp-block" id="reviews">
                    <h2><i class="fa-solid fa-star"></i>${u.rvTitle}</h2>
                    <div class="rv-summary">
                        <div class="rv-score"><b>${c.rating.toFixed(1)}</b><span class="stars">${starsHTML(c.rating)}</span><small>${fmtNum(c.reviews)}${u.rvBased}</small></div>
                        <ul class="rv-bars">${dist.map((v, i) => `<li><span>${digits(5 - i)} <i class="fa-solid fa-star"></i></span><span class="bar"><span style="width:${v}%"></span></span><span>${digits(v)}%</span></li>`).join('')}</ul>
                    </div>
                    <div class="rv-list">
                        ${u.rv.map(([n, when, txt], i) => `<div class="rv"><div class="rv-top"><span class="av ${['a2', 'a1', 'a4'][i]}">${n.charAt(0)}</span><div><b>${n}</b><small>${when}</small></div></div><span class="stars">${starsHTML(5)}</span><p>${txt}</p></div>`).join('')}
                    </div>
                </section>

                <section class="cp-block" id="faq">
                    <h2><i class="fa-solid fa-circle-question"></i>${u.faq}</h2>
                    <div class="faq">${u.faqs(c).map(([q, a], i) => `<div class="faq-item ${i === 0 ? 'open' : ''}"><button class="faq-q">${q}<i class="fa-solid fa-plus"></i></button><div class="faq-a"><p>${a}</p></div></div>`).join('')}</div>
                </section>
            </div>

            <aside class="cp-aside">
                <div class="cp-side-a">
                <div class="enroll-card">
                    <div class="ec-media">
                        <img src="${IMG(c.img)}" alt="${c.title}">
                        ${disc ? `<span class="cdisc">${fmtNum(disc)}% ${u.off}</span>` : ''}
                    </div>
                    <div class="ec-body">
                        <div class="ec-price">${priceBlock}</div>
                        ${isFree ? '' : `<div class="ec-timer"><i class="fa-solid fa-stopwatch"></i>${u.offerEnds}<div class="tm" id="ecTimer"></div></div>`}
                        ${selfPaced ? '' : `
                        <p class="ec-label">${u.chooseBatch}</p>
                        <div class="batch-pick">
                            <button data-batch="online" class="${batch === 'online' ? 'active' : ''}"><b>${u.online}</b><small>${u.onlineDate}</small></button>
                            <button data-batch="offline" class="${batch === 'offline' ? 'active' : ''}"><b>${u.offline}</b><small>${u.offlineDate}</small></button>
                        </div>`}
                        <div class="ec-actions">
                            <button class="btn btn-accent js-enroll"><i class="fa-solid fa-bolt"></i> ${isFree ? u.freeEnroll : u.enroll}</button>
                            <div class="ec-row">
                                <button class="btn btn-outline js-wish ${wished ? 'on' : ''}"><i class="${wished ? 'fa-solid' : 'fa-regular'} fa-heart"></i> ${u.wish}</button>
                                <button class="btn btn-outline js-share"><i class="fa-solid fa-share-nodes"></i> ${u.share}</button>
                            </div>
                        </div>
                        <div class="ec-includes">
                            <p class="ec-label">${u.includes}</p>
                            <ul>
                                <li><i class="fa-solid fa-video"></i>${fmtNum(c.classes)}${u.inc[0]}</li>
                                <li><i class="fa-regular fa-calendar"></i>${fmtNum(c.months)}${u.inc[1]}</li>
                                ${u.inc.slice(2).map((x, i) => `<li><i class="fa-solid ${['fa-circle-play', 'fa-diagram-project', 'fa-headset', 'fa-certificate'][i]}"></i>${x}</li>`).join('')}
                            </ul>
                        </div>
                        <div class="ec-call"><i class="fa-solid fa-phone"></i><div><small>${u.callHelp}</small><a href="tel:+8801733662435">${digits('01733-662435')}</a></div></div>
                    </div>
                </div>
                </div>
                <div class="cp-side-b">
                    <p class="side-label"><i class="fa-solid fa-chalkboard-user"></i>${u.semTitle}</p>
                    ${SM.upcoming(courseSeminar(c))}
                    <p class="side-label"><i class="fa-solid fa-user-graduate"></i>${u.vidTitle}</p>
                    <div class="side-vids">${['images/stories/first-dollar.jpg', 'images/stories/marketing-agency.jpg', 'images/stories/homemaker-freelancer.jpg'].map((img, i) => `
                        <div class="cv-player side-vid">
                            <video src="${LESSON_VIDEO}" poster="${img}" controls playsinline preload="none"></video>
                            <button type="button" class="cv-cover" aria-label="${u.vids[i][0]}">
                                <img src="${img}" alt="" loading="lazy">
                                <span class="cv-play"><i class="fa-solid fa-play"></i></span>
                                <span class="side-vid-cap"><b>${u.vids[i][0]}</b><small><i class="fa-regular fa-clock"></i> ${u.vids[i][1]}</small></span>
                            </button>
                        </div>`).join('')}</div>
                </div>
            </aside>
        </div>

        <section class="related">
            <div class="wrap">
                <h2>${u.related}</h2>
                <div class="course-grid">${related.map(courseCard).join('')}</div>
            </div>
        </section>

        <div class="m-enroll">
            <div class="cprice">${isFree ? `<b class="free-txt">${u.free}</b>` : `${p.old > p.price ? `<del>${money(p.old)}</del>` : ''}<b>${money(p.price)}</b>`}</div>
            <button class="btn btn-accent js-enroll">${isFree ? u.freeEnroll : u.enroll}</button>
        </div>`;

        wire();
    }

    /* ----- behaviour for the freshly rendered page ----- */
    function wire() {
        const u = CUI[currentLang];

        // countdown to the end of the offer
        clearInterval(timer);
        const tm = document.getElementById('ecTimer');
        const tick = () => {
            if (!tm) return;
            let diff = Math.max(0, OFFER_END - Date.now()) / 1000;
            const d = Math.floor(diff / 86400); diff -= d * 86400;
            const h = Math.floor(diff / 3600); diff -= h * 3600;
            const m = Math.floor(diff / 60), s = Math.floor(diff - m * 60);
            tm.innerHTML = [[d, u.d], [h, u.h], [m, u.m], [s, u.s]].map(([v, l]) => `<span title="${l}">${digits(String(v).padStart(2, '0'))}${currentLang === 'en' ? l : ''}</span>`).join('');
        };
        const smT = root.querySelector('.cp-side-b .sm-timer');
        const smTick = () => { if (smT) smT.innerHTML = SM.timer(smT.dataset.at); };
        tick(); smTick(); timer = setInterval(() => { tick(); if (new Date().getSeconds() === 0) smTick(); }, 1000);

        // sticky enroll card: on short screens it scrolls until its bottom shows, then sticks
        const card = root.querySelector('.cp-side-a .enroll-card');
        const fitCard = () => { if (card) card.style.top = Math.min(92, window.innerHeight - card.offsetHeight - 16) + 'px'; };
        fitCard();
        if (!window.ppFitCard) window.addEventListener('resize', () => window.ppFitCard());
        window.ppFitCard = fitCard;

        // batch choice changes the price
        root.querySelectorAll('.batch-pick button').forEach(b => b.addEventListener('click', () => { batch = b.dataset.batch; keepScroll(render); }));
        root.querySelectorAll('.js-book').forEach(b => b.addEventListener('click', () => {
            batch = b.dataset.batch; keepScroll(render);
            showToast(u.enrollSoon);
        }));
        root.querySelectorAll('.js-enroll').forEach(b => b.addEventListener('click', () => showToast(u.enrollSoon)));
        root.querySelectorAll('.cv-player').forEach(pl => {
            const v = pl.querySelector('video');
            pl.querySelector('.cv-cover').addEventListener('click', () => v.play());
            v.addEventListener('play', () => {
                pl.classList.add('playing');
                root.querySelectorAll('video').forEach(o => { if (o !== v) o.pause(); });
            });
        });

        // wishlist (enroll card + related cards) and share
        const toggleWish = (cid, btn, withLabel) => {
            const set = wishSet(); const on = !set.has(cid);
            on ? set.add(cid) : set.delete(cid);
            localStorage.setItem('pp-wish', JSON.stringify([...set]));
            btn.classList.toggle('on', on);
            btn.querySelector('i').className = (on ? 'fa-solid' : 'fa-regular') + ' fa-heart';
            showToast(on ? u.wishAdd : u.wishRemove);
        };
        const w = root.querySelector('.js-wish');
        w.addEventListener('click', () => toggleWish(c.id, w));
        root.querySelectorAll('.related .wish').forEach(btn => btn.addEventListener('click', () => toggleWish(+btn.dataset.id, btn)));
        root.querySelector('.js-share').addEventListener('click', async () => {
            if (navigator.share) { try { await navigator.share({ title: c.title, url: location.href }); return; } catch (e) { /* cancelled */ } }
            navigator.clipboard?.writeText(location.href).catch(() => {});
            showToast(u.linkCopied);
        });

        // curriculum accordion
        const mods = [...root.querySelectorAll('.module')];
        const setMod = m => { const a = m.querySelector('.mod-a'); a.style.maxHeight = m.classList.contains('open') ? a.scrollHeight + 'px' : '0'; };
        mods.forEach(m => { setMod(m); m.querySelector('.mod-q').addEventListener('click', () => { m.classList.toggle('open'); setMod(m); }); });

        // lessons: open inside the module; free ones hold a video, locked ones an enrol prompt
        // Only one lesson is open at a time: opening one closes (and pauses) the others.
        const lessons = [...root.querySelectorAll('.lesson')];
        const setLesson = (l, open) => {
            const q = l.querySelector('.lesson-q'), a = l.querySelector('.lesson-a');
            const modA = l.closest('.module').querySelector('.mod-a');
            l.classList.toggle('open', open);
            q.setAttribute('aria-expanded', open);
            a.style.maxHeight = open ? a.scrollHeight + 'px' : '0';
            if (!open) { const v = a.querySelector('video'); if (v) v.pause(); }
            // let the module grow while the lesson animates, then fit it exactly
            modA.style.maxHeight = (modA.scrollHeight + (open ? a.scrollHeight : 0)) + 'px';
            a.addEventListener('transitionend', () => setMod(l.closest('.module')), { once: true });
        };
        lessons.forEach(l => l.querySelector('.lesson-q').addEventListener('click', () => {
            const open = !l.classList.contains('open');
            if (open) lessons.forEach(x => { if (x !== l && x.classList.contains('open')) setLesson(x, false); });
            setLesson(l, open);
        }));
        window.addEventListener('resize', () => {
            root.querySelectorAll('.lesson.open .lesson-a').forEach(a => { a.style.maxHeight = a.scrollHeight + 'px'; });
            mods.forEach(setMod);
        });
        const toggle = document.getElementById('modToggle');
        toggle.addEventListener('click', () => {
            const openAll = mods.some(m => !m.classList.contains('open'));
            mods.forEach(m => { m.classList.toggle('open', openAll); setMod(m); });
            toggle.textContent = openAll ? u.collapse : u.expand;
        });

        // FAQ accordion
        const faqs = [...root.querySelectorAll('.faq-item')];
        const setF = f => { const a = f.querySelector('.faq-a'); a.style.maxHeight = f.classList.contains('open') ? a.scrollHeight + 'px' : '0'; };
        faqs.forEach(f => { setF(f); f.querySelector('.faq-q').addEventListener('click', () => {
            const was = f.classList.contains('open');
            faqs.forEach(x => { x.classList.remove('open'); setF(x); });
            if (!was) { f.classList.add('open'); setF(f); }
        }); });

        // tabs: smooth scroll + highlight the section in view
        const tabs = [...root.querySelectorAll('#cpTabs a')];
        const secs = tabs.map(a => document.querySelector(a.getAttribute('href')));
        tabs.forEach(a => a.addEventListener('click', e => {
            e.preventDefault();
            document.querySelector(a.getAttribute('href')).scrollIntoView({ behavior: 'smooth', block: 'start' });
        }));
        const spy = () => {
            let idx = 0;
            secs.forEach((s, i) => { if (s && s.getBoundingClientRect().top < 180) idx = i; });
            tabs.forEach((a, i) => a.classList.toggle('active', i === idx));
        };
        if (window.__cpSpy) window.removeEventListener('scroll', window.__cpSpy);
        window.__cpSpy = spy;
        window.addEventListener('scroll', spy, { passive: true });
        spy();
    }

    // re-render without jumping the page
    function keepScroll(fn) { const y = window.scrollY; fn(); window.scrollTo(0, y); }

    document.addEventListener('langchange', () => keepScroll(render));
    render();
}
/* =========================================================
   OFFERS PAGE — seasonal offers
   Every offer repeats each year: `when(year)` gives its start and end day
   (Bangladesh time). Eid dates follow the moon, so they are listed per year.
   An offer shows as running, coming (next date) or ended (for 45 days after).
   ========================================================= */
const pad2 = n => String(n).padStart(2, '0');
const yearly = (from, to) => y => [`${y}-${from}`, `${to < from ? y + 1 : y}-${to}`];
const perYear = map => y => map[y] || null;
const blackFriday = y => {      // the day after the 4th Thursday of November, through Cyber Monday
    const dow = new Date(Date.UTC(y, 10, 1)).getUTCDay();
    const fri = 1 + ((4 - dow + 7) % 7) + 22;
    const end = fri + 3;
    return [`${y}-11-${pad2(fri)}`, end > 30 ? `${y}-12-${pad2(end - 30)}` : `${y}-11-${pad2(end)}`];
};

const OFFERS = [
    { id: 'winter', icon: 'fa-snowflake', c1: '#0f5fb4', c2: '#1ba3e0', off: 30, code: 'PP26', when: yearly('12-01', '12-31'),
      bn: { name: 'উইন্টার মেগা অফার', short: 'উইন্টার মেগা অফার', tag: 'পুরো ডিসেম্বরজুড়ে BUY 1 GET 3 — সাথে ফ্ল্যাট ৩০% ছাড়',
            perks: ['অনলাইন কোর্সে ফ্ল্যাট ৩০%, অফলাইনে ১০% ছাড়', '৩টি ফ্রি গিফট কোর্স: Spoken English, Google Workspace ও CV Writing', 'সব লাইভ ও অফলাইন ব্যাচে প্রযোজ্য'] },
      en: { name: 'Winter Mega Offer', short: 'Winter Mega Offer', tag: 'Buy 1 Get 3 all December, plus a flat 30% off',
            perks: ['Flat 30% off online courses, 10% off offline', '3 free gift courses: Spoken English, Google Workspace & CV Writing', 'Valid on every live and offline batch'] } },
    { id: 'victory', icon: 'fa-flag', c1: '#006a4e', c2: '#d62839', off: 50, upto: true, code: 'BIJOY16', when: yearly('12-10', '12-17'),
      bn: { name: 'বিজয় দিবস অফার', short: 'বিজয় দিবস', tag: 'বিজয়ের মাসে দক্ষতার জয় — ১৬ ডিসেম্বর উপলক্ষে বিশেষ ছাড়',
            perks: ['সব লাইভ কোর্সে ৫০% পর্যন্ত ছাড়', 'প্রথম ১৬ জনের জন্য ফ্রি মেন্টরশিপ সেশন', 'বিজয় দিবস স্পেশাল ই-সার্টিফিকেট'] },
      en: { name: 'Victory Day Offer', short: 'Victory Day', tag: 'Celebrate 16 December with a special discount on skills',
            perks: ['Up to 50% off every live course', 'Free mentorship session for the first 16 students', 'Victory Day special e-certificate'] } },
    { id: 'christmas', icon: 'fa-tree', c1: '#c8102e', c2: '#0b6e3a', off: 35, code: 'XMAS35', when: yearly('12-20', '12-26'),
      bn: { name: 'ক্রিসমাস অফার', short: 'ক্রিসমাস', tag: 'বড়দিনের উপহার — পছন্দের কোর্সে ৩৫% ছাড় আর সারপ্রাইজ গিফট',
            perks: ['সব কোর্সে ফ্ল্যাট ৩৫% ছাড়', 'বন্ধুকে সাথে নিলে দুজনেই পাবেন অতিরিক্ত ৫%', 'ভর্তির সাথে সারপ্রাইজ গিফট বক্স'] },
      en: { name: 'Christmas Offer', short: 'Christmas', tag: 'A Christmas gift: 35% off your favourite course and a surprise',
            perks: ['Flat 35% off every course', 'Bring a friend and you both get an extra 5%', 'Surprise gift box with admission'] } },
    { id: 'newyear', icon: 'fa-champagne-glasses', c1: '#5b3fc4', c2: '#c13fb3', off: 40, upto: true, code: 'NEWYEAR', when: yearly('12-28', '01-05'),
      bn: { name: 'নিউ ইয়ার অফার', short: 'নিউ ইয়ার', tag: 'নতুন বছর, নতুন দক্ষতা — বছরের শুরুতেই ক্যারিয়ার গড়ার সুযোগ',
            perks: ['সব কোর্সে ৪০% পর্যন্ত ছাড়', '২টি কোর্স একসাথে নিলে তৃতীয়টি ফ্রি', 'বছরজুড়ে ফ্রি ক্যারিয়ার কাউন্সেলিং'] },
      en: { name: 'New Year Offer', short: 'New Year', tag: 'New year, new skills: start your career on day one',
            perks: ['Up to 40% off every course', 'Take 2 courses, get the third free', 'Free career counselling all year'] } },
    { id: 'falgun', icon: 'fa-heart', c1: '#e8456f', c2: '#f2a20c', off: 25, code: 'FALGUN', when: yearly('02-13', '02-15'),
      bn: { name: 'ফাল্গুন ও ভালোবাসা দিবস অফার', short: 'ফাল্গুন ও ভালোবাসা দিবস', tag: 'বসন্তের রঙে শেখার আনন্দ — প্রিয়জনের সাথে ভর্তি হলে ডাবল সুবিধা',
            perks: ['সব কোর্সে ২৫% ছাড়', 'বন্ধু বা প্রিয়জনের সাথে ভর্তিতে দ্বিতীয়জনের অতিরিক্ত ১০% ছাড়', 'ডিজাইন কোর্সে ফ্রি প্রিমিয়াম রিসোর্স প্যাক'] },
      en: { name: 'Spring & Valentine’s Offer', short: 'Spring & Valentine’s', tag: 'Spring colours, joyful learning: double benefits when you join together',
            perks: ['25% off every course', 'Join with a friend and the second person gets an extra 10%', 'Free premium resource pack with design courses'] } },
    { id: 'ekushe', icon: 'fa-language', c1: '#13223b', c2: '#b8161c', off: 21, code: 'EKUSHE21', when: yearly('02-19', '02-22'),
      bn: { name: 'অমর একুশে অফার', short: 'অমর একুশে', tag: 'মাতৃভাষা দিবসে বাংলায় প্রযুক্তি শেখার বিশেষ সুযোগ',
            perks: ['সব কোর্সে ২১% ছাড়', 'Spoken English কোর্সে ফ্রি ভর্তি', 'বাংলা কনটেন্ট রাইটিং মাস্টারক্লাস ফ্রি'] },
      en: { name: 'Ekushey February Offer', short: 'Ekushey February', tag: 'Learn technology in Bangla on International Mother Language Day',
            perks: ['21% off every course', 'Free admission to Spoken English', 'Free Bangla content writing masterclass'] } },
    { id: 'eidfitr', icon: 'fa-moon', c1: '#0e7c86', c2: '#c9a227', off: 40, upto: true, code: 'EIDMUBARAK',
      when: perYear({ 2026: ['2026-03-12', '2026-03-25'], 2027: ['2027-03-01', '2027-03-14'], 2028: ['2028-02-18', '2028-03-02'], 2029: ['2029-02-06', '2029-02-19'] }),
      bn: { name: 'ঈদুল ফিতর অফার', short: 'ঈদুল ফিতর', tag: 'ঈদের খুশিতে দক্ষতার উপহার — সালামির টাকায় ক্যারিয়ার গড়ুন',
            perks: ['সব কোর্সে ৪০% পর্যন্ত ছাড়', 'ঈদ সালামি ক্যাশব্যাক ৳৫০০ পর্যন্ত', 'ঈদের পর নতুন ব্যাচে সিট নিশ্চিত'] },
      en: { name: 'Eid-ul-Fitr Offer', short: 'Eid-ul-Fitr', tag: 'A gift of skills for Eid: build a career with your Eid money',
            perks: ['Up to 40% off every course', 'Eid cashback up to ৳500', 'Guaranteed seat in the batch after Eid'] } },
    { id: 'independence', icon: 'fa-dove', c1: '#0a7d4f', c2: '#e3242b', off: 26, code: 'SHADHINOTA', when: yearly('03-24', '03-27'),
      bn: { name: 'স্বাধীনতা দিবস অফার', short: 'স্বাধীনতা দিবস', tag: '২৬ মার্চ — স্বাধীনভাবে আয় করার দক্ষতা গড়ুন',
            perks: ['ফ্রিল্যান্সিং কোর্সে ২৬% ছাড়', 'ফ্রি মার্কেটপ্লেস প্রোফাইল রিভিউ', 'লাইভ Q&A: প্রথম ক্লায়েন্ট পাওয়ার কৌশল'] },
      en: { name: 'Independence Day Offer', short: 'Independence Day', tag: '26 March: build the skills to earn independently',
            perks: ['26% off freelancing courses', 'Free marketplace profile review', 'Live Q&A: how to land your first client'] } },
    { id: 'boishakh', icon: 'fa-sun', c1: '#d62839', c2: '#f08a24', off: 30, code: 'BOISHAKH', when: yearly('04-12', '04-16'),
      bn: { name: 'পহেলা বৈশাখ অফার', short: 'পহেলা বৈশাখ', tag: 'শুভ নববর্ষ — নতুন বছরে নতুন করে শুরু',
            perks: ['সব কোর্সে ৩০% ছাড়', 'বৈশাখী কিস্তি: ৩ ভাগে পেমেন্ট, কোনো চার্জ নেই', 'ভর্তির সাথে বৈশাখী গিফট'] },
      en: { name: 'Pohela Boishakh Offer', short: 'Pohela Boishakh', tag: 'Happy Bangla New Year: a fresh start',
            perks: ['30% off every course', 'Pay in 3 instalments with no charge', 'Boishakh gift with admission'] } },
    { id: 'eidadha', icon: 'fa-star-and-crescent', c1: '#14915f', c2: '#b8902a', off: 35, code: 'EIDADHA',
      when: perYear({ 2026: ['2026-05-20', '2026-05-31'], 2027: ['2027-05-10', '2027-05-21'], 2028: ['2028-04-28', '2028-05-09'], 2029: ['2029-04-17', '2029-04-28'] }),
      bn: { name: 'ঈদুল আজহা অফার', short: 'ঈদুল আজহা', tag: 'কোরবানির ঈদে ক্যারিয়ারের জন্য সেরা বিনিয়োগ',
            perks: ['সব কোর্সে ৩৫% ছাড়', 'ভিডিও কোর্স কিনলে আরেকটি ফ্রি', 'ঈদের ছুটিতে স্পেশাল বুটক্যাম্প'] },
      en: { name: 'Eid-ul-Adha Offer', short: 'Eid-ul-Adha', tag: 'The best Eid investment: your career',
            perks: ['35% off every course', 'Buy a video course, get another free', 'Special holiday bootcamp'] } },
    { id: 'youth', icon: 'fa-graduation-cap', c1: '#1ba3e0', c2: '#5b3fc4', off: 25, code: 'YOUTH25', when: yearly('08-10', '08-14'),
      bn: { name: 'আন্তর্জাতিক যুব দিবস অফার', short: 'যুব দিবস', tag: 'শিক্ষার্থীদের জন্য — স্টুডেন্ট আইডি দেখালেই অতিরিক্ত ছাড়',
            perks: ['শিক্ষার্থীদের জন্য ২৫% ছাড়', 'স্টুডেন্ট আইডিতে অতিরিক্ত ৫%', 'ফ্রি ইন্টার্নশিপ গাইডলাইন সেশন'] },
      en: { name: 'International Youth Day Offer', short: 'Youth Day', tag: 'For students: show your student ID for an extra discount',
            perks: ['25% off for students', 'Extra 5% with a student ID', 'Free internship guidance session'] } },
    { id: 'd1111', icon: 'fa-bolt', c1: '#ee6a2c', c2: '#f2a20c', off: 45, upto: true, code: 'PP1111', when: yearly('11-11', '11-11'),
      bn: { name: '১১.১১ ফ্ল্যাশ সেল', short: '১১.১১ ফ্ল্যাশ সেল', tag: 'মাত্র ২৪ ঘণ্টার মেগা ফ্ল্যাশ সেল',
            perks: ['সব কোর্সে ৪৫% পর্যন্ত ছাড়', 'প্রথম ১১১ জনের জন্য অতিরিক্ত গিফট', 'রাত ১২টা থেকে রাত ১২টা পর্যন্ত'] },
      en: { name: '11.11 Flash Sale', short: '11.11 Flash Sale', tag: 'A 24-hour mega flash sale',
            perks: ['Up to 45% off every course', 'Extra gift for the first 111 students', 'Midnight to midnight only'] } },
    { id: 'blackfriday', icon: 'fa-tags', c1: '#0b1424', c2: '#3b4252', off: 60, upto: true, code: 'BLACKFRIDAY', when: blackFriday,
      bn: { name: 'ব্ল্যাক ফ্রাইডে মেগা সেল', short: 'ব্ল্যাক ফ্রাইডে', tag: 'বছরের সবচেয়ে বড় ছাড় — চলবে সাইবার মানডে পর্যন্ত',
            perks: ['সব কোর্সে ৬০% পর্যন্ত ছাড়', 'ভিডিও কোর্স মাত্র ৳৯৯৯ থেকে', 'যেকোনো ২টি কোর্সে লাইফটাইম অ্যাক্সেস'] },
      en: { name: 'Black Friday Mega Sale', short: 'Black Friday', tag: 'The biggest discount of the year, through Cyber Monday',
            perks: ['Up to 60% off every course', 'Video courses from just ৳999', 'Lifetime access on any 2 courses'] } },
    { id: 'd1212', icon: 'fa-bolt', c1: '#c13fb3', c2: '#5b3fc4', off: 50, upto: true, code: 'PP1212', when: yearly('12-12', '12-12'),
      bn: { name: '১২.১২ ফ্ল্যাশ সেল', short: '১২.১২ ফ্ল্যাশ সেল', tag: 'বছরের শেষ মেগা ফ্ল্যাশ সেল — শুধু একদিন',
            perks: ['সব কোর্সে ৫০% পর্যন্ত ছাড়', '১২টি কোর্সে স্পেশাল বান্ডেল প্রাইস', 'প্রতি ঘণ্টায় লাকি ড্র'] },
      en: { name: '12.12 Flash Sale', short: '12.12 Flash Sale', tag: 'The last mega flash sale of the year, one day only',
            perks: ['Up to 50% off every course', 'Special bundle price on 12 courses', 'Lucky draw every hour'] } },
];

const OFT = {
    bn: {
        live: 'এখন চলছে', soon: 'আসন্ন', ended: 'শেষ হয়েছে', all: 'সব অফার',
        off: 'ছাড়', upto: 'পর্যন্ত ছাড়', endsIn: 'অফার শেষ হতে বাকি', startsIn: 'অফার শুরু হতে বাকি',
        d: 'দিন', h: 'ঘণ্টা', m: 'মিনিট', s: 'সেকেন্ড', copy: 'কপি করুন',
        grab: 'অফারে ভর্তি হোন', remind: 'রিমাইন্ডার নিন', endedNote: 'কুপনের মেয়াদ শেষ', nextYear: 'আবার আসবে',
        statLive: 'চলমান অফার', statSoon: 'আসন্ন অফার', statMax: 'সর্বোচ্চ ছাড়',
        copied: c => `কুপন কোড ${c} কপি হয়েছে!`, empty: 'এই মুহূর্তে এখানে কোনো অফার নেই।',
        noMonth: 'কোনো অফার নেই', spotNext: 'পরবর্তী অফার', codeSoon: 'কুপন খুলবে প্রথম দিন',
        months: ['জানুয়ারি', 'ফেব্রুয়ারি', 'মার্চ', 'এপ্রিল', 'মে', 'জুন', 'জুলাই', 'আগস্ট', 'সেপ্টেম্বর', 'অক্টোবর', 'নভেম্বর', 'ডিসেম্বর'],
        okAlert: 'ধন্যবাদ! নতুন অফার শুরু হলেই আপনাকে জানানো হবে।', badMail: 'সঠিক ইমেইল ঠিকানা লিখুন',
    },
    en: {
        live: 'Live now', soon: 'Coming soon', ended: 'Ended', all: 'All offers',
        off: 'OFF', upto: 'off, up to', endsIn: 'Offer ends in', startsIn: 'Offer starts in',
        d: 'Days', h: 'Hours', m: 'Mins', s: 'Secs', copy: 'Copy',
        grab: 'Enroll with offer', remind: 'Get a reminder', endedNote: 'Coupon expired', nextYear: 'Back next year',
        statLive: 'Offers live', statSoon: 'Coming offers', statMax: 'Biggest discount',
        copied: c => `Coupon code ${c} copied!`, empty: 'No offers here right now.',
        noMonth: 'No offers', spotNext: 'Next offer', codeSoon: 'Coupon opens on day one',
        months: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
        okAlert: 'Thank you! We will let you know as soon as a new offer starts.', badMail: 'Please enter a valid email address',
    },
};

// Bangladesh-time parts of a date
const bdParts = d => { const x = new Date(d.getTime() + 6 * 36e5); return { y: x.getUTCFullYear(), m: x.getUTCMonth(), d: x.getUTCDate() }; };

/* The occurrence of an offer that matters now: running, else just ended, else the next one */
function offerState(o, now = new Date()) {
    const y = bdParts(now).y, occ = [];
    for (let yr = y - 1; yr <= y + 1; yr++) {
        const w = o.when(yr);
        if (w) occ.push({ s: new Date(w[0] + 'T00:00:00+06:00'), e: new Date(w[1] + 'T23:59:59+06:00') });
    }
    const run = occ.find(x => x.s <= now && now <= x.e);
    if (run) return { ...run, st: 'live' };
    const past = occ.filter(x => x.e < now).sort((a, b) => b.e - a.e)[0];
    if (past && now - past.e < 45 * 864e5) return { ...past, st: 'ended' };
    const next = occ.filter(x => x.s > now).sort((a, b) => a.s - b.s)[0];
    return next ? { ...next, st: 'soon' } : null;
}

function initOffersPage() {
    const $ = id => document.getElementById(id);
    const T = () => OFT[currentLang];
    let filter = 'all';

    const range = (s, e) => {
        const a = bdParts(s), b = bdParts(e), M = T().months;
        if (a.y === b.y && a.m === b.m && a.d === b.d) return `${digits(a.d)} ${M[a.m]} ${digits(a.y)}`;
        if (a.y === b.y && a.m === b.m) return `${digits(a.d)} – ${digits(b.d)} ${M[a.m]} ${digits(a.y)}`;
        if (a.y === b.y) return `${digits(a.d)} ${M[a.m]} – ${digits(b.d)} ${M[b.m]} ${digits(a.y)}`;
        return `${digits(a.d)} ${M[a.m]} ${digits(a.y)} – ${digits(b.d)} ${M[b.m]} ${digits(b.y)}`;
    };
    const parts = at => {
        let diff = Math.max(0, at - Date.now()) / 1000;
        const d = Math.floor(diff / 86400); diff -= d * 86400;
        const h = Math.floor(diff / 3600); diff -= h * 3600;
        const m = Math.floor(diff / 60), s = Math.floor(diff - m * 60);
        return [d, h, m, s];
    };
    const cdSmall = at => { const t = T(), p = parts(at); return [[p[0], t.d], [p[1], t.h], [p[2], t.m], [p[3], t.s]].map(([v, l]) => `<span><b>${digits(pad2(v))}</b>${l}</span>`).join(''); };
    const cdBig = at => { const t = T(), p = parts(at); return [[p[0], t.d], [p[1], t.h], [p[2], t.m], [p[3], t.s]].map(([v, l]) => `<span><b>${digits(pad2(v))}</b><small>${l}</small></span>`).join(''); };
    const offTxt = o => `${digits(o.off)}<sup>%</sup>`;
    const vars = o => `--c1:${o.c1};--c2:${o.c2}`;
    const codeBtn = o => `<button class="of-code js-code" data-code="${o.code}" title="${T().copy}">${o.code} <i class="fa-regular fa-copy"></i></button>`;

    const list = () => {
        const now = new Date();
        const rank = { live: 0, soon: 1, ended: 2 };
        return OFFERS.map(o => ({ o, x: offerState(o, now) })).filter(r => r.x)
            .sort((a, b) => rank[a.x.st] - rank[b.x.st] || (a.x.st === 'ended' ? b.x.e - a.x.e : a.x.st === 'live' ? a.x.e - b.x.e : a.x.s - b.x.s));
    };

    function card({ o, x }, i) {
        const t = T(), L = o[currentLang];
        const at = x.st === 'live' ? x.e : x.s;
        const cd = x.st === 'ended' ? '' : `<div class="of-cd"><span class="lbl">${x.st === 'live' ? t.endsIn : t.startsIn}</span><span class="of-cd-v" data-at="${+at}" style="display:contents">${cdSmall(at)}</span></div>`;
        const foot = x.st === 'live'
            ? `${codeBtn(o)}<a href="courses.html" class="btn btn-accent">${t.grab} <i class="fa-solid fa-arrow-right"></i></a>`
            : x.st === 'soon'
                ? `<span class="of-note"><i class="fa-solid fa-lock"></i> ${t.codeSoon}</span><a href="#ofAlert" class="btn btn-soft"><i class="fa-regular fa-bell"></i> ${t.remind}</a>`
                : `<span class="of-note"><i class="fa-solid fa-ban"></i> ${t.endedNote}</span><span class="of-note" style="margin-left:auto"><i class="fa-solid fa-rotate"></i> ${t.nextYear}</span>`;
        return `
        <article class="of-card ${x.st}" id="of-${o.id}" style="${vars(o)};animation-delay:${(i % 6) * 60}ms">
            <div class="of-banner">
                <i class="fa-solid ${o.icon} of-banner-ico"></i>
                <div class="of-banner-top">
                    <span class="of-st ${x.st}">${t[x.st]}</span>
                    <div class="of-off"><b>${offTxt(o)}</b><small>${o.upto ? t.upto : t.off}</small></div>
                </div>
                <span class="of-date"><i class="fa-regular fa-calendar"></i> ${range(x.s, x.e)}</span>
            </div>
            <div class="of-body">
                <h3>${L.name}</h3>
                <p class="of-tagline">${L.tag}</p>
                <ul class="tick-list">${L.perks.map(p => `<li>${p}</li>`).join('')}</ul>
                ${cd}
                <div class="of-foot">${foot}</div>
            </div>
        </article>`;
    }

    function renderSpot(rows) {
        const t = T();
        const r = rows.find(r => r.x.st === 'live') || rows.find(r => r.x.st === 'soon');
        if (!r) { $('ofSpot').innerHTML = ''; return; }
        const { o, x } = r, L = o[currentLang], live = x.st === 'live', at = live ? x.e : x.s;
        $('ofSpot').innerHTML = `
        <div class="of-spot" style="${vars(o)}">
            <i class="fa-solid ${o.icon} of-spot-bg"></i>
            <div>
                <div class="of-spot-kicker"><span class="of-st ${x.st}">${live ? t.live : t.spotNext}</span><span><i class="fa-regular fa-calendar"></i> ${range(x.s, x.e)}</span></div>
                <h2>${L.name}</h2>
                <p class="of-tagline">${L.tag}</p>
                <ul class="tick-list">${L.perks.map(p => `<li>${p}</li>`).join('')}</ul>
                <div class="of-actions">
                    ${live ? `${codeBtn(o)}<a href="courses.html" class="btn btn-white">${t.grab} <i class="fa-solid fa-arrow-right"></i></a>` : `<a href="#ofAlert" class="btn btn-white"><i class="fa-regular fa-bell"></i> ${t.remind}</a>`}
                </div>
            </div>
            <div class="of-spot-side">
                <div><div class="of-big">${offTxt(o)}</div><div class="of-big-label">${o.upto ? t.upto : t.off}</div></div>
                <div class="of-cd-title">${live ? t.endsIn : t.startsIn}</div>
                <div class="of-cd-big of-cd-v" data-at="${+at}" data-big>${cdBig(at)}</div>
            </div>
        </div>`;
    }

    function renderStats(rows) {
        const t = T();
        const live = rows.filter(r => r.x.st === 'live').length, soon = rows.filter(r => r.x.st === 'soon').length;
        const max = Math.max(...OFFERS.map(o => o.off));
        $('ofStats').innerHTML = `
            <div class="of-stat"><i class="fa-solid fa-fire"></i><span><b>${digits(live)}</b><small>${t.statLive}</small></span></div>
            <div class="of-stat"><i class="fa-regular fa-calendar-check"></i><span><b>${digits(soon)}</b><small>${t.statSoon}</small></span></div>
            <div class="of-stat"><i class="fa-solid fa-percent"></i><span><b>${digits(max)}%</b><small>${t.statMax}</small></span></div>`;
    }

    function renderTabs(rows) {
        const t = T();
        const n = st => st === 'all' ? rows.length : rows.filter(r => r.x.st === st).length;
        $('ofTabs').innerHTML = [['all', 'fa-layer-group', t.all], ['live', 'fa-fire', t.live], ['soon', 'fa-hourglass-half', t.soon], ['ended', 'fa-clock-rotate-left', t.ended]]
            .map(([k, ic, l]) => `<button role="tab" data-f="${k}" class="${filter === k ? 'active' : ''}" aria-selected="${filter === k}"><i class="fa-solid ${ic}"></i> ${l} <span>${digits(n(k))}</span></button>`).join('');
    }

    function renderGrid(rows) {
        const shown = filter === 'all' ? rows : rows.filter(r => r.x.st === filter);
        $('ofGrid').innerHTML = shown.length ? shown.map(card).join('') : `<p class="of-empty">${T().empty}</p>`;
    }

    function renderCal(rows) {
        const t = T(), now = bdParts(new Date());
        let html = '';
        for (let k = 0; k < 12; k++) {
            const m = (now.m + k) % 12, y = now.y + Math.floor((now.m + k) / 12);
            const items = rows.filter(r => { const s = bdParts(r.x.s); return s.m === m && s.y === y; })
                .sort((a, b) => a.x.s - b.x.s);
            html += `
            <div class="of-month ${k === 0 ? 'now' : ''}">
                <div class="of-month-head"><b>${t.months[m]}</b><small>${digits(y)}</small></div>
                ${items.length ? items.map(({ o, x }) => `<button class="of-chip ${x.st}" data-go="${o.id}" style="${vars(o)}"><i class="fa-solid ${o.icon}"></i><span><b>${o[currentLang].short}</b><small>${range(x.s, x.e)}</small></span></button>`).join('')
                    : `<span class="of-month-empty">${t.noMonth}</span>`}
            </div>`;
        }
        $('ofCal').innerHTML = html;
    }

    function renderCourses() {
        const picks = COURSES.filter(c => c.price > 0).sort((a, b) => b.students - a.students).slice(0, 8);
        $('ofCourses').innerHTML = picks.map(courseCard).join('');
    }

    function render() {
        const rows = list();
        renderStats(rows); renderSpot(rows); renderTabs(rows); renderGrid(rows); renderCal(rows); renderCourses();
    }

    // live countdowns
    setInterval(() => {
        document.querySelectorAll('.of-cd-v').forEach(el => {
            const at = +el.dataset.at;
            if (at - Date.now() <= 0) { render(); return; }
            el.innerHTML = el.hasAttribute('data-big') ? cdBig(at) : cdSmall(at);
        });
    }, 1000);

    // one listener for every dynamic button on the page
    document.addEventListener('click', e => {
        const code = e.target.closest('.js-code');
        if (code) {
            navigator.clipboard?.writeText(code.dataset.code).catch(() => {});
            showToast(T().copied(code.dataset.code));
            return;
        }
        const tab = e.target.closest('#ofTabs button');
        if (tab) { filter = tab.dataset.f; const rows = list(); renderTabs(rows); renderGrid(rows); return; }
        const chip = e.target.closest('.of-chip');
        if (chip) {
            if (filter !== 'all') { filter = 'all'; const rows = list(); renderTabs(rows); renderGrid(rows); }
            const el = document.getElementById('of-' + chip.dataset.go);
            if (el) {
                el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                el.classList.remove('flash'); void el.offsetWidth; el.classList.add('flash');
            }
            return;
        }
        const wish = e.target.closest('#ofCourses .wish');
        if (wish) {
            const id = +wish.dataset.id, set = wishSet(), on = !set.has(id);
            on ? set.add(id) : set.delete(id);
            localStorage.setItem('pp-wish', JSON.stringify([...set]));
            wish.classList.toggle('on', on);
            wish.querySelector('i').className = (on ? 'fa-solid' : 'fa-regular') + ' fa-heart';
            showToast(on ? UI[currentLang].wishAdd : UI[currentLang].wishRemove);
        }
    });

    // reminder form (no data is sent anywhere yet)
    const form = $('ofAlertForm'), mail = $('ofAlertEmail');
    form.addEventListener('submit', e => {
        e.preventDefault();
        const ok = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(mail.value.trim());
        form.classList.toggle('err', !ok);
        showToast(ok ? T().okAlert : T().badMail);
        if (ok) mail.value = '';
    });
    mail.addEventListener('input', () => form.classList.remove('err'));

    document.addEventListener('langchange', render);
    render();
}
