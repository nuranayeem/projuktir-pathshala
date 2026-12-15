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
    'ইনস্টিটিউট': 'Institute',
    'সকল কোর্স': 'All Courses',
    'আইটি লাইভ কোর্স': 'IT Live Courses',
    'রেকর্ডেড কোর্স': 'Recorded Courses',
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
    'আমরা কারা': 'Who We Are',
    'শেখা থেকে আয় পর্যন্ত,': 'From learning to earning,',
    'প্রতিটি ধাপে আপনার পাশে': 'with you at every step',
    'প্রযুক্তির পাঠশালা ইনস্টিটিউট শুধু কোর্স করায় না। ভর্তির আগের কাউন্সেলিং থেকে শুরু করে ক্লাস, প্রজেক্ট, সার্টিফিকেট আর কাজ পাওয়া পর্যন্ত প্রতিটি ধাপে আমরা শিক্ষার্থীর পাশে থাকি।': 'Projuktir Pathshala Institute does more than run courses. From counselling before you enrol to classes, projects, certificates and landing work, we stay with every learner at each step.',
    'অভিজ্ঞ মেন্টর আর হাতে-কলমে শেখার পরিবেশে এখানে একদম নতুনরাও আত্মবিশ্বাস নিয়ে শুরু করতে পারেন। আমাদের লক্ষ্য, পথচলা আর শেখানোর পদ্ধতি সম্পর্কে বিস্তারিত জানুন।': 'With experienced mentors and hands-on learning, even complete beginners can start here with confidence. Find out more about our goals, our journey and how we teach.',
    'আমাদের সম্পর্কে জানুন': 'Learn About Us',
    'ল্যাপটপে কাজ করছেন একজন শিক্ষার্থী': 'A learner working on a laptop',
    'আমাদের সম্পর্কে বিস্তারিত': 'More About Us',
    'লার্নিং অ্যাপ': 'Learning App',
    'যেকোনো সময়, যেকোনো জায়গা থেকে ক্লাস দেখুন': 'Watch classes any time, from anywhere',
    'প্রতিটি লেসন শেষে নিজের অগ্রগতি দেখুন': 'See your progress after every lesson',
    'মিস হওয়া ক্লাস যতবার খুশি আবার দেখুন': 'Rewatch missed classes as often as you like',
    'নোট, ফাইল আর অ্যাসাইনমেন্ট এক জায়গায়': 'Notes, files and assignments in one place',
    'আরও রিভিউ দেখুন': 'See More Reviews',
    'ফিডব্যাক': 'Feedback',
    'শিক্ষার্থীদের': 'Student',
    'সাফল্যের গল্প': 'Success Stories',
    'রিভিউ': 'Reviews',
    'ভিডিওতে শুনুন আমাদের শিক্ষার্থীদের নিজের মুখে তাদের শেখা, প্রথম কাজ আর এগিয়ে যাওয়ার গল্প।': 'Hear our students tell, in their own words, how they learned, landed their first work and moved ahead.',
    'কোর্স বেছে নিন আর পড়ুন, আমাদের শিক্ষার্থীরা সেই কোর্স নিয়ে কী বলছেন।': 'Pick a course and read what our students say about it.',
    'অভিজ্ঞ': 'Our Expert',
    'মেন্টর টিম': 'Mentor Team',
    'মেন্টর হিসেবে যোগ দিতে চান?': 'Want to join as a mentor?',
    'আপনার দক্ষতা দিয়ে নতুনদের ক্যারিয়ার গড়তে সাহায্য করুন। শিক্ষক হিসেবে অ্যাকাউন্ট খুলে আবেদন করুন।': 'Help newcomers build their careers with your skills. Open a teacher account to apply.',
    'শিক্ষক হিসেবে আবেদন': 'Apply as a Teacher',
    'অনুমোদন ও সদস্যপদ': 'Approvals & memberships',
    'আমাদের উদ্দেশ্য': 'Our goal',
    'প্রতিটি ব্যাচের শিক্ষার্থীকে কোর্স শেষে বাস্তব কাজের জন্য প্রস্তুত করা — ফ্রিল্যান্সিং, চাকরি বা নিজের ব্যবসায়।': 'To make every batch ready for real work by the end of the course — in freelancing, a job or their own business.',
    'আমাদের প্রতিশ্রুতি': 'Our promise',
    'স্বচ্ছ ফি, নির্দিষ্ট সময়ে ক্লাস আর কোর্স শেষেও সাপোর্ট — আমরা যা বলি, তা-ই করি।': 'Clear fees, classes on time and support after the course — we do what we say.',
    '০৪': '04',
    '০৫': '05',
    '০৬': '06',
    'দক্ষতা দিয়ে গড়ছি': 'Building the careers of',
    'আগামীর ক্যারিয়ার': 'tomorrow, through skills',
    'প্রযুক্তির পাঠশালা ইনস্টিটিউট একটি প্র্যাকটিক্যাল আইটি ট্রেনিং প্রতিষ্ঠান। আমরা বিশ্বাস করি, সঠিক গাইডলাইন আর হাতে-কলমে কাজ করার সুযোগ পেলে যে কেউ নিজের পায়ে দাঁড়াতে পারে।': 'Projuktir Pathshala Institute is a practical IT training institute. We believe anyone can stand on their own feet with the right guidance and real hands-on work.',
    'ফ্রিল্যান্সিং, চাকরি কিংবা নিজের ব্যবসা — শিক্ষার্থী যে পথই বেছে নিক, অভিজ্ঞ মেন্টর, বাস্তব প্রজেক্ট আর কোর্স শেষেও সাপোর্ট দিয়ে আমরা তার পাশে থাকি।': 'Freelancing, a job or a business of their own — whichever path a learner picks, we stand by them with experienced mentors, real projects and support even after the course.',
    'হাতে-কলমে প্রজেক্টভিত্তিক শেখা': 'Hands-on, project-based learning',
    'অনলাইন, অফলাইন ও রেকর্ডেড ক্লাস': 'Online, offline and recorded classes',
    'কোর্স শেষে লাইফটাইম সাপোর্ট': 'Lifetime support after the course',
    'সরকারি নিবন্ধিত প্রতিষ্ঠান': 'Government-registered institute',
    'কোর্সগুলো দেখুন': 'Explore courses',
    'শিক্ষার্থীর আস্থা': 'learners trust us',
    '৪.৯ / ৫': '4.9 / 5',
    'গড় রেটিং': 'Average rating',
    'প্রশিক্ষিত শিক্ষার্থী': 'Trained learners',
    '১১টি': '11',
    '৩টি': '3',
    '৪.৯': '4.9',
    'শেখার মোড': 'Learning modes',
    'আমাদের লক্ষ্য ও স্বপ্ন': 'Our Mission & Vision',
    'শুধু সার্টিফিকেট নয়, কাজের উপযোগী দক্ষতা তৈরি করাই আমাদের মূল উদ্দেশ্য।': 'Not just a certificate: our real goal is skills you can work with.',
    'আমাদের মিশন': 'Our mission',
    'সহজ ভাষায়, হাতে-কলমে আর সাশ্রয়ী খরচে আইটি দক্ষতা শেখানো, যাতে প্রতিটি শিক্ষার্থী শেখা শেষে আয় করার মতো আত্মবিশ্বাস পায়।': 'To teach IT skills in plain language, hands-on and at an affordable cost, so every learner finishes with the confidence to earn.',
    'আমাদের ভিশন': 'Our vision',
    'দেশের প্রতিটি প্রান্তে দক্ষ আইটি জনশক্তি তৈরি করা, যারা দেশে-বিদেশে কাজ করে নিজের ও দেশের অর্থনীতিতে অবদান রাখবে।': 'A skilled IT workforce in every corner of the country, working at home and abroad and contributing to their own and the national economy.',
    'আমাদের মূল্যবোধ': 'Our values',
    'সততা ও স্বচ্ছতা': 'Honesty and transparency',
    'শিক্ষার্থীর সাফল্যই আমাদের সাফল্য': 'Our learners\' success is our success',
    'সবসময় নতুন কিছু শেখা': 'Always learning something new',
    'কেন প্রযুক্তির পাঠশালা?': 'Why Projuktir Pathshala?',
    'ভর্তি থেকে কাজ পাওয়া পর্যন্ত পুরো পথে আমরা আপনার সাথে থাকি।': 'We are with you all the way, from enrolment to landing work.',
    'প্রজেক্টভিত্তিক শেখা': 'Project-based learning',
    'প্রতিটি মডিউল শেষে বাস্তব প্রজেক্ট, যা দিয়ে আপনার নিজের পোর্টফোলিও তৈরি হয়।': 'A real project at the end of every module, building your own portfolio.',
    'অভিজ্ঞ মেন্টর': 'Experienced mentors',
    'ইন্ডাস্ট্রিতে কাজ করা মেন্টরদের কাছ থেকে সরাসরি শিখুন, প্রশ্ন করুন যেকোনো সময়।': 'Learn straight from mentors working in the industry, and ask questions any time.',
    'ফ্রি রি-অ্যাটেন্ড': 'Free re-attend',
    'কোনো বিষয় বুঝতে না পারলে বাড়তি ফি ছাড়াই পরের ব্যাচে আবার ক্লাস করুন।': 'If a topic did not click, join the next batch again at no extra fee.',
    'ইন্টার্নশিপ ও জব সাপোর্ট': 'Internship and job support',
    'সিভি, ইন্টারভিউ প্রস্তুতি আর যোগ্যদের জন্য পেইড ইন্টার্নশিপের সুযোগ।': 'CV and interview preparation, and paid internships for those who qualify.',
    'আধুনিক ক্যাম্পাস ল্যাব': 'Modern campus lab',
    'নিজের কম্পিউটার না থাকলেও ক্যাম্পাসের ল্যাবে বসে প্র্যাকটিস করতে পারবেন।': 'No computer of your own? Practise in the campus lab.',
    'কোর্স শেষ হলেও সাপোর্ট গ্রুপে মেন্টর আর সহপাঠীদের সাহায্য পাবেন।': 'Even after the course, mentors and classmates help you in the support group.',
    'যেভাবে আমরা শেখাই': 'How We Teach',
    'চার ধাপে শূন্য থেকে কাজের উপযোগী দক্ষতা।': 'From zero to job-ready skills in four steps.',
    'কাউন্সেলিং': 'Counselling',
    'আপনার লক্ষ্য বুঝে সঠিক কোর্স বেছে নিতে সাহায্য করি।': 'We understand your goal and help you pick the right course.',
    'ধাপে ধাপে ক্লাস': 'Step-by-step classes',
    'বেসিক থেকে অ্যাডভান্সড, সহজ ভাষায় লাইভ ক্লাস।': 'Live classes in plain language, from basics to advanced.',
    'প্র্যাকটিস ও প্রজেক্ট': 'Practice and projects',
    'প্রতিটি বিষয় হাতে-কলমে করে মেন্টরের ফিডব্যাক নিন।': 'Do every topic hands-on and get feedback from your mentor.',
    'ক্যারিয়ার শুরু': 'Start your career',
    'ফ্রিল্যান্সিং, চাকরি বা নিজের ব্যবসায় দক্ষতা কাজে লাগান।': 'Put your skills to work in freelancing, a job or your own business.',
    'আমাদের মেন্টর টিম': 'Our Mentor Team',
    'যাঁরা নিজেরাই ইন্ডাস্ট্রিতে কাজ করেন, তাঁরাই আপনাকে শেখাবেন।': 'You learn from people who work in the industry themselves.',
    'আপনার যাত্রা শুরু হোক আজই': 'Start your journey today',
    'কোন কোর্স আপনার জন্য সঠিক বুঝতে পারছেন না? আমাদের কাউন্সেলরের সাথে কথা বলুন, সম্পূর্ণ ফ্রি।': 'Not sure which course is right for you? Talk to our counsellor, completely free.',
    'পরেরটি': 'Next',
    'আগেরটি': 'Previous',
    'আমাদের অনুমোদন ও স্বীকৃতি': 'Our Approvals & Authorisations',
    'সরকারি নিবন্ধন আর দেশের প্রধান আইটি সংগঠনগুলোর সদস্যপদ: আপনি নিশ্চিন্তে একটি বৈধ প্রতিষ্ঠানে শিখছেন।': 'Government registration and membership of the country\'s leading IT bodies: you are learning at a fully legal institute.',
    'ট্রেড লাইসেন্স': 'Trade License',
    'সিটি কর্পোরেশন থেকে নিবন্ধিত বৈধ প্রতিষ্ঠান': 'A legally registered business with the City Corporation',
    'বাণিজ্য মন্ত্রণালয়ের ডিজিটাল বিজনেস আইডেন্টিটি': 'Digital Business Identity from the Ministry of Commerce',
    'ই-কমার্স অ্যাসোসিয়েশন অব বাংলাদেশের সদস্য': 'Member of the e-Commerce Association of Bangladesh',
    'জাতীয় দক্ষতা উন্নয়ন কর্তৃপক্ষের সাথে যুক্ত': 'Connected with the National Skills Development Authority',
    'বাংলাদেশ অ্যাসোসিয়েশন অব সফটওয়্যার অ্যান্ড ইনফরমেশন সার্ভিসেসের সদস্য': 'Member of the Bangladesh Association of Software & Information Services',
    'কন্টাক্ট সেন্টার ও আউটসোর্সিং অ্যাসোসিয়েশনের সদস্য': 'Member of the Contact Center & Outsourcing Association',
    'অনুমোদিত': 'Approved',
    // login / sign up page
    'অ্যাকাউন্ট': 'Account',
    '২৫,০০০+ শিক্ষার্থীর আস্থার প্রতিষ্ঠান': 'Trusted by 25,000+ learners',
    'দক্ষতা গড়ুন,': 'Build skills,',
    'ক্যারিয়ার গড়ুন': 'build your career',
    'একটি অ্যাকাউন্টেই আপনার সব কোর্স, লাইভ ক্লাস, সার্টিফিকেট আর মেন্টর সাপোর্ট — যেকোনো ডিভাইস থেকে।': 'All your courses, live classes, certificates and mentor support in one account — on any device.',
    'যেকোনো সময় ক্লাস': 'Learn any time',
    'লাইভ ক্লাস মিস করলেও রেকর্ডিং দেখে নিন': 'Missed a live class? Watch the recording',
    'কোর্স শেষে এক ক্লিকে ডাউনলোড করুন': 'Download it in one click when you finish',
    'যেকোনো সমস্যায় মেন্টর পাশে আছেন': 'Mentors are there whenever you are stuck',
    'অগ্রগতি ট্র্যাকিং': 'Progress tracking',
    'নিজের শেখার অগ্রগতি দেখুন প্রতিদিন': 'See how far you have come, every day',
    'অভিজ্ঞ মেন্টরদের সাথে শিখছেন হাজারো শিক্ষার্থী': 'Thousands of students learning with expert mentors',
    'লগইন': 'Log in',
    'সাইন আপ': 'Sign up',
    'আবার স্বাগতম!': 'Welcome back!',
    'আপনার অ্যাকাউন্টে লগইন করে শেখা চালিয়ে যান।': 'Log in to your account and keep learning.',
    'অথবা': 'or',
    'ইমেইল বা মোবাইল নম্বর': 'Email or mobile number',
    'পাসওয়ার্ড': 'Password',
    'আপনার পাসওয়ার্ড': 'Your password',
    'পাসওয়ার্ড দেখুন': 'Show password',
    'আমাকে মনে রাখুন': 'Remember me',
    'পাসওয়ার্ড ভুলে গেছেন?': 'Forgot password?',
    'লগইন করুন': 'Log in',
    'অ্যাকাউন্ট নেই?': 'No account yet?',
    'ফ্রি অ্যাকাউন্ট খুলুন': 'Create a free account',
    'নতুন অ্যাকাউন্ট খুলুন': 'Create your account',
    'মাত্র ১ মিনিটে ফ্রি রেজিস্ট্রেশন করে আজই শেখা শুরু করুন।': 'Sign up free in one minute and start learning today.',
    'পূর্ণ নাম': 'Full name',
    'কমপক্ষে ৬ অক্ষর': 'At least 6 characters',
    'পাসওয়ার্ড নিশ্চিত করুন': 'Confirm password',
    'আবার লিখুন': 'Type it again',
    'আমি সকল শর্তাবলি ও প্রাইভেসি পলিসি মেনে নিচ্ছি': 'I agree to the Terms and Privacy Policy',
    'অ্যাকাউন্ট তৈরি করুন': 'Create account',
    'আগে থেকেই অ্যাকাউন্ট আছে?': 'Already have an account?',
    'লগইনে ফিরে যান': 'Back to log in',
    'আপনার অ্যাকাউন্টের ইমেইল দিন, আমরা পাসওয়ার্ড রিসেট করার লিংক পাঠিয়ে দেব।': 'Enter your account email and we will send you a link to reset your password.',
    'রিসেট লিংক পাঠান': 'Send reset link',
    'সাহায্য দরকার?': 'Need help?',
    'আমাদের সাথে যোগাযোগ করুন': 'Contact us',
    'আপনি কীভাবে যোগ দিতে চান?': 'How do you want to join?',
    'অ্যাকাউন্টের ধরন': 'Account type',
    'কোর্সে ভর্তি হয়ে শিখতে চাই': 'I want to enroll and learn',
    'আমি শিক্ষার্থী': 'Student',
    'আমি শিক্ষক': 'Teacher',
    'মেন্টর হিসেবে ক্লাস নিতে চাই': 'I want to teach as a mentor',
    'শিক্ষক অ্যাকাউন্ট আমাদের টিম যাচাই করে চালু করবে।': 'Our team will verify and activate teacher accounts.',
    'যে বিষয়ে পড়াবেন': 'Subject you will teach',
    'শিক্ষকতার অভিজ্ঞতা': 'Teaching experience',
    'অফার খুঁজুন... যেমন: ঈদ, ব্ল্যাক ফ্রাইডে': 'Search offers... e.g. Eid, Black Friday',
    '৬০% পর্যন্ত ছাড়': 'Up to 60% off',
    'ফ্রি গিফট কোর্স': 'Free gift courses',
    'এক্সক্লুসিভ কুপন': 'Exclusive coupons',
    'সারা বছর জুড়ে': 'Year-round',
    'সিজনাল অফার': 'Seasonal Offers',
    'ব্ল্যাক ফ্রাইডে, বিজয় দিবস, ক্রিসমাস, ঈদ, পহেলা বৈশাখ — প্রতিটি উৎসবে থাকছে বিশেষ ছাড়, ফ্রি গিফট কোর্স আর এক্সক্লুসিভ কুপন কোড।': 'Black Friday, Victory Day, Christmas, Eid, Pohela Boishakh — every festival brings special discounts, free gift courses and exclusive coupon codes.',
    'সব সিজনাল অফার': 'All Seasonal Offers',
    'চলমান অফারে এখনই ভর্তি হোন, আসন্ন অফারের রিমাইন্ডার নিন — কোনো সুযোগই যেন মিস না হয়।': 'Enroll in a live offer now, or set a reminder for the next one — never miss a chance.',
    'অফারে জনপ্রিয় কোর্সগুলো': 'Popular Courses in the Offer',
    'চলমান অফারের কুপন কোড এই সব কোর্সেই কাজ করবে।': 'The live offer coupon code works on all of these courses.',
    'চেকআউটে কুপন বসালেই ছাড়সহ নতুন দাম দেখতে পাবেন।': 'Enter the coupon at checkout to see the discounted price.',
    'শিখুন, জানুন,': 'Learn, explore,',
    'এগিয়ে থাকুন': 'stay ahead',
    'ফ্রিল্যান্সিং, ডিজিটাল মার্কেটিং, ডিজাইন, ওয়েব ডেভেলপমেন্ট আর AI নিয়ে আমাদের অভিজ্ঞ মেন্টরদের লেখা টিপস, গাইড ও ক্যারিয়ার পরামর্শ।': 'Tips, guides and career advice on freelancing, digital marketing, design, web development and AI, written by our experienced mentors.',
    'লেখা খুঁজুন... যেমন: SEO, ফাইভার, এক্সেল': 'Search posts... e.g. SEO, Fiverr, Excel',
    'অভিজ্ঞ মেন্টরদের লেখা': 'Written by expert mentors',
    '৬টি বিষয়': '6 topics',
    'প্রতি সপ্তাহে নতুন লেখা': 'New posts every week',
    'এই নামে কোনো লেখা পাওয়া যায়নি।': 'No posts match your search.',
    'সব লেখা দেখুন': 'Show all posts',
    'নতুন লেখা সবার আগে পেতে সাবস্ক্রাইব করুন': 'Subscribe to get new posts first',
    'প্রতি সপ্তাহে ক্যারিয়ার টিপস, ফ্রি রিসোর্স আর অফারের খবর সরাসরি আপনার ইনবক্সে।': 'Career tips, free resources and offer news in your inbox every week.',
    'আপনার ইমেইল লিখুন': 'Enter your email',
    'ইমেইল': 'Email',
    'সাবস্ক্রাইব': 'Subscribe',
    'সব লেখা পড়ুন': 'Read all posts',
    'আমাদের সাথে': 'Get in',
    'কথা বলুন': 'touch',
    'কোর্স, ভর্তি, পেমেন্ট বা ফ্রি সেমিনার — যেকোনো প্রশ্নে আমাদের টিম আপনাকে সাহায্য করতে প্রস্তুত। কল করুন, মেসেজ দিন অথবা সরাসরি ক্যাম্পাসে চলে আসুন।': 'Courses, admission, payment or a free seminar — our team is ready to help with any question. Call, send a message or visit our campus.',
    '৩০ মিনিটের মধ্যে উত্তর': 'Reply within 30 minutes',
    'ফ্রি ক্যারিয়ার কাউন্সেলিং': 'Free career counselling',
    'উত্তরা, ঢাকা': 'Uttara, Dhaka',
    'কল করুন': 'Call us',
    'সকাল ১০টা থেকে রাত ৮টা': '10 AM to 8 PM',
    'এখনই কল করুন': 'Call now',
    'হোয়াটসঅ্যাপ': 'WhatsApp',
    'মেসেজ দিন, দ্রুত উত্তর পাবেন': 'Message us for a quick reply',
    'চ্যাট শুরু করুন': 'Start a chat',
    'ইমেইল করুন': 'Email us',
    '২৪ ঘণ্টার মধ্যে উত্তর দেওয়া হয়': 'We reply within 24 hours',
    'ইমেইল পাঠান': 'Send an email',
    'ক্যাম্পাসে আসুন': 'Visit our campus',
    'ম্যাপে দেখুন': 'View on map',
    'মেসেজ পাঠান': 'Send a message',
    'আপনার প্রশ্নটি লিখে পাঠান': 'Write to us with your question',
    'নিচের ফর্মটি পূরণ করুন, আমাদের একজন কাউন্সেলর শীঘ্রই আপনাকে কল করবেন।': 'Fill in the form below and one of our counsellors will call you soon.',
    'আপনার নাম': 'Your name',
    'পূর্ণ নাম লিখুন': 'Enter your full name',
    'মোবাইল নম্বর': 'Mobile number',
    '০১XXXXXXXXX': '01XXXXXXXXX',
    'বিষয়': 'Subject',
    'আপনার মেসেজ': 'Your message',
    'কোন কোর্স বা বিষয়ে জানতে চান, লিখুন...': 'Tell us which course or topic you want to know about...',
    'আপনার তথ্য সম্পূর্ণ গোপন রাখা হবে।': 'Your information is kept completely private.',
    'প্রযুক্তির পাঠশালার সাপোর্ট টিম': 'Projuktir Pathshala support team',
    'সাপোর্ট টিম': 'Support team',
    'সবসময় আপনার পাশে': 'Always by your side',
    'অফিস সময়': 'Office hours',
    'শনিবার – বৃহস্পতিবার': 'Saturday – Thursday',
    'সকাল ১০টা – রাত ৮টা': '10 AM – 8 PM',
    'শুক্রবার': 'Friday',
    'বন্ধ': 'Closed',
    'অনলাইন সাপোর্ট': 'Online support',
    'প্রতিদিন': 'Every day',
    'সোশ্যাল মিডিয়ায় আমরা': 'Find us on social media',
    'আমাদের ক্যাম্পাস': 'Our campus',
    'উত্তরা সেক্টর ০৬-এ আমাদের আধুনিক ক্লাসরুম ও কম্পিউটার ল্যাব। আসার আগে কল করে নিলে কাউন্সেলর আপনার জন্য অপেক্ষা করবেন।': 'Our modern classrooms and computer lab are in Uttara Sector 06. Call before you come and a counsellor will be waiting for you.',
    'প্রযুক্তির পাঠশালা ইনস্টিটিউট': 'Projuktir Pathshala Institute',
    'দিকনির্দেশনা নিন': 'Get directions',
    'সরাসরি যোগাযোগ': 'Direct contact',
    'ফর্ম পূরণ করতে চান না? সরাসরি কথা বলুন': 'Rather not fill in a form? Talk to us directly',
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
    blog: {
        bn: 'ব্লগ | প্রযুক্তির পাঠশালা ইনস্টিটিউট',
        en: 'Blog | Projuktir Pathshala Institute',
    },
    post: {
        bn: 'ব্লগ | প্রযুক্তির পাঠশালা ইনস্টিটিউট',
        en: 'Blog | Projuktir Pathshala Institute',
    },
    auth: {
        bn: 'লগইন / সাইন আপ | প্রযুক্তির পাঠশালা ইনস্টিটিউট',
        en: 'Log in / Sign up | Projuktir Pathshala Institute',
    },
    contact: {
        bn: 'যোগাযোগ | প্রযুক্তির পাঠশালা ইনস্টিটিউট',
        en: 'Contact Us | Projuktir Pathshala Institute',
    },
    about: {
        bn: 'আমাদের সম্পর্কে | প্রযুক্তির পাঠশালা ইনস্টিটিউট',
        en: 'About Us | Projuktir Pathshala Institute',
    },
    feedback: {
        bn: 'ফিডব্যাক | প্রযুক্তির পাঠশালা ইনস্টিটিউট',
        en: 'Feedback | Projuktir Pathshala Institute',
    },
    reviews: {
        bn: 'শিক্ষার্থীদের রিভিউ | প্রযুক্তির পাঠশালা ইনস্টিটিউট',
        en: 'Student Reviews | Projuktir Pathshala Institute',
    },
    mentors: {
        bn: 'আমাদের মেন্টর | প্রযুক্তির পাঠশালা ইনস্টিটিউট',
        en: 'Our Mentors | Projuktir Pathshala Institute',
    },
    mentor: {
        bn: 'মেন্টর প্রোফাইল | প্রযুক্তির পাঠশালা ইনস্টিটিউট',
        en: 'Mentor Profile | Projuktir Pathshala Institute',
    },
    legal: {
        bn: 'নীতিমালা | প্রযুক্তির পাঠশালা ইনস্টিটিউট',
        en: 'Policies | Projuktir Pathshala Institute',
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
    { id: 'live',    icon: 'fa-tower-broadcast', color: '#e3242b', bn: 'অনলাইন',       en: 'Online' },
    { id: 'offline', icon: 'fa-school',          color: '#0f5fb4', bn: 'অফলাইন',       en: 'Offline' },
    { id: 'video',   icon: 'fa-circle-play',     color: '#0b1424', bn: 'রেকর্ডেড',       en: 'Recorded' },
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
    if (document.getElementById('blogGrid')) initBlogPage();
    if (document.getElementById('postPage')) initPostPage();
    if (document.getElementById('contactForm')) initContactPage();
    if (document.getElementById('newsForm')) initNewsletter();
    if (document.getElementById('auth')) initAuthPage();
    document.querySelectorAll('.hero-search').forEach(initLiveSearch);
    renderAccountBtn();
    document.addEventListener('langchange', renderAccountBtn);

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
                if (!hay.includes(q) && courseScore(c, q) < SRCH_MIN) return false;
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
    { course: 1, name: {"bn": "নাসরিন সুলতানা", "en": "Nasrin Sultana"}, bn: "নিজের অনলাইন পোশাকের ব্যবসার জন্য ফেসবুক মার্কেটিং শিখতে এসেছিলাম। এখন নিজেই বিজ্ঞাপন চালাই, আর আগের চেয়ে অর্ডার প্রায় দ্বিগুণ।", en: "I came to learn Facebook marketing for my online clothing shop. Now I run the ads myself and orders have nearly doubled.", result: {"bn": "অনলাইন ব্যবসায় দ্বিগুণ অর্ডার", "en": "Doubled online orders"} },
    { course: 1, name: {"bn": "ইমরান কবির", "en": "Imran Kabir"}, bn: "SEO আর ইমেইল মার্কেটিংয়ের ক্লাসগুলো একদম বাস্তব কাজের মতো ছিল। কোর্স শেষ হওয়ার আগেই Upwork-এ প্রথম ক্লায়েন্ট পেয়েছি।", en: "The SEO and email marketing classes felt just like real work. I got my first Upwork client before the course even ended.", result: {"bn": "Upwork-এ প্রথম ক্লায়েন্ট", "en": "First Upwork client"} },
    { course: 2, name: {"bn": "তাসনিম জাহান", "en": "Tasnim Jahan"}, bn: "Illustrator-এর টুলগুলো আগে খুব কঠিন মনে হতো। প্রতিটা ক্লাসে ছোট ছোট প্রজেক্ট দিয়ে শেখানো হয়েছে, এখন একটা প্রিন্টিং প্রেসে ডিজাইনার হিসেবে কাজ করছি।", en: "Illustrator used to feel very hard. Every class taught through small projects, and now I work as a designer at a printing press.", result: {"bn": "প্রিন্টিং প্রেসে ডিজাইনার", "en": "Designer at a printing press"} },
    { course: 2, name: {"bn": "রিয়াদ হাসান", "en": "Riad Hasan"}, bn: "ক্লাসের সময় অফিস থাকায় রেকর্ডেড ক্লাসই ভরসা ছিল। রাতে দেখে অনুশীলন করতাম, সাপোর্ট সেশনে প্রশ্ন করতাম। এখন পার্ট-টাইম ফ্রিল্যান্সিং করছি।", en: "Work clashed with class times, so the recordings were my lifeline. I practised at night and asked questions in support sessions. Now I freelance part-time.", result: {"bn": "পার্ট-টাইম ফ্রিল্যান্সার", "en": "Part-time freelancer"} },
    { course: 3, name: {"bn": "জুবায়ের আলম", "en": "Zubayer Alam"}, bn: "React আর Node.js দুটোই প্রজেক্ট বানিয়ে শিখেছি। কোড রিভিউতে মেন্টরের ফিডব্যাক খুব কাজে লেগেছে, এখন একটা স্টার্টআপে ইন্টার্নশিপ করছি।", en: "I learned React and Node.js by building projects. The mentor’s code reviews helped a lot, and I am now interning at a startup.", result: {"bn": "স্টার্টআপে ইন্টার্নশিপ", "en": "Startup internship"} },
    { course: 3, name: {"bn": "মারিয়া রহমান", "en": "Maria Rahman"}, bn: "প্রোগ্রামিংয়ে একদম নতুন ছিলাম। HTML থেকে শুরু করে ধীরে ধীরে পুরো MERN অ্যাপ বানাতে পেরেছি। কোর্স শেষেও সাপোর্ট গ্রুপে সাহায্য পাই।", en: "I was completely new to programming. Starting from HTML, I gradually built a full MERN app. I still get help in the support group after the course.", result: {"bn": "নিজের প্রথম ওয়েব অ্যাপ", "en": "My first web app"} },
    { course: 13, name: {"bn": "সাদিয়া আফরিন", "en": "Sadia Afrin"}, bn: "ইউজার রিসার্চ থেকে প্রোটোটাইপ পর্যন্ত পুরো প্রক্রিয়া হাতে-কলমে শিখেছি। কেস স্টাডিগুলো দেখিয়েই একটা সফটওয়্যার ফার্মে চাকরি পেয়েছি।", en: "I learned the whole process hands-on, from user research to prototype. My case studies landed me a job at a software firm.", result: {"bn": "সফটওয়্যার ফার্মে চাকরি", "en": "Hired at a software firm"} },
    { course: 13, name: {"bn": "আবির চৌধুরী", "en": "Abir Chowdhury"}, bn: "ক্যাম্পাসের ল্যাবে বসে মেন্টরের সাথে সরাসরি কাজ করার অভিজ্ঞতা দারুণ ছিল। Figma-তে এখন যেকোনো অ্যাপের ডিজাইন আত্মবিশ্বাসের সাথে করি।", en: "Working right beside the mentor in the campus lab was a great experience. I now design any app in Figma with confidence.", result: {"bn": "আত্মবিশ্বাসী UI ডিজাইনার", "en": "Confident UI designer"} },
    { course: 11, name: {"bn": "শাহরিয়ার ইসলাম", "en": "Shahriar Islam"}, bn: "ChatGPT আর অটোমেশন টুল দিয়ে কাস্টমারের প্রশ্নের উত্তর দেওয়া অটোমেট করেছি। আমাদের ছোট ব্যবসায় এখন অনেক সময় বাঁচে।", en: "I automated replies to customer questions with ChatGPT and automation tools. Our small business now saves a lot of time.", result: {"bn": "ব্যবসায় অটোমেশন", "en": "Business automation"} },
    { course: 11, name: {"bn": "নুসরাত জেরিন", "en": "Nusrat Jerin"}, bn: "কোডিং না জেনেও AI এজেন্ট বানানো যায়, এটা এই কোর্সেই শিখেছি। এখন ফ্রিল্যান্সিংয়ে অটোমেশনের কাজ নিচ্ছি।", en: "This course showed me you can build AI agents without knowing how to code. I now take automation jobs as a freelancer.", result: {"bn": "অটোমেশন ফ্রিল্যান্সার", "en": "Automation freelancer"} },
];

const RV_SHORT = { 1: 'Digital Marketing', 2: 'Graphic Design', 3: 'MERN Stack', 4: 'SEO', 6: 'Spoken English', 8: 'Video Editing', 9: 'Python', 11: 'AI Automation', 13: 'UI/UX Design' };
const RV_T = {
    bn: { prev: 'আগের রিভিউ', next: 'পরের রিভিউ', all: 'সব কোর্স' },
    en: { prev: 'Previous review', next: 'Next review', all: 'All' },
};
const reviewItems = () => REVIEWS.map(r => ({ ...r, c: COURSES.find(c => c.id === r.course) })).filter(r => r.c);
function reviewCard(r, clone) {
    const name = Lng(r.name);
    const face = r.img
        ? `<img src="${RV_FACE(r.img)}" alt="${name}" loading="lazy">`
        : `<span class="sr-ini">${name.charAt(0)}</span>`;
    return `
        <article class="sr-card"${clone ? ' aria-hidden="true"' : ''}>
            <div class="sr-card-top">
                <span class="sr-quote"><i class="fa-solid fa-quote-left"></i></span>
                <span class="stars" aria-label="5/5">${'<i class="fa-solid fa-star"></i>'.repeat(5)}</span>
            </div>
            <p class="sr-text">${Lng(r)}</p>
            <div class="sr-person">
                <span class="sr-avatar">${face}</span>
                <div>
                    <b>${name}</b>
                    <span class="sr-role">${Lng(r.result)}</span>
                    <span class="sr-course">${r.c.title}</span>
                </div>
            </div>
        </article>`;
}
// "All courses" first, then each course that has reviews (most reviews first)
function reviewTabs(el, items, active) {
    const counts = new Map();
    items.forEach(r => counts.set(r.course, (counts.get(r.course) || 0) + 1));
    const ids = [...counts.keys()].sort((a, b) => counts.get(b) - counts.get(a));
    el.innerHTML = [0, ...ids].map(id => {
        const label = id ? (RV_SHORT[id] || COURSES.find(c => c.id === id).title) : RV_T[currentLang].all;
        return `<button type="button" role="tab" class="sr-tab${id === active ? ' active' : ''}" data-course="${id}" aria-selected="${id === active}">${label}<span>${digits(id ? counts.get(id) : items.length)}</span></button>`;
    }).join('');
}

function initReviews() {
    const root = document.getElementById('srCarousel');
    const tabs = document.getElementById('srTabs');
    const more = document.getElementById('srMore');
    const all = reviewItems();
    let filter = 0, items = all, n = 0, loop = false, index = 0, busy = false, track;

    const per = () => parseInt(getComputedStyle(root).getPropertyValue('--per'), 10) || 1;
    // distance between two neighbouring cards, so the step always matches the real layout
    const step = () => track.children[1].getBoundingClientRect().left - track.children[0].getBoundingClientRect().left;
    const place = animate => {
        if (!loop) return;
        track.classList.toggle('anim', animate);
        track.style.transform = `translateX(${-index * step()}px)`;
    };
    const go = to => { if (!loop || busy) return; busy = true; index = to; place(true); };

    const render = () => {
        const t = RV_T[currentLang];
        items = filter ? all.filter(r => r.course === filter) : all;
        n = items.length; loop = n > per(); index = n; busy = false;
        if (tabs) reviewTabs(tabs, all, filter);
        if (more) more.href = filter ? `reviews.html?course=${filter}` : 'reviews.html';
        root.classList.toggle('static', !loop);
        const real = items.map(r => reviewCard(r, false)).join('');
        const copy = items.map(r => reviewCard(r, true)).join('');
        root.innerHTML = loop ? `
            <button type="button" class="sr-arrow prev" aria-label="${t.prev}"><i class="fa-solid fa-arrow-left"></i></button>
            <div class="sr-viewport"><div class="sr-track">${copy}${real}${copy}</div></div>
            <button type="button" class="sr-arrow next" aria-label="${t.next}"><i class="fa-solid fa-arrow-right"></i></button>`
            : `<div class="sr-viewport"><div class="sr-track">${real}</div></div>`;
        track = root.querySelector('.sr-track');
        if (!loop) return;
        track.addEventListener('transitionend', e => {
            if (e.target !== track) return;
            if (index >= 2 * n) index -= n;
            if (index < n) index += n;
            place(false);
            busy = false;
        });
        place(false);
    };

    tabs?.addEventListener('click', e => {
        const b = e.target.closest('.sr-tab'); if (!b) return;
        filter = +b.dataset.course; render(); restart();
    });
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

    // a wider or narrower screen can turn the loop on or off
    window.addEventListener('resize', () => { if ((n > per()) !== loop) render(); else place(false); });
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
   Card photos: images/offers/<id>.jpg (free photos from Unsplash, Unsplash License).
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
                copied: c => `কুপন কোড ${c} কপি হয়েছে!`, empty: 'এই নামে কোনো অফার পাওয়া যায়নি।', reminded: 'রিমাইন্ডার সেট হয়েছে', remindOn: 'অফার শুরু হলে আপনাকে মনে করিয়ে দেওয়া হবে 🔔', remindOff: 'রিমাইন্ডার বাদ দেওয়া হয়েছে',
        spotNext: 'পরবর্তী অফার', codeSoon: 'কুপন খুলবে প্রথম দিন',
        months: ['জানুয়ারি', 'ফেব্রুয়ারি', 'মার্চ', 'এপ্রিল', 'মে', 'জুন', 'জুলাই', 'আগস্ট', 'সেপ্টেম্বর', 'অক্টোবর', 'নভেম্বর', 'ডিসেম্বর'],
    },
    en: {
        live: 'Live now', soon: 'Coming soon', ended: 'Ended', all: 'All offers',
        off: 'OFF', upto: 'off, up to', endsIn: 'Offer ends in', startsIn: 'Offer starts in',
        d: 'Days', h: 'Hours', m: 'Mins', s: 'Secs', copy: 'Copy',
        grab: 'Enroll with offer', remind: 'Get a reminder', endedNote: 'Coupon expired', nextYear: 'Back next year',
                copied: c => `Coupon code ${c} copied!`, empty: 'No offers match your search.', reminded: 'Reminder set', remindOn: 'We will remind you when this offer starts 🔔', remindOff: 'Reminder removed',
        spotNext: 'Next offer', codeSoon: 'Coupon opens on day one',
        months: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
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

// Every occurrence of an offer around today: the running one, the next one and the latest finished one.
function offerOcc(o, now = new Date()) {
    const y = bdParts(now).y, occ = [];
    for (let yr = y - 1; yr <= y + 1; yr++) {
        const w = o.when(yr);
        if (w) occ.push({ s: new Date(w[0] + 'T00:00:00+06:00'), e: new Date(w[1] + 'T23:59:59+06:00') });
    }
    return {
        run: occ.find(x => x.s <= now && now <= x.e),
        next: occ.filter(x => x.s > now).sort((a, b) => a.s - b.s)[0],
        past: occ.filter(x => x.e < now).sort((a, b) => b.e - a.e)[0],
    };
}
const OFFERS_SHOWN = 6, OFFERS_ENDED = 3;   // the offers page lists 6 running/upcoming offers + the 3 that ended last

function initOffersPage() {
    const $ = id => document.getElementById(id);
    const T = () => OFT[currentLang];
    let filter = 'all', q = '';
    const hit = o => !q || [o.code, o.bn.name, o.en.name, o.bn.tag, o.en.tag, ...o.bn.perks, ...o.en.perks].join(' ').toLowerCase().includes(q);
    const remindSet = () => new Set(JSON.parse(localStorage.getItem('pp-remind') || '[]'));
    const bellBtn = (o, cls) => { const on = remindSet().has(o.id); return `<button class="btn ${cls} js-remind${on ? ' on' : ''}" data-id="${o.id}"><i class="fa-${on ? 'solid' : 'regular'} fa-bell"></i> ${on ? T().reminded : T().remind}</button>`; };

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

    const list = (all = false) => {
        const now = new Date();
        const rows = OFFERS.map(o => ({ o, ...offerOcc(o, now) }));
        // the 3 offers that finished most recently (and are not running again right now)
        const ended = rows.filter(r => !r.run && r.past).sort((a, b) => b.past.e - a.past.e).slice(0, OFFERS_ENDED)
            .map(r => ({ o: r.o, x: { ...r.past, st: 'ended' } }));
        const taken = new Set(ended.map(r => r.o.id));
        // then the next 6: running offers first (ending soonest), then upcoming ones (starting soonest)
        const active = rows.filter(r => !taken.has(r.o.id) && (r.run || r.next))
            .map(r => ({ o: r.o, x: r.run ? { ...r.run, st: 'live' } : { ...r.next, st: 'soon' } }))
            .sort((a, b) => (a.x.st === 'live' ? 0 : 1) - (b.x.st === 'live' ? 0 : 1) || (a.x.st === 'live' ? a.x.e - b.x.e : a.x.s - b.x.s))
            .slice(0, OFFERS_SHOWN);
        return [...active, ...ended].filter(r => all || hit(r.o));
    };

    function card({ o, x }, i) {
        const t = T(), L = o[currentLang];
        const at = x.st === 'live' ? x.e : x.s;
        const cd = x.st === 'ended' ? '' : `<div class="of-cd"><span class="lbl">${x.st === 'live' ? t.endsIn : t.startsIn}</span><span class="of-cd-v" data-at="${+at}" style="display:contents">${cdSmall(at)}</span></div>`;
        const foot = x.st === 'live'
            ? `${codeBtn(o)}<a href="courses.html" class="btn btn-accent">${t.grab} <i class="fa-solid fa-arrow-right"></i></a>`
            : x.st === 'soon'
                ? `<span class="of-note"><i class="fa-solid fa-lock"></i> ${t.codeSoon}</span>${bellBtn(o, 'btn-soft')}`
                : `<span class="of-note"><i class="fa-solid fa-ban"></i> ${t.endedNote}</span><span class="of-note" style="margin-left:auto"><i class="fa-solid fa-rotate"></i> ${t.nextYear}</span>`;
        return `
        <article class="of-card ${x.st}" id="of-${o.id}" style="${vars(o)};animation-delay:${(i % 6) * 60}ms">
            <div class="of-banner">
                <img class="of-banner-img" src="images/offers/${o.id}.jpg" alt="" loading="lazy">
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
            <div>
                <div class="of-spot-kicker"><span class="of-st ${x.st}">${live ? t.live : t.spotNext}</span><span><i class="fa-regular fa-calendar"></i> ${range(x.s, x.e)}</span></div>
                <h2>${L.name}</h2>
                <p class="of-tagline">${L.tag}</p>
                <ul class="tick-list">${L.perks.map(p => `<li>${p}</li>`).join('')}</ul>
                <div class="of-actions">
                    ${live ? `${codeBtn(o)}<a href="courses.html" class="btn btn-white">${t.grab} <i class="fa-solid fa-arrow-right"></i></a>` : bellBtn(o, 'btn-white')}
                </div>
            </div>
            <div class="of-spot-photo ph-${o.id}"><img src="images/offers/${o.id}.jpg" alt="${L.name}"></div>
            <div class="of-spot-side">
                <div><div class="of-big">${offTxt(o)}</div><div class="of-big-label">${o.upto ? t.upto : t.off}</div></div>
                <div class="of-cd-title">${live ? t.endsIn : t.startsIn}</div>
                <div class="of-cd-big of-cd-v" data-at="${+at}" data-big>${cdBig(at)}</div>
            </div>
        </div>`;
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

    function renderCourses() {
        const picks = COURSES.filter(c => c.price > 0).sort((a, b) => b.students - a.students).slice(0, 8);
        $('ofCourses').innerHTML = picks.map(courseCard).join('');
    }

    function render() {
        const rows = list();
        renderSpot(list(true)); renderTabs(rows); renderGrid(rows); renderCourses();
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
        const bell = e.target.closest('.js-remind');
        if (bell) {
            const set = remindSet(), id = bell.dataset.id, on = !set.has(id);
            on ? set.add(id) : set.delete(id);
            localStorage.setItem('pp-remind', JSON.stringify([...set]));
            renderGrid(list()); renderSpot(list(true));
            showToast(on ? T().remindOn : T().remindOff);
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

    // search: matches name, tagline, perks and coupon in both languages
    const input = $('offerSearch');   // optional: the page may have no search box
    if (input) {
        const runSearch = () => { q = input.value.trim().toLowerCase(); const rows = list(); renderTabs(rows); renderGrid(rows); };
        input.addEventListener('input', runSearch);
        $('offerSearchForm').addEventListener('submit', () => {
            runSearch();
            document.getElementById('all-offers').scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    }

    document.addEventListener('langchange', render);
    render();
}


/* =========================================================
   BLOG — posts, authors and categories (blog.html + post.html)
   Photos: images/blog (free photos from Unsplash, Unsplash License)
   ========================================================= */
const BLOG_CATS = [
    { id: 'ai',        icon: 'fa-microchip',      bn: 'এআই ও প্রযুক্তি',      en: 'AI & Technology' },
    { id: 'freelance', icon: 'fa-laptop-house',   bn: 'ফ্রিল্যান্সিং',         en: 'Freelancing' },
    { id: 'marketing', icon: 'fa-bullhorn',       bn: 'ডিজিটাল মার্কেটিং',      en: 'Digital Marketing' },
    { id: 'design',    icon: 'fa-pen-nib',        bn: 'ডিজাইন',               en: 'Design' },
    { id: 'web',       icon: 'fa-code',           bn: 'ওয়েব ডেভেলপমেন্ট',      en: 'Web Development' },
    { id: 'career',    icon: 'fa-graduation-cap', bn: 'ক্যারিয়ার ও পড়াশোনা',   en: 'Career & Study' },
];

const BLOG_AUTHORS = {
    hasan:  { img: 'images/mentors/hasanul-islam-khan.webp', bn: { name: 'হাসানুল ইসলাম খান', role: 'কম্পিউটার বেসিক ইন্সট্রাক্টর', bio: 'নতুনদের কম্পিউটার, অফিস অ্যাপ্লিকেশন আর প্রোডাক্টিভিটি শেখান। জটিল বিষয় সহজ ভাষায় বোঝাতে ভালোবাসেন।' }, en: { name: 'Hasanul Islam Khan', role: 'Computer Basic Instructor', bio: 'Teaches beginners computers, office applications and productivity, and loves explaining hard things in simple words.' } },
    nipa:   { img: 'images/mentors/nipa-manda.png', bn: { name: 'নিপা মানদা', role: 'সিনিয়র গ্রাফিক ডিজাইন ইন্সট্রাক্টর', bio: 'ব্র্যান্ডিং ও UI/UX ডিজাইনে দীর্ঘ অভিজ্ঞতা। দেশি-বিদেশি ক্লায়েন্টের সাথে কাজ করেছেন, শিক্ষার্থীদের পোর্টফোলিও গড়তে সাহায্য করেন।' }, en: { name: 'Nipa Manda', role: 'Sr. Graphic Design Instructor', bio: 'Long experience in branding and UI/UX. Has worked with local and overseas clients and helps students build portfolios.' } },
    shovon: { img: 'images/mentors/shovon-sinha.webp', bn: { name: 'সোভন সিনহা', role: 'ওয়ার্ডপ্রেস ইন্সট্রাক্টর', bio: 'শতাধিক ওয়ার্ডপ্রেস ওয়েবসাইট তৈরি করেছেন। কোডিং ছাড়াই প্রফেশনাল সাইট বানানো শেখান।' }, en: { name: 'Shovon Sinha', role: 'WordPress Instructor', bio: 'Has built over a hundred WordPress websites and teaches how to make professional sites without coding.' } },
    belal:  { img: 'images/mentors/belal-hossain.webp', bn: { name: 'বেলাল হোসেন', role: 'ডিজিটাল মার্কেটিং ইন্সট্রাক্টর', bio: 'SEO, সোশ্যাল মিডিয়া আর পেইড অ্যাডে হাতে-কলমে কাজ করেন। ছোট ব্যবসাকে অনলাইনে বড় করার কৌশল শেখান।' }, en: { name: 'Belal Hossain', role: 'Digital Marketing Instructor', bio: 'Works hands-on with SEO, social media and paid ads, and teaches small businesses how to grow online.' } },
};

const BLOG_POSTS = [
    { id: 'wordpress-site', cat: 'web', author: 'shovon', date: '2026-12-10', mins: 7, course: 19,
      bn: { title: 'কোডিং ছাড়াই ওয়ার্ডপ্রেসে প্রথম ওয়েবসাইট বানানোর সহজ গাইড',
            excerpt: 'ডোমেইন কেনা থেকে থিম বসানো পর্যন্ত — এক দিনেই নিজের প্রফেশনাল ওয়েবসাইট দাঁড় করানোর ধাপগুলো।',
            intro: 'নিজের ব্যবসা, পোর্টফোলিও বা ব্লগের জন্য ওয়েবসাইট বানাতে এখন প্রোগ্রামার হওয়া লাগে না। ওয়ার্ডপ্রেস দিয়ে কয়েক ঘণ্টাতেই একটি সুন্দর, মোবাইল-ফ্রেন্ডলি সাইট তৈরি করা যায়।',
            sections: [['ডোমেইন ও হোস্টিং বেছে নিন', 'ছোট ও মনে রাখার মতো একটি ডোমেইন নাম নিন। হোস্টিং কেনার সময় দেখুন সেখানে এক ক্লিকে ওয়ার্ডপ্রেস ইনস্টলের সুবিধা আর ফ্রি SSL আছে কি না।'],
                       ['সঠিক থিম বসান', 'হালকা ও দ্রুত লোড হয় এমন থিম বেছে নিন। Astra বা Kadence-এর মতো থিমে রেডিমেড ডিজাইন থাকে, শুধু লেখা আর ছবি বদলালেই চলে।'],
                       ['জরুরি প্লাগইনগুলো যোগ করুন', 'নিরাপত্তা, ব্যাকআপ, SEO আর কন্টাক্ট ফর্মের জন্য একটি করে ভালো প্লাগইন যথেষ্ট। অপ্রয়োজনীয় প্লাগইন সাইটকে ধীর করে দেয়।']],
            tips: ['প্রতি সপ্তাহে সাইটের ব্যাকআপ রাখুন', 'ছবি আপলোডের আগে সাইজ কমিয়ে নিন', 'থিম ও প্লাগইন নিয়মিত আপডেট করুন', 'মোবাইলে সাইট কেমন দেখায় তা অবশ্যই যাচাই করুন'],
            quote: 'ভালো ওয়েবসাইট মানে জটিল ডিজাইন নয় — দ্রুত, পরিষ্কার আর সহজে ব্যবহারযোগ্য সাইট।',
            outro: 'প্রথম সাইটটি নিখুঁত হবে না, আর সেটাই স্বাভাবিক। বানাতে বানাতেই আপনি শিখবেন, আর কয়েকটি প্রজেক্টের পর ক্লায়েন্টের জন্যও কাজ করতে পারবেন।',
            tags: ['ওয়ার্ডপ্রেস', 'ওয়েবসাইট', 'নো-কোড', 'থিম'] },
      en: { title: 'A Simple Guide to Building Your First WordPress Website Without Coding',
            excerpt: 'From buying a domain to installing a theme — the steps to launch a professional website in a single day.',
            intro: 'You no longer need to be a programmer to build a website for your business, portfolio or blog. With WordPress you can make a clean, mobile-friendly site in a few hours.',
            sections: [['Choose a domain and hosting', 'Pick a short, memorable domain name. When buying hosting, check for one-click WordPress install and free SSL.'],
                       ['Install the right theme', 'Choose a light, fast-loading theme. Themes like Astra or Kadence come with ready-made designs — just change the text and images.'],
                       ['Add the essential plugins', 'One good plugin each for security, backups, SEO and contact forms is enough. Unneeded plugins slow your site down.']],
            tips: ['Back up your site every week', 'Shrink images before uploading', 'Keep themes and plugins updated', 'Always check how the site looks on mobile'],
            quote: 'A good website is not a complicated design — it is a fast, clean and easy-to-use site.',
            outro: 'Your first site will not be perfect, and that is normal. You learn by building, and after a few projects you can start working for clients.',
            tags: ['WordPress', 'Website', 'No-code', 'Themes'] } },

    { id: 'design-portfolio', cat: 'design', author: 'nipa', date: '2026-12-08', mins: 6, course: 2,
      bn: { title: 'নতুনদের জন্য গ্রাফিক ডিজাইন পোর্টফোলিও তৈরির টিপস',
            excerpt: 'ক্লায়েন্ট আগে আপনার কাজ দেখে, তারপর সিদ্ধান্ত নেয়। কীভাবে অল্প কাজ দিয়েও শক্তিশালী পোর্টফোলিও বানাবেন।',
            intro: 'ডিজাইনারের সবচেয়ে বড় পরিচয় তার পোর্টফোলিও। সার্টিফিকেটের চেয়েও ক্লায়েন্ট বেশি গুরুত্ব দেয় আপনি আগে কী ধরনের কাজ করেছেন তার ওপর।',
            sections: [['পরিমাণ নয়, মান দেখান', 'বিশটি সাধারণ কাজের চেয়ে ছয়টি দারুণ কাজ অনেক বেশি কার্যকর। যে কাজগুলো নিয়ে আপনি সবচেয়ে বেশি গর্বিত, শুধু সেগুলোই রাখুন।'],
                       ['প্রতিটি কাজের গল্প বলুন', 'শুধু ছবি নয় — সমস্যা কী ছিল, আপনি কীভাবে ভেবেছেন আর ফলাফল কী হলো তা দুই-তিন লাইনে লিখুন। এতে আপনার চিন্তার ধরন বোঝা যায়।'],
                       ['নিজেই প্রজেক্ট তৈরি করুন', 'ক্লায়েন্ট না থাকলেও কাল্পনিক ব্র্যান্ডের লোগো, পোস্টার বা সোশ্যাল মিডিয়া ডিজাইন করুন। এগুলোও পোর্টফোলিওতে রাখা যায়।']],
            tips: ['Behance ও Dribbble-এ প্রোফাইল খুলুন', 'মকআপ ব্যবহার করে কাজ বাস্তব করে দেখান', 'একই স্টাইলের কাজ পাশাপাশি সাজান', 'প্রতি তিন মাসে পোর্টফোলিও আপডেট করুন'],
            quote: 'আপনার পোর্টফোলিও এমন হোক, যেটা দেখে ক্লায়েন্ট বলে — ঠিক এমনটাই আমার দরকার।',
            outro: 'পোর্টফোলিও কখনো শেষ হয় না, এটা আপনার দক্ষতার সাথে সাথে বড় হয়। আজই একটি নতুন প্রজেক্ট শুরু করুন।',
            tags: ['গ্রাফিক ডিজাইন', 'পোর্টফোলিও', 'Behance', 'ক্লায়েন্ট'] },
      en: { title: 'Tips for Building a Graphic Design Portfolio as a Beginner',
            excerpt: 'Clients look at your work before they decide. How to build a strong portfolio even with only a few projects.',
            intro: 'A designer’s biggest introduction is the portfolio. Clients care more about what you have made than about your certificates.',
            sections: [['Show quality, not quantity', 'Six great pieces beat twenty ordinary ones. Keep only the work you are most proud of.'],
                       ['Tell the story of each piece', 'Not just images — write two or three lines on the problem, how you thought about it and the result. It shows how you think.'],
                       ['Create your own projects', 'Even without clients, design logos, posters or social media posts for an imaginary brand. These belong in a portfolio too.']],
            tips: ['Open Behance and Dribbble profiles', 'Use mockups to show work in real life', 'Group work with the same style together', 'Update your portfolio every three months'],
            quote: 'Make a portfolio that makes a client say — this is exactly what I need.',
            outro: 'A portfolio is never finished; it grows with your skills. Start a new project today.',
            tags: ['Graphic Design', 'Portfolio', 'Behance', 'Clients'] } },

    { id: 'ai-future', cat: 'ai', author: 'hasan', date: '2026-12-03', mins: 8, course: 11, featured: true,
      bn: { title: 'AI প্রযুক্তির ভবিষ্যৎ: নতুন ট্রেন্ড ও সম্ভাবনা',
            excerpt: 'কীভাবে AI আমাদের কাজ, শেখা আর যোগাযোগের ধরন বদলে দিচ্ছে, আর সামনে কী অপেক্ষা করছে।',
            intro: 'কয়েক বছর আগেও AI ছিল শুধু গবেষণাগারের বিষয়। আজ মোবাইলের কিবোর্ড থেকে অফিসের রিপোর্ট পর্যন্ত সবখানে AI কাজ করছে, আর এই পরিবর্তন সবে শুরু।',
            sections: [['কাজের ধরন বদলে দিচ্ছে AI', 'লেখা, ডিজাইন, কোডিং আর ডেটা বিশ্লেষণের মতো কাজে AI এখন সহকারীর ভূমিকা নিচ্ছে। যারা AI টুলস ব্যবহার জানেন, তারা একই কাজ কয়েক গুণ দ্রুত শেষ করতে পারছেন।'],
                       ['নতুন যে পেশাগুলো তৈরি হচ্ছে', 'AI অটোমেশন স্পেশালিস্ট, প্রম্পট রাইটার আর AI কনটেন্ট এডিটরের মতো পদ এখন চাকরির বিজ্ঞাপনে নিয়মিত দেখা যায়। এগুলোর বেশিরভাগই কয়েক বছর আগে ছিল না।'],
                       ['বাংলাদেশের তরুণদের জন্য সুযোগ', 'ফ্রিল্যান্সিং মার্কেটপ্লেসে AI-সংক্রান্ত কাজের চাহিদা দ্রুত বাড়ছে। সঠিক দক্ষতা থাকলে ঘরে বসেই বিদেশি ক্লায়েন্টের সাথে এই কাজগুলো করা সম্ভব।']],
            tips: ['প্রতিদিন অন্তত একটি AI টুল ব্যবহারের অভ্যাস গড়ুন', 'AI-এর উত্তর সবসময় নিজে যাচাই করে নিন', 'নিজের পেশার কাজে AI কীভাবে লাগে তা আগে শিখুন', 'অটোমেশনের মৌলিক ধারণা রাখুন'],
            quote: 'AI আপনার চাকরি নেবে না, কিন্তু যিনি AI ব্যবহার জানেন তিনি হয়তো নেবেন।',
            outro: 'তাই এখনই সময় AI-কে ভয় না পেয়ে কাজের সঙ্গী বানানোর। ছোট ছোট টুল দিয়ে শুরু করুন, ধীরে ধীরে বড় অটোমেশনের দিকে এগোন।',
            tags: ['AI', 'ChatGPT', 'অটোমেশন', 'ভবিষ্যৎ'] },
      en: { title: 'The Future of AI: New Trends and Opportunities',
            excerpt: 'How AI is changing the way we work, learn and communicate — and what lies ahead.',
            intro: 'A few years ago AI was a research-lab topic. Today it works everywhere, from your phone keyboard to office reports, and the change has only just begun.',
            sections: [['AI is changing how we work', 'In writing, design, coding and data analysis, AI now acts as an assistant. People who know AI tools finish the same work several times faster.'],
                       ['New jobs are appearing', 'Roles like AI automation specialist, prompt writer and AI content editor now appear in job ads regularly. Most of them did not exist a few years ago.'],
                       ['Opportunities for young people in Bangladesh', 'Demand for AI work on freelancing marketplaces is rising fast. With the right skills you can do this work for overseas clients from home.']],
            tips: ['Build a habit of using at least one AI tool every day', 'Always check AI answers yourself', 'Learn how AI helps in your own field first', 'Understand the basics of automation'],
            quote: 'AI will not take your job, but someone who knows how to use AI might.',
            outro: 'So now is the time to make AI a work partner instead of fearing it. Start with small tools and move step by step towards bigger automation.',
            tags: ['AI', 'ChatGPT', 'Automation', 'Future'] } },

    { id: 'facebook-ads', cat: 'marketing', author: 'belal', date: '2026-12-01', mins: 7, course: 18,
      bn: { title: 'ফেসবুক অ্যাডে কম খরচে বেশি সেল: বিগিনারদের গাইড',
            excerpt: 'অডিয়েন্স বাছাই, ক্রিয়েটিভ আর বাজেট — ছোট ব্যবসার জন্য ফেসবুক বিজ্ঞাপনের কার্যকর কৌশল।',
            intro: 'বাংলাদেশে অনলাইন ব্যবসার বড় অংশই চলে ফেসবুকে। কিন্তু অনেকেই বুস্ট বাটনে টাকা খরচ করে আশানুরূপ ফল পান না। সঠিক পরিকল্পনা থাকলে অল্প বাজেটেও ভালো সেল সম্ভব।',
            sections: [['বুস্ট নয়, Ads Manager ব্যবহার করুন', 'Ads Manager-এ আপনি লক্ষ্য, অডিয়েন্স আর বাজেট নিজের মতো ঠিক করতে পারেন। এতে খরচের প্রতিটি টাকার হিসাব পরিষ্কার থাকে।'],
                       ['সঠিক অডিয়েন্স বাছাই করুন', 'বয়স, এলাকা আর আগ্রহ মিলিয়ে ছোট কিন্তু নির্দিষ্ট অডিয়েন্স তৈরি করুন। যারা আগে আপনার পেজে এসেছে, তাদের আবার দেখানো (রিটার্গেটিং) সবচেয়ে লাভজনক।'],
                       ['ক্রিয়েটিভ পরীক্ষা করুন', 'একই পণ্যের দুই-তিনটি ভিন্ন ছবি বা ভিডিও দিয়ে বিজ্ঞাপন চালান। কয়েক দিন পর যেটি ভালো ফল দেয়, বাজেট সেখানে বাড়ান।']],
            tips: ['প্রথম সপ্তাহে ছোট বাজেটে পরীক্ষা করুন', 'Meta Pixel বসিয়ে সেল ট্র্যাক করুন', 'ভিডিও অ্যাড সাধারণত বেশি সাড়া পায়', 'প্রতিটি বিজ্ঞাপনে স্পষ্ট কল-টু-অ্যাকশন দিন'],
            quote: 'বেশি টাকা খরচ করলেই বেশি সেল হয় না — সঠিক মানুষের কাছে সঠিক বার্তা পৌঁছানোই আসল।',
            outro: 'বিজ্ঞাপন চালানো একটি চলমান পরীক্ষা। ডেটা দেখুন, শিখুন আর প্রতি সপ্তাহে একটু একটু করে উন্নত করুন।',
            tags: ['ফেসবুক অ্যাড', 'Meta Ads', 'সোশ্যাল মিডিয়া', 'সেল'] },
      en: { title: 'More Sales for Less with Facebook Ads: A Beginner’s Guide',
            excerpt: 'Audience, creative and budget — practical Facebook ad tactics for small businesses.',
            intro: 'A large share of online business in Bangladesh runs on Facebook. Yet many people spend money on the Boost button without good results. With the right plan, even a small budget can sell well.',
            sections: [['Use Ads Manager, not Boost', 'Ads Manager lets you set the goal, audience and budget yourself, so every taka you spend is clearly tracked.'],
                       ['Choose the right audience', 'Combine age, location and interests into a small but specific audience. Showing ads again to people who already visited your page (retargeting) pays best.'],
                       ['Test your creatives', 'Run ads with two or three different images or videos of the same product. After a few days, move budget to the one that performs best.']],
            tips: ['Test with a small budget in the first week', 'Install the Meta Pixel to track sales', 'Video ads usually get more response', 'Give every ad a clear call to action'],
            quote: 'Spending more does not mean selling more — reaching the right people with the right message is what counts.',
            outro: 'Advertising is an ongoing experiment. Watch the data, learn and improve a little every week.',
            tags: ['Facebook Ads', 'Meta Ads', 'Social Media', 'Sales'] } },

    { id: 'remote-job', cat: 'freelance', author: 'belal', date: '2026-11-28', mins: 6, course: 1,
      bn: { title: 'বাংলাদেশে রিমোট জব ও ফ্রিল্যান্সিং: শুরু করবেন যেভাবে',
            excerpt: 'ঘরে বসে দেশি-বিদেশি প্রতিষ্ঠানে কাজ পাওয়ার ধাপগুলো সহজ ভাষায়।',
            intro: 'ইন্টারনেটের কল্যাণে এখন ঢাকার বাইরে থেকেও বিদেশি কোম্পানিতে কাজ করা যায়। তবে শুরুটা সঠিকভাবে করতে পারলে পথটা অনেক সহজ হয়।',
            sections: [['একটি দক্ষতায় ভালো হোন', 'সবকিছু একসাথে না শিখে একটি চাহিদাসম্পন্ন দক্ষতা বেছে নিন — যেমন ডিজিটাল মার্কেটিং, ডিজাইন বা ওয়েব ডেভেলপমেন্ট। গভীরভাবে শিখলে কাজ পাওয়া সহজ হয়।'],
                       ['প্রোফাইল ও পোর্টফোলিও গুছিয়ে নিন', 'LinkedIn, Upwork বা Fiverr-এ পরিষ্কার ছবি, স্পষ্ট বিবরণ আর কাজের নমুনা দিয়ে প্রোফাইল সাজান। প্রথম ইমপ্রেশনই অনেক সময় কাজ এনে দেয়।'],
                       ['যোগাযোগে পেশাদার হোন', 'সময়মতো উত্তর দেওয়া, ডেডলাইন মেনে কাজ জমা দেওয়া আর ভদ্র ইংরেজিতে কথা বলা — এগুলোই দীর্ঘমেয়াদি ক্লায়েন্ট তৈরি করে।']],
            tips: ['প্রতিদিন নির্দিষ্ট সময় কাজের জন্য রাখুন', 'পেমেন্ট মাধ্যম (Payoneer, ব্যাংক) আগেই ঠিক করুন', 'ছোট কাজ দিয়ে শুরু করে রিভিউ জমান', 'ইংরেজি যোগাযোগ দক্ষতা বাড়ান'],
            quote: 'রিমোট কাজে আপনার ঠিকানা নয়, আপনার দক্ষতা আর বিশ্বস্ততাই আসল পরিচয়।',
            outro: 'ধৈর্য ধরে লেগে থাকলে প্রথম কাজটি আসবেই। তারপর একটির পর একটি কাজই আপনার ক্যারিয়ার গড়ে দেবে।',
            tags: ['রিমোট জব', 'ফ্রিল্যান্সিং', 'Upwork', 'ক্যারিয়ার'] },
      en: { title: 'Remote Jobs and Freelancing in Bangladesh: How to Start',
            excerpt: 'The steps to land work with local and overseas companies from home, in plain words.',
            intro: 'Thanks to the internet, you can now work for overseas companies even from outside Dhaka. Starting the right way makes the path much easier.',
            sections: [['Get good at one skill', 'Instead of learning everything at once, pick one in-demand skill — digital marketing, design or web development. Learning it deeply makes work easier to find.'],
                       ['Polish your profile and portfolio', 'Set up LinkedIn, Upwork or Fiverr with a clear photo, a clear description and work samples. A first impression often brings the work.'],
                       ['Communicate professionally', 'Replying on time, meeting deadlines and writing polite English — these build long-term clients.']],
            tips: ['Set fixed working hours every day', 'Set up payment methods (Payoneer, bank) early', 'Start with small jobs to collect reviews', 'Improve your English communication'],
            quote: 'In remote work, your skills and reliability matter, not your address.',
            outro: 'Stay patient and consistent and the first job will come. After that, one job leads to the next and builds your career.',
            tags: ['Remote Jobs', 'Freelancing', 'Upwork', 'Career'] } },

    { id: 'first-order', cat: 'freelance', author: 'nipa', date: '2026-11-25', mins: 5, course: 2,
      bn: { title: 'ফাইভারে প্রথম অর্ডার পাওয়ার কার্যকর কৌশল',
            excerpt: 'নতুন অ্যাকাউন্টে রিভিউ ছাড়া অর্ডার পাওয়া কঠিন মনে হয়? এই কৌশলগুলো প্রথম অর্ডারের পথ খুলে দেবে।',
            intro: 'ফাইভারে হাজারো বিক্রেতার ভিড়ে নতুন অ্যাকাউন্টের গিগ চোখে পড়ানো সত্যিই চ্যালেঞ্জ। কিন্তু সঠিকভাবে গিগ সাজালে প্রথম অর্ডার খুব দূরে নয়।',
            sections: [['নির্দিষ্ট সার্ভিস নিয়ে গিগ বানান', '"আমি সব ডিজাইন করি" না লিখে "রেস্টুরেন্টের জন্য মিনিমাল লোগো"-এর মতো নির্দিষ্ট সার্ভিস দিন। নির্দিষ্ট গিগ সার্চে সহজে আসে।'],
                       ['টাইটেল ও ট্যাগে সঠিক কিওয়ার্ড দিন', 'ক্রেতারা কী লিখে খোঁজে তা ভাবুন এবং সেই শব্দগুলো টাইটেল, ট্যাগ আর বিবরণে ব্যবহার করুন।'],
                       ['আকর্ষণীয় গিগ ইমেজ ও ভিডিও দিন', 'গিগের প্রথম ছবিই ক্রেতাকে ক্লিক করায়। পরিষ্কার, পেশাদার ছবি আর ছোট একটি ভিডিও অর্ডারের সম্ভাবনা বাড়ায়।']],
            tips: ['প্রতিদিন নির্দিষ্ট সময় অনলাইনে থাকুন', 'ক্রেতাদের ব্রিফে নিয়মিত অফার পাঠান', 'মেসেজের উত্তর এক ঘণ্টার মধ্যে দিন', 'শুরুতে দাম একটু কম রেখে রিভিউ জমান'],
            quote: 'প্রথম অর্ডারটাই সবচেয়ে কঠিন — এরপর আপনার কাজই আপনার বিজ্ঞাপন।',
            outro: 'হতাশ হবেন না, গিগ নিয়মিত উন্নত করুন আর শিখতে থাকুন। প্রথম অর্ডার এলে সেটি এমনভাবে করুন যেন ক্লায়েন্ট আবার ফিরে আসে।',
            tags: ['Fiverr', 'প্রথম অর্ডার', 'গিগ', 'ফ্রিল্যান্সিং'] },
      en: { title: 'Proven Ways to Get Your First Order on Fiverr',
            excerpt: 'Finding it hard to get orders on a new account with no reviews? These tactics open the way to your first order.',
            intro: 'Getting a new account’s gig noticed among thousands of sellers is a real challenge. But with a well-built gig, the first order is not far away.',
            sections: [['Build a gig around a specific service', 'Instead of “I design everything”, offer something specific like “minimal logos for restaurants”. Specific gigs show up in search more easily.'],
                       ['Use the right keywords in title and tags', 'Think about what buyers type when they search, and use those words in your title, tags and description.'],
                       ['Add an attractive gig image and video', 'The first gig image is what makes a buyer click. A clean, professional image and a short video raise your chances of an order.']],
            tips: ['Stay online at fixed times every day', 'Send offers to buyer briefs regularly', 'Reply to messages within an hour', 'Start a little cheaper to collect reviews'],
            quote: 'The first order is the hardest — after that, your work becomes your advertisement.',
            outro: 'Do not lose heart; keep improving your gig and keep learning. When the first order comes, do it so well that the client comes back.',
            tags: ['Fiverr', 'First Order', 'Gig', 'Freelancing'] } },

    { id: 'seo-backlink', cat: 'marketing', author: 'belal', date: '2026-11-20', mins: 6, course: 4,
      bn: { title: 'SEO-তে ব্যাকলিংক অডিট কেন জরুরি?',
            excerpt: 'ক্ষতিকর ব্যাকলিংক চেনার উপায় এবং ওয়েবসাইটের র‍্যাংকিং ঠিক রাখার কৌশল।',
            intro: 'ব্যাকলিংক এখনো গুগলের র‍্যাংকিংয়ের অন্যতম গুরুত্বপূর্ণ বিষয়। কিন্তু সব লিংক ভালো নয় — কিছু লিংক উল্টো আপনার সাইটের ক্ষতি করতে পারে।',
            sections: [['ব্যাকলিংক অডিট কী', 'আপনার সাইটে কোন কোন ওয়েবসাইট লিংক দিয়েছে এবং সেগুলোর মান কেমন, তা পরীক্ষা করাকেই ব্যাকলিংক অডিট বলে। এতে ভালো ও খারাপ লিংক আলাদা করা যায়।'],
                       ['ক্ষতিকর লিংক চেনার উপায়', 'অপ্রাসঙ্গিক বিষয়ের সাইট, স্প্যামে ভরা পেজ বা হঠাৎ করে আসা শত শত লিংক সাধারণত বিপদের সংকেত। এ ধরনের লিংক গুগলের পেনাল্টির কারণ হতে পারে।'],
                       ['কীভাবে সমাধান করবেন', 'প্রথমে সাইটের মালিককে লিংক সরাতে অনুরোধ করুন। কাজ না হলে Google Search Console-এর Disavow টুল ব্যবহার করে লিংকগুলো অগ্রাহ্য করতে বলুন।']],
            tips: ['প্রতি তিন মাসে একবার অডিট করুন', 'Ahrefs বা Semrush দিয়ে লিংক তালিকা নিন', 'প্রাসঙ্গিক ও মানসম্মত সাইট থেকে লিংক নিন', 'লিংক কেনা থেকে বিরত থাকুন'],
            quote: 'একটি ভালো সাইটের লিংক একশোটি স্প্যাম লিংকের চেয়ে বেশি মূল্যবান।',
            outro: 'নিয়মিত অডিট আপনার সাইটকে নিরাপদ রাখে আর র‍্যাংকিং ধরে রাখতে সাহায্য করে। SEO-তে ধারাবাহিকতাই সাফল্যের চাবি।',
            tags: ['SEO', 'ব্যাকলিংক', 'গুগল র‍্যাংকিং', 'অডিট'] },
      en: { title: 'Why a Backlink Audit Matters in SEO',
            excerpt: 'How to spot harmful backlinks and keep your website’s ranking healthy.',
            intro: 'Backlinks are still one of Google’s most important ranking factors. But not every link is good — some can actually hurt your site.',
            sections: [['What a backlink audit is', 'A backlink audit checks which websites link to yours and how good those links are, so you can separate good links from bad ones.'],
                       ['How to spot harmful links', 'Unrelated sites, spam-filled pages or hundreds of links appearing suddenly are usually warning signs. Such links can lead to a Google penalty.'],
                       ['How to fix it', 'First ask the site owner to remove the link. If that fails, use the Disavow tool in Google Search Console to ask Google to ignore those links.']],
            tips: ['Run an audit every three months', 'Pull your link list with Ahrefs or Semrush', 'Earn links from relevant, quality sites', 'Avoid buying links'],
            quote: 'One link from a good site is worth more than a hundred spam links.',
            outro: 'Regular audits keep your site safe and help you hold your ranking. In SEO, consistency is the key to success.',
            tags: ['SEO', 'Backlinks', 'Google Ranking', 'Audit'] } },

    { id: 'excel-formulas', cat: 'career', author: 'hasan', date: '2026-11-15', mins: 6, course: 10,
      bn: { title: 'চাকরির বাজারে এক্সেলের জরুরি ফর্মুলাগুলো',
            excerpt: 'অফিসের প্রায় সব কাজেই এক্সেল লাগে। যে ফর্মুলাগুলো জানলে কাজ অর্ধেক সময়ে শেষ হবে।',
            intro: 'অফিস, ব্যাংক বা এনজিও — প্রায় সব প্রতিষ্ঠানেই এক্সেল জানা কর্মীর চাহিদা বেশি। কয়েকটি ফর্মুলা ভালোভাবে জানলেই আপনি সহকর্মীদের থেকে এগিয়ে থাকবেন।',
            sections: [['হিসাবের মৌলিক ফর্মুলা', 'SUM, AVERAGE, COUNT আর ROUND দিয়ে দৈনন্দিন হিসাবের বেশিরভাগ কাজ হয়ে যায়। এগুলো দিয়েই শুরু করুন।'],
                       ['শর্তভিত্তিক ফর্মুলা', 'IF, SUMIF আর COUNTIF দিয়ে শর্ত অনুযায়ী হিসাব করা যায় — যেমন কোন বিভাগের বিক্রি কত বা কতজন টার্গেট পূরণ করেছে।'],
                       ['ডেটা খোঁজার ফর্মুলা', 'XLOOKUP বা VLOOKUP দিয়ে বড় তালিকা থেকে মুহূর্তেই তথ্য খুঁজে আনা যায়। রিপোর্ট বানানোর কাজে এগুলো সবচেয়ে বেশি লাগে।']],
            tips: ['কিবোর্ড শর্টকাট শিখে সময় বাঁচান', 'Pivot Table দিয়ে দ্রুত রিপোর্ট বানান', 'ডেটা সবসময় টেবিল আকারে রাখুন', 'নিজের কাজের ডেটা দিয়ে অনুশীলন করুন'],
            quote: 'এক্সেল জানা মানে শুধু হিসাব নয় — দ্রুত ও নির্ভুলভাবে সিদ্ধান্ত নেওয়ার ক্ষমতা।',
            outro: 'প্রতিদিন আধা ঘণ্টা অনুশীলন করলে এক মাসেই এক্সেলে আত্মবিশ্বাসী হয়ে উঠবেন। ইন্টারভিউতেও এটি আপনাকে আলাদা করে তুলবে।',
            tags: ['এক্সেল', 'অফিস', 'ফর্মুলা', 'চাকরি'] },
      en: { title: 'Essential Excel Formulas for the Job Market',
            excerpt: 'Almost every office task needs Excel. The formulas that will get your work done in half the time.',
            intro: 'Offices, banks and NGOs all want staff who know Excel. Master a few formulas and you will be ahead of your colleagues.',
            sections: [['Basic calculation formulas', 'SUM, AVERAGE, COUNT and ROUND cover most everyday calculations. Start with these.'],
                       ['Conditional formulas', 'IF, SUMIF and COUNTIF calculate by condition — such as sales per department or how many people met a target.'],
                       ['Lookup formulas', 'XLOOKUP or VLOOKUP pull information from a large list in an instant. They are used most when building reports.']],
            tips: ['Save time by learning keyboard shortcuts', 'Build quick reports with Pivot Tables', 'Always keep data in table form', 'Practise with data from your own work'],
            quote: 'Knowing Excel is not just calculation — it is the power to decide quickly and accurately.',
            outro: 'Practise half an hour a day and you will feel confident in Excel within a month. It will set you apart in interviews too.',
            tags: ['Excel', 'Office', 'Formulas', 'Jobs'] } },

    { id: 'study-hacks', cat: 'career', author: 'hasan', date: '2026-11-10', mins: 5, course: 20,
      bn: { title: 'অনলাইনে শেখার সময় মনোযোগ ধরে রাখার কৌশল',
            excerpt: 'ভিডিও ক্লাসে মন বসে না? কয়েকটি সহজ অভ্যাসে অনলাইন শেখা হবে আরও কার্যকর।',
            intro: 'অনলাইনে শেখার সবচেয়ে বড় সুবিধা হলো স্বাধীনতা, আর সবচেয়ে বড় চ্যালেঞ্জও সেটাই। নিজে নিজে মনোযোগ ধরে রাখতে কিছু নিয়ম মেনে চলা দরকার।',
            sections: [['শেখার জন্য নির্দিষ্ট জায়গা ও সময় রাখুন', 'প্রতিদিন একই সময়ে, একই জায়গায় বসে পড়লে মস্তিষ্ক দ্রুত শেখার মুডে চলে আসে। বিছানায় শুয়ে ক্লাস করা এড়িয়ে চলুন।'],
                       ['ছোট ছোট সেশনে ভাগ করুন', '২৫ মিনিট মনোযোগ দিয়ে পড়ে ৫ মিনিট বিরতি নিন (পোমোডোরো পদ্ধতি)। এতে ক্লান্তি কম হয় আর মনে থাকে বেশি।'],
                       ['শিখে সাথে সাথে প্রয়োগ করুন', 'শুধু ভিডিও দেখলে শেখা অসম্পূর্ণ থাকে। প্রতিটি ক্লাসের পর ছোট একটি অনুশীলন বা প্রজেক্ট করুন।']],
            tips: ['পড়ার সময় ফোনের নোটিফিকেশন বন্ধ রাখুন', 'হাতে লিখে নোট নিন', 'সপ্তাহে একবার আগের পড়া রিভিশন দিন', 'স্টাডি গ্রুপে প্রশ্ন করুন ও উত্তর দিন'],
            quote: 'যা শিখলেন তা কাউকে বুঝিয়ে বলতে পারলেই বুঝবেন সত্যিই শিখেছেন।',
            outro: 'অভ্যাস একদিনে তৈরি হয় না। আজ থেকে একটি কৌশল দিয়ে শুরু করুন, দুই সপ্তাহ পর পার্থক্যটা নিজেই টের পাবেন।',
            tags: ['অনলাইন শিক্ষা', 'পড়াশোনা', 'প্রোডাক্টিভিটি', 'অভ্যাস'] },
      en: { title: 'How to Stay Focused While Learning Online',
            excerpt: 'Hard to concentrate in video classes? A few simple habits make online learning far more effective.',
            intro: 'Freedom is the biggest advantage of learning online, and also its biggest challenge. Staying focused on your own takes a few rules.',
            sections: [['Keep a set place and time to learn', 'Studying at the same time and place every day puts your brain into learning mode faster. Avoid taking classes lying in bed.'],
                       ['Split learning into short sessions', 'Study for 25 focused minutes, then take a 5-minute break (the Pomodoro method). You get less tired and remember more.'],
                       ['Apply what you learn right away', 'Only watching videos leaves learning incomplete. After every class, do a small exercise or project.']],
            tips: ['Turn off phone notifications while studying', 'Take notes by hand', 'Revise earlier lessons once a week', 'Ask and answer questions in a study group'],
            quote: 'If you can explain it to someone else, you have truly learned it.',
            outro: 'Habits are not built in a day. Start with one tip today and you will feel the difference in two weeks.',
            tags: ['Online Learning', 'Study', 'Productivity', 'Habits'] } },
];

const BT = {
    bn: { all: 'সব লেখা', min: 'মিনিট পড়া', read: 'পুরোটা পড়ুন', featured: 'ফিচারড', found: n => `<b>${n}</b>টি লেখা পাওয়া গেছে`,
          empty: 'এই নামে কোনো লেখা পাওয়া যায়নি।', cats: 'ক্যাটাগরি', popular: 'জনপ্রিয় লেখা', tags: 'জনপ্রিয় ট্যাগ',
          promoKick: 'ফ্রি সেমিনার', promoTitle: 'শেখা শুরু করুন আজই', promoText: 'অভিজ্ঞ মেন্টরের সাথে লাইভ ক্লাসে হাতে-কলমে শিখুন।', promoBtn: 'কোর্স দেখুন',
          topCourses: 'জনপ্রিয় কোর্স', allCourses: 'সব কোর্স দেখুন', students: 'শিক্ষার্থী',
          cKick: 'ফ্রি কাউন্সেলিং', cTitle: 'কোন কোর্স আপনার জন্য সঠিক?', cText: 'আমাদের ক্যারিয়ার কাউন্সেলরের সাথে কথা বলুন — বিনামূল্যে সঠিক পথ বেছে নিন।',
          cCall: 'কল করুন', cWa: 'হোয়াটসঅ্যাপ', cHours: 'শনি – বৃহস্পতিবার, সকাল ১০টা – রাত ৮টা',
          sLearners: 'শিক্ষার্থী', sRating: 'গড় রেটিং', sCourses: 'কোর্স',
          follow: 'আমাদের সাথে থাকুন', followText: 'নতুন লেখা, ফ্রি ক্লাস আর অফারের খবর সবার আগে পেতে ফলো করুন।',
          home: 'হোম', blog: 'ব্লগ', toc: 'এই লেখায় যা আছে', keyPoints: 'মনে রাখার মতো কথা', share: 'শেয়ার করুন', copyLink: 'লিংক কপি করুন', linkCopied: 'লিংক কপি হয়েছে!',
          writtenBy: 'লেখক', prev: 'আগের লেখা', next: 'পরের লেখা', related: 'আরও পড়ুন', relCourse: 'এই বিষয়ে কোর্স', enroll: 'বিস্তারিত দেখুন', back: 'ব্লগে ফিরে যান',
          site: 'প্রযুক্তির পাঠশালা', months: ['জানুয়ারি', 'ফেব্রুয়ারি', 'মার্চ', 'এপ্রিল', 'মে', 'জুন', 'জুলাই', 'আগস্ট', 'সেপ্টেম্বর', 'অক্টোবর', 'নভেম্বর', 'ডিসেম্বর'] },
    en: { all: 'All posts', min: 'min read', read: 'Read more', featured: 'Featured', found: n => `<b>${n}</b> posts found`,
          empty: 'No posts match your search.', cats: 'Categories', popular: 'Popular posts', tags: 'Popular tags',
          promoKick: 'Free seminar', promoTitle: 'Start learning today', promoText: 'Learn hands-on in live classes with experienced mentors.', promoBtn: 'View courses',
          topCourses: 'Popular courses', allCourses: 'See all courses', students: 'students',
          cKick: 'Free counselling', cTitle: 'Which course is right for you?', cText: 'Talk to our career counsellor and pick the right path — free of charge.',
          cCall: 'Call us', cWa: 'WhatsApp', cHours: 'Sat – Thu, 10 am – 8 pm',
          sLearners: 'Learners', sRating: 'Avg. rating', sCourses: 'Courses',
          follow: 'Stay connected', followText: 'Follow us to hear first about new posts, free classes and offers.',
          home: 'Home', blog: 'Blog', toc: 'In this article', keyPoints: 'Key points to remember', share: 'Share', copyLink: 'Copy link', linkCopied: 'Link copied!',
          writtenBy: 'Written by', prev: 'Previous post', next: 'Next post', related: 'Read more', relCourse: 'Course on this topic', enroll: 'View details', back: 'Back to blog',
          site: 'Projuktir Pathshala', months: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'] },
};

const blogCat = id => BLOG_CATS.find(c => c.id === id);
const blogDate = s => { const [y, m, d] = s.split('-').map(Number); return `${digits(d)} ${BT[currentLang].months[m - 1]} ${digits(y)}`; };
const blogUrl = p => `post.html?id=${p.id}`;
const blogSorted = () => [...BLOG_POSTS].sort((a, b) => b.date.localeCompare(a.date));
const BLOG_POPULAR = ['ai-future', 'remote-job', 'facebook-ads', 'excel-formulas', 'design-portfolio'];

function blogCard(p, i = 0) {
    const t = BT[currentLang], L = p[currentLang], c = blogCat(p.cat), a = BLOG_AUTHORS[p.author];
    return `
    <article class="bpost" style="animation-delay:${(i % 6) * 60}ms">
        <a href="${blogUrl(p)}" class="bpost-media"><img src="images/blog/${p.id}.jpg" alt="${L.title}" loading="lazy"><span class="bcat"><i class="fa-solid ${c.icon}"></i> ${c[currentLang]}</span></a>
        <div class="bpost-body">
            <div class="bmeta"><span><i class="fa-regular fa-calendar"></i> ${blogDate(p.date)}</span><span><i class="fa-regular fa-clock"></i> ${digits(p.mins)} ${t.min}</span></div>
            <h3><a href="${blogUrl(p)}">${L.title}</a></h3>
            <p>${L.excerpt}</p>
            <div class="bpost-foot">
                <span class="bauthor"><img src="${a.img}" alt="" loading="lazy">${a[currentLang].name}</span>
                <a href="${blogUrl(p)}" class="bread">${t.read} <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </article>`;
}

function blogSideHTML(opts = {}) {
    const t = BT[currentLang];
    const count = id => BLOG_POSTS.filter(p => p.cat === id).length;
    const cats = `<div class="bside-card"><h4><i class="fa-solid fa-layer-group"></i> ${t.cats}</h4><ul class="bside-cats">${BLOG_CATS.map(c => `<li><a href="blog.html?cat=${c.id}" data-cat="${c.id}" class="${opts.cat === c.id ? 'active' : ''}"><i class="fa-solid ${c.icon}"></i>${c[currentLang]}<span>${digits(count(c.id))}</span></a></li>`).join('')}</ul></div>`;
    const pop = `<div class="bside-card"><h4><i class="fa-solid fa-fire"></i> ${t.popular}</h4><ul class="bside-pop">${BLOG_POPULAR.filter(id => id !== opts.skip).slice(0, 4).map(id => { const p = BLOG_POSTS.find(x => x.id === id); return `<li><a href="${blogUrl(p)}"><img src="images/blog/${p.id}.jpg" alt="" loading="lazy"><span><b>${p[currentLang].title}</b><small><i class="fa-regular fa-calendar"></i> ${blogDate(p.date)}</small></span></a></li>`; }).join('')}</ul></div>`;
    const promo = `<div class="bside-promo"><span class="bp-kick"><i class="fa-solid fa-chalkboard-user"></i> ${t.promoKick}</span><h4>${t.promoTitle}</h4><p>${t.promoText}</p><a href="courses.html" class="btn btn-accent">${t.promoBtn} <i class="fa-solid fa-arrow-right"></i></a></div>`;
    const tagSet = [...new Set(BLOG_POSTS.flatMap(p => p[currentLang].tags))].slice(0, 14);
    const tags = `<div class="bside-card"><h4><i class="fa-solid fa-hashtag"></i> ${t.tags}</h4><div class="btags">${tagSet.map(g => `<a href="blog.html?q=${encodeURIComponent(g)}">#${g}</a>`).join('')}</div></div>`;
    // popular courses
    const top = [...COURSES].filter(c => c.price > 0).sort((a, b) => b.students - a.students).slice(0, 3);
    const courses = `<div class="bside-card"><h4><i class="fa-solid fa-graduation-cap"></i> ${t.topCourses}</h4><ul class="bside-courses">${top.map(c => `
        <li><a href="course.html?id=${c.id}"><img src="${IMG(c.img).replace('w=800', 'w=200')}" alt="" loading="lazy"><span>
            <b>${c.title}</b>
            <small><i class="fa-solid fa-star"></i> ${digits(c.rating)} <em>·</em> ${fmtNum(c.students)} ${t.students}</small>
            <strong>${money(c.price)}${c.old > c.price ? ` <del>${money(c.old)}</del>` : ''}</strong>
        </span></a></li>`).join('')}</ul><a href="courses.html" class="bside-more">${t.allCourses} <i class="fa-solid fa-arrow-right"></i></a></div>`;
    // free counselling + follow us: these two stay in view while the reader scrolls past the sidebar
    const counsel = `<div class="bside-counsel">
        <span class="bc-kick"><span class="bc-dot"></span> ${t.cKick}</span>
        <div class="bc-team">${['hasanul-islam-khan.webp', 'nipa-manda.png', 'shovon-sinha.webp'].map(f => `<img src="images/mentors/${f}" alt="">`).join('')}<span><i class="fa-solid fa-headset"></i></span></div>
        <h4>${t.cTitle}</h4>
        <p>${t.cText}</p>
        <div class="bc-btns">
            <a href="tel:+8801733662435" class="btn btn-accent"><i class="fa-solid fa-phone"></i> ${t.cCall}</a>
            <a href="https://wa.me/8801800000000" target="_blank" rel="noopener" class="btn bc-wa"><i class="fa-brands fa-whatsapp"></i> ${t.cWa}</a>
        </div>
        <small class="bc-hours"><i class="fa-regular fa-clock"></i> ${t.cHours}</small>
        <div class="bc-stats"><span><b>${fmtNum(25000)}+</b>${t.sLearners}</span><span><b>${digits('4.9')}</b>${t.sRating}</span><span><b>${digits(COURSES.length)}+</b>${t.sCourses}</span></div>
    </div>`;
    const follow = `<div class="bside-card bside-follow"><h4><i class="fa-solid fa-heart"></i> ${t.follow}</h4><p>${t.followText}</p><div class="bf-grid">
        <a href="#" class="f-fb"><i class="fa-brands fa-facebook-f"></i>Facebook</a>
        <a href="#" class="f-yt"><i class="fa-brands fa-youtube"></i>YouTube</a>
        <a href="#" class="f-in"><i class="fa-brands fa-linkedin-in"></i>LinkedIn</a>
        <a href="https://wa.me/8801800000000" target="_blank" rel="noopener" class="f-wa"><i class="fa-brands fa-whatsapp"></i>WhatsApp</a>
    </div></div>`;
    // the blog list is shorter than a post, so it skips the course list to keep both columns about equal
    return (opts.noCats ? '' : cats) + pop + promo + tags + (opts.noCats ? courses : '') + `<div class="bside-stick">${counsel}${follow}</div>`;
}

/* ---------- Blog list page ---------- */
function initBlogPage() {
    const $ = id => document.getElementById(id);
    const params = new URLSearchParams(location.search);
    const state = { cat: params.get('cat') || '', q: (params.get('q') || '').toLowerCase() };
    const search = $('blogSearch');   // optional: the page may not have a search box
    if (search && state.q) search.value = params.get('q');

    const match = p => {
        if (state.cat && p.cat !== state.cat) return false;
        if (!state.q) return true;
        return [p.bn.title, p.en.title, p.bn.excerpt, p.en.excerpt, ...p.bn.tags, ...p.en.tags, blogCat(p.cat).bn, blogCat(p.cat).en].join(' ').toLowerCase().includes(state.q);
    };

    function render() {
        const t = BT[currentLang];
        const count = id => BLOG_POSTS.filter(p => p.cat === id).length;
        $('blogPills').innerHTML = `<button class="cat-pill ${!state.cat && !state.q ? 'active' : ''}" data-cat=""><i class="fa-solid fa-layer-group"></i><span class="lbl">${t.all}</span><span class="n">${digits(BLOG_POSTS.length)}</span></button>` +
            BLOG_CATS.map(c => `<button class="cat-pill ${state.cat === c.id ? 'active' : ''}" data-cat="${c.id}"><i class="fa-solid ${c.icon}"></i><span class="lbl">${c[currentLang]}</span><span class="n">${digits(count(c.id))}</span></button>`).join('');

        const list = blogSorted().filter(match);
        const filtered = state.cat || state.q;
        const feat = !filtered && BLOG_POSTS.find(p => p.featured);
        if (feat) {
            const L = feat[currentLang], c = blogCat(feat.cat), a = BLOG_AUTHORS[feat.author];
            $('blogFeatured').innerHTML = `
            <article class="bfeat">
                <a href="${blogUrl(feat)}" class="bfeat-media"><img src="images/blog/${feat.id}.jpg" alt="${L.title}"><span class="bfeat-badge"><i class="fa-solid fa-star"></i> ${t.featured}</span></a>
                <div class="bfeat-body">
                    <span class="bcat-l"><i class="fa-solid ${c.icon}"></i> ${c[currentLang]}</span>
                    <h2><a href="${blogUrl(feat)}">${L.title}</a></h2>
                    <p>${L.excerpt}</p>
                    <div class="bmeta"><span><i class="fa-regular fa-calendar"></i> ${blogDate(feat.date)}</span><span><i class="fa-regular fa-clock"></i> ${digits(feat.mins)} ${t.min}</span></div>
                    <div class="bfeat-foot"><span class="bauthor"><img src="${a.img}" alt=""><span>${a[currentLang].name}<small>${a[currentLang].role}</small></span></span><a href="${blogUrl(feat)}" class="btn btn-primary">${t.read} <i class="fa-solid fa-arrow-right"></i></a></div>
                </div>
            </article>`;
        } else $('blogFeatured').innerHTML = '';
        const rest = feat ? list.filter(p => p !== feat) : list;
        $('blogCount').innerHTML = t.found(digits(list.length));
        $('blogGrid').innerHTML = rest.map(blogCard).join('');
        $('blogEmpty').hidden = list.length > 0;
        $('blogSide').innerHTML = blogSideHTML({ cat: state.cat });
    }

    const go = () => $('blogMain').scrollIntoView({ behavior: 'smooth', block: 'start' });
    const setCat = cat => {
        state.cat = cat;
        if (!cat) { state.q = ''; if (search) search.value = ''; }   // "All posts" clears every filter
        render();
        const u = new URL(location.href); cat ? u.searchParams.set('cat', cat) : u.searchParams.delete('cat');
        if (!state.q) u.searchParams.delete('q');
        history.replaceState(null, '', u);
    };
    document.addEventListener('click', e => {
        const pill = e.target.closest('#blogPills .cat-pill');
        if (pill) { setCat(pill.dataset.cat); return; }
        const side = e.target.closest('#blogSide [data-cat]');
        if (side) { e.preventDefault(); setCat(state.cat === side.dataset.cat ? '' : side.dataset.cat); go(); return; }
        const tag = e.target.closest('#blogSide .btags a');
        if (tag) { e.preventDefault(); const q = tag.textContent.slice(1); if (search) search.value = q; state.q = q.toLowerCase(); state.cat = ''; render(); go(); return; }
        if (e.target.closest('#blogReset')) { setCat(''); }
    });
    if (search) {
        search.addEventListener('input', e => { state.q = e.target.value.trim().toLowerCase(); render(); });
        $('blogSearchForm').addEventListener('submit', () => { state.q = search.value.trim().toLowerCase(); render(); go(); });
    }

    document.addEventListener('langchange', render);
    render();
}

/* ---------- Single post page ---------- */
/* ---------- Blog comments ----------
   Sample comments are below. Comments readers add are saved in their own browser (localStorage),
   because this static site has no server yet. */
const CMT_SEED = [
    { id: 's1', days: 1, name: { bn: 'আরিফ হোসেন', en: 'Arif Hossain' },
      bn: 'খুবই কাজের লেখা! সহজ ভাষায় ধাপে ধাপে বুঝিয়েছেন, বিশেষ করে "মনে রাখার মতো কথা" অংশটা আমার অনেক উপকারে আসবে।',
      en: 'Really useful post! You explained it step by step in simple words — the “key points” section will help me a lot.',
      reply: { days: 1, bn: 'ধন্যবাদ আরিফ! লেখাটি কাজে লেগেছে জেনে ভালো লাগলো। কোনো প্রশ্ন থাকলে এখানেই জানাবেন।', en: 'Thank you, Arif! Glad the post helped. If you have any questions, just ask here.' } },
    { id: 's2', days: 2, name: { bn: 'সুমাইয়া আক্তার', en: 'Sumaiya Akter' },
      bn: 'এই বিষয়ে কি আপনাদের কোনো কোর্স বা ফ্রি সেমিনার আছে? একদম নতুন হিসেবে কোথা থেকে শুরু করবো বুঝতে পারছি না।',
      en: 'Do you have a course or free seminar on this topic? As a complete beginner I am not sure where to start.',
      reply: { days: 2, bn: 'অবশ্যই আছে! এই বিষয়ের কোর্সটি পাশের "এই বিষয়ে কোর্স" অংশে দেওয়া আছে, আর প্রতি সপ্তাহে ফ্রি সেমিনারও হয়। বিস্তারিত জানতে ০১৭৩৩-৬৬২৪৩৫ নম্বরে কল করুন।', en: 'Yes! The course is shown in the “Course on this topic” box, and we run a free seminar every week. Call 01733-662435 for details.' } },
    { id: 's3', days: 4, name: { bn: 'মেহেদী হাসান', en: 'Mehedi Hasan' },
      bn: 'অনেক দিন ধরে এমন একটা গাইড খুঁজছিলাম। পরের লেখার অপেক্ষায় রইলাম।',
      en: 'I have been looking for a guide like this for a long time. Waiting for the next post!' },
];
const CMT_T = {
    bn: { title: 'মন্তব্য', leave: 'আপনার মন্তব্য লিখুন', note: 'আপনার ইমেইল প্রকাশ করা হবে না। * চিহ্নিত ঘরগুলো পূরণ করুন।',
          name: 'আপনার নাম', email: 'ইমেইল (ঐচ্ছিক)', text: 'আপনার মন্তব্য', textPh: 'লেখাটি সম্পর্কে আপনার মতামত বা প্রশ্ন লিখুন...', namePh: 'পূর্ণ নাম',
          post: 'মন্তব্য করুন', reply: 'উত্তর দিন', like: 'ভালো লেগেছে', author: 'লেখক', you: 'আপনি', now: 'এইমাত্র', min: 'মিনিট আগে', hour: 'ঘণ্টা আগে',
          posted: 'আপনার মন্তব্য প্রকাশিত হয়েছে। ধন্যবাদ!', needName: 'আপনার নাম লিখুন', needText: 'মন্তব্য লিখুন (অন্তত ৩টি অক্ষর)', badMail: 'সঠিক ইমেইল লিখুন',
          empty: 'এখনো কোনো মন্তব্য নেই — প্রথম মন্তব্যটি আপনিই করুন!', count: n => `${n}টি মন্তব্য`, del: 'মুছুন', deleted: 'মন্তব্য মুছে ফেলা হয়েছে' },
    en: { title: 'Comments', leave: 'Leave a comment', note: 'Your email will not be published. Fields marked * are required.',
          name: 'Your name', email: 'Email (optional)', text: 'Your comment', textPh: 'Share your thoughts or ask a question about this post...', namePh: 'Full name',
          post: 'Post comment', reply: 'Reply', like: 'Like', author: 'Author', you: 'You', now: 'just now', min: 'min ago', hour: 'h ago',
          posted: 'Your comment is published. Thank you!', needName: 'Please enter your name', needText: 'Please write a comment (at least 3 characters)', badMail: 'Enter a valid email',
          empty: 'No comments yet — be the first to comment!', count: n => `${n} comment${+n === 1 ? '' : 's'}`, del: 'Delete', deleted: 'Comment deleted' },
};
const escHTML = s => String(s).replace(/[&<>"']/g, ch => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ch]));
const cmtStore = {
    all() { try { return JSON.parse(localStorage.getItem('pp-comments')) || {}; } catch { return {}; } },
    list(pid) { return this.all()[pid] || []; },
    save(pid, list) { const a = this.all(); a[pid] = list; localStorage.setItem('pp-comments', JSON.stringify(a)); },
    likes() { try { return new Set(JSON.parse(localStorage.getItem('pp-cmt-likes')) || []); } catch { return new Set(); } },
    saveLikes(set) { localStorage.setItem('pp-cmt-likes', JSON.stringify([...set])); },
};
const AV_COLORS = ['#0f5fb4', '#e3242b', '#22a861', '#f57c00', '#7b5cff', '#1ba3e0', '#c2185b'];
const avatarOf = name => { let h = 0; for (const ch of name) h = (h * 31 + ch.codePointAt(0)) >>> 0; return AV_COLORS[h % AV_COLORS.length]; };
// small stable "like" counts for the sample comments
const seedLikes = (pid, cid) => { let h = 0; for (const ch of pid + cid) h = (h * 17 + ch.charCodeAt(0)) >>> 0; return 2 + h % 14; };

function initPostPage() {
    const root = document.getElementById('postPage');
    const id = new URLSearchParams(location.search).get('id');
    const post = BLOG_POSTS.find(p => p.id === id) || blogSorted()[0];

    const addDays = (iso, n) => { const d = new Date(iso + 'T10:00:00'); d.setDate(d.getDate() + n); return d; };
    const whenText = ms => {
        const t = CMT_T[currentLang], diff = (Date.now() - ms) / 60000;
        if (diff < 1) return t.now;
        if (diff < 60) return `${digits(Math.floor(diff))} ${t.min}`;
        if (diff < 1440) return `${digits(Math.floor(diff / 60))} ${t.hour}`;
        const d = new Date(ms);
        return blogDate(`${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`);
    };
    function commentHTML(c, isReply = false) {
        const t = CMT_T[currentLang], likes = cmtStore.likes(), liked = likes.has(post.id + ':' + c.id);
        const count = (c.likes || 0) + (liked ? 1 : 0);
        const av = c.img ? `<img src="${c.img}" alt="">` : `<span style="background:${avatarOf(c.name)}">${escHTML([...c.name.trim()][0] || '?')}</span>`;
        return `
        <div class="cmt${isReply ? ' cmt-reply' : ''}${c.mine ? ' cmt-mine' : ''}" id="cmt-${c.id}">
            <div class="cmt-av">${av}</div>
            <div class="cmt-body">
                <div class="cmt-top">
                    <b>${escHTML(c.name)}</b>
                    ${c.badge ? `<span class="cmt-badge">${c.badge}</span>` : ''}
                    <time>${whenText(c.time)}</time>
                </div>
                <p>${escHTML(c.text).replace(/\n/g, '<br>')}</p>
                <div class="cmt-acts">
                    <button type="button" class="js-like${liked ? ' on' : ''}" data-cid="${c.id}"><i class="fa-${liked ? 'solid' : 'regular'} fa-thumbs-up"></i> ${t.like}${count ? ` <em>${digits(count)}</em>` : ''}</button>
                    ${isReply ? '' : `<button type="button" class="js-reply" data-name="${escHTML(c.name)}"><i class="fa-solid fa-reply"></i> ${t.reply}</button>`}
                    ${c.mine ? `<button type="button" class="js-del" data-cid="${c.id}"><i class="fa-regular fa-trash-can"></i> ${t.del}</button>` : ''}
                </div>
            </div>
        </div>`;
    }
    function commentsData() {
        const a = BLOG_AUTHORS[post.author][currentLang], img = BLOG_AUTHORS[post.author].img, t = CMT_T[currentLang];
        const mine = cmtStore.list(post.id).slice().reverse().map(c => ({ ...c, mine: true, badge: t.you, likes: 0 }));
        const seeds = CMT_SEED.map(c => ({
            id: c.id, name: c.name[currentLang], text: c[currentLang], time: addDays(post.date, c.days).getTime(), likes: seedLikes(post.id, c.id),
            reply: c.reply && { id: c.id + 'r', name: a.name, img, badge: t.author, text: c.reply[currentLang], time: addDays(post.date, c.reply.days).getTime() + 3 * 36e5, likes: seedLikes(post.id, c.id + 'r') },
        }));
        return [...mine, ...seeds];
    }
    function commentsHTML() {
        const t = CMT_T[currentLang], list = commentsData();
        const total = list.reduce((n, c) => n + 1 + (c.reply ? 1 : 0), 0);
        return `
        <section class="pcomments" id="comments">
            <h3 class="pc-title"><i class="fa-regular fa-comments"></i> ${t.title} <span>${digits(total)}</span></h3>
            <div class="pc-list" id="cmtList">
                ${list.length ? list.map(c => `<div class="cmt-thread">${commentHTML(c)}${c.reply ? commentHTML(c.reply, true) : ''}</div>`).join('') : `<p class="pc-empty">${t.empty}</p>`}
            </div>
            <form class="pc-form" id="cmtForm" novalidate>
                <h4><i class="fa-regular fa-pen-to-square"></i> ${t.leave}</h4>
                <p class="pc-note">${t.note}</p>
                <div class="cf-row">
                    <div class="cf-field">
                        <label for="cmtName">${t.name} <b>*</b></label>
                        <div class="cf-input"><i class="fa-regular fa-user"></i><input type="text" id="cmtName" maxlength="60" placeholder="${t.namePh}" autocomplete="name"></div>
                        <small class="cf-err"></small>
                    </div>
                    <div class="cf-field">
                        <label for="cmtEmail">${t.email}</label>
                        <div class="cf-input"><i class="fa-regular fa-envelope"></i><input type="email" id="cmtEmail" maxlength="100" placeholder="you@example.com" autocomplete="email"></div>
                        <small class="cf-err"></small>
                    </div>
                </div>
                <div class="cf-field">
                    <label for="cmtText">${t.text} <b>*</b></label>
                    <div class="cf-input cf-ta"><textarea id="cmtText" rows="4" maxlength="1500" placeholder="${t.textPh}"></textarea></div>
                    <small class="cf-err"></small>
                </div>
                <button class="btn btn-primary" type="submit"><i class="fa-regular fa-paper-plane"></i> ${t.post}</button>
            </form>
        </section>`;
    }
    // keep what the reader has typed when the page re-renders (language switch, new comment)
    const keepForm = () => { const v = {}; ['cmtName', 'cmtEmail', 'cmtText'].forEach(k => { const el = document.getElementById(k); if (el) v[k] = el.value; }); return v; };
    const restoreForm = v => Object.entries(v).forEach(([k, val]) => { const el = document.getElementById(k); if (el) el.value = val; });

    function render() {
        const t = BT[currentLang], L = post[currentLang], c = blogCat(post.cat), a = BLOG_AUTHORS[post.author];
        const order = blogSorted(), idx = order.indexOf(post);
        const prev = order[idx + 1], next = order[idx - 1];
        const related = order.filter(p => p !== post && p.cat === post.cat).concat(order.filter(p => p !== post && p.cat !== post.cat)).slice(0, 3);
        const course = COURSES.find(x => x.id === post.course);
        document.title = `${L.title} | ${t.site}`;
        const url = encodeURIComponent(location.href), title = encodeURIComponent(L.title);

        const body = L.sections.map(([h, p], i) => `
            <h2 id="sec-${i + 1}">${h}</h2><p>${p}</p>
            ${i === 1 ? `<div class="pkey"><h4><i class="fa-solid fa-lightbulb"></i> ${t.keyPoints}</h4><ul class="tick-list dark">${L.tips.map(x => `<li>${x}</li>`).join('')}</ul></div>` : ''}`).join('');

        root.innerHTML = `
        <section class="sec post-sec">
            <div class="wrap">
            <div class="post-layout">
                <article class="post-main">
                    <header class="post-head"><h1>${L.title}</h1></header>
                    <figure class="post-cover"><img src="images/blog/${post.id}.jpg" alt="${L.title}"></figure>
                        <div class="post-meta post-metabar">
                            <span class="bauthor"><img src="${a.img}" alt="">${a[currentLang].name}</span>
                            <span><i class="fa-regular fa-calendar"></i> ${blogDate(post.date)}</span>
                            <span><i class="fa-regular fa-clock"></i> ${digits(post.mins)} ${t.min}</span>
                            <a href="#comments" class="post-cmt-link"><i class="fa-regular fa-comments"></i> ${CMT_T[currentLang].count(digits(commentsData().reduce((n, x) => n + 1 + (x.reply ? 1 : 0), 0)))}</a>
                            <a href="blog.html?cat=${c.id}" class="post-cat"><i class="fa-solid ${c.icon}"></i> ${c[currentLang]}</a>
                        </div>
                    <div class="post-content">
                        <p class="lead">${L.intro}</p>
                        ${body}
                        <blockquote><i class="fa-solid fa-quote-left"></i>${L.quote}</blockquote>
                        <p>${L.outro}</p>
                    </div>
                    <div class="post-tags-share">
                        <div class="btags">${L.tags.map(g => `<a href="blog.html?q=${encodeURIComponent(g)}">#${g}</a>`).join('')}</div>
                        <div class="pshare"><span>${t.share}:</span>
                            <a href="https://www.facebook.com/sharer/sharer.php?u=${url}" target="_blank" rel="noopener" class="ps-fb" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url=${url}" target="_blank" rel="noopener" class="ps-in" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                            <a href="https://wa.me/?text=${title}%20${url}" target="_blank" rel="noopener" class="ps-wa" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                            <button class="ps-copy js-copy-link" aria-label="${t.copyLink}" title="${t.copyLink}"><i class="fa-solid fa-link"></i></button>
                        </div>
                    </div>
                    <div class="pauthor">
                        <img src="${a.img}" alt="${a[currentLang].name}">
                        <div><small>${t.writtenBy}</small><h4>${a[currentLang].name}</h4><span class="role">${a[currentLang].role}</span><p>${a[currentLang].bio}</p></div>
                    </div>
                    <nav class="pnav">
                        ${prev ? `<a href="${blogUrl(prev)}" class="pnav-prev"><small><i class="fa-solid fa-arrow-left"></i> ${t.prev}</small><b>${prev[currentLang].title}</b></a>` : '<span></span>'}
                        ${next ? `<a href="${blogUrl(next)}" class="pnav-next"><small>${t.next} <i class="fa-solid fa-arrow-right"></i></small><b>${next[currentLang].title}</b></a>` : '<span></span>'}
                    </nav>
                    ${commentsHTML()}
                </article>
                <aside class="post-side">
                    <div class="bside-card ptoc"><h4><i class="fa-solid fa-list-ul"></i> ${t.toc}</h4><ol>${L.sections.map(([h], i) => `<li><a href="#sec-${i + 1}">${h}</a></li>`).join('')}</ol></div>
                    ${course ? `<div class="bside-card pcourse"><h4><i class="fa-solid fa-graduation-cap"></i> ${t.relCourse}</h4><a href="course.html?id=${course.id}" class="pcourse-link"><img src="${IMG(course.img)}" alt="" loading="lazy"><b>${course.title}</b><span class="pcourse-price">${course.price ? money(course.price) : UI[currentLang].free}${course.old > course.price ? ` <del>${money(course.old)}</del>` : ''}</span></a><a href="course.html?id=${course.id}" class="btn btn-primary">${t.enroll} <i class="fa-solid fa-arrow-right"></i></a></div>` : ''}
                    ${blogSideHTML({ skip: post.id, noCats: true })}
                </aside>
            </div>
            </div>
        </section>

        <section class="sec light post-related">
            <div class="wrap">
                <div class="sec-head"><h2>${t.related}</h2></div>
                <div class="bgrid bgrid-3">${related.map(blogCard).join('')}</div>
                <div class="center-row"><a href="blog.html" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> ${t.back}</a></div>
            </div>
        </section>`;

        // table of contents: smooth scroll + highlight the section in view
        const links = [...root.querySelectorAll('.ptoc a')];
        const heads = links.map(l => root.querySelector(l.getAttribute('href')));
        links.forEach(l => l.addEventListener('click', e => { e.preventDefault(); root.querySelector(l.getAttribute('href')).scrollIntoView({ behavior: 'smooth', block: 'start' }); }));
        const spy = () => { let k = 0; heads.forEach((h, i) => { if (h && h.getBoundingClientRect().top < 160) k = i; }); links.forEach((l, i) => l.classList.toggle('active', i === k)); };
        if (window.__ppToc) window.removeEventListener('scroll', window.__ppToc);
        window.__ppToc = spy; window.addEventListener('scroll', spy, { passive: true }); spy();
    }

    document.addEventListener('click', e => {
        if (e.target.closest('.js-copy-link')) { navigator.clipboard?.writeText(location.href).catch(() => {}); showToast(BT[currentLang].linkCopied); }
        const like = e.target.closest('.js-like');
        if (like) {
            const key = post.id + ':' + like.dataset.cid, set = cmtStore.likes();
            set.has(key) ? set.delete(key) : set.add(key); cmtStore.saveLikes(set);
            const v = keepForm(), y = scrollY; render(); restoreForm(v); scrollTo(0, y);
        }
        const rep = e.target.closest('.js-reply');
        if (rep) {
            const ta = document.getElementById('cmtText');
            ta.value = `@${rep.dataset.name} ` + ta.value.replace(/^@\S+(\s\S+)?\s/, '');
            ta.scrollIntoView({ behavior: 'smooth', block: 'center' }); ta.focus({ preventScroll: true });
        }
        const del = e.target.closest('.js-del');
        if (del) {
            cmtStore.save(post.id, cmtStore.list(post.id).filter(c => c.id !== del.dataset.cid));
            const v = keepForm(), y = scrollY; render(); restoreForm(v); scrollTo(0, y); showToast(CMT_T[currentLang].deleted);
        }
    });
    document.addEventListener('submit', e => {
        if (e.target.id !== 'cmtForm') return;
        e.preventDefault();
        const t = CMT_T[currentLang], $ = id => document.getElementById(id);
        const name = $('cmtName').value.trim(), mail = $('cmtEmail').value.trim(), text = $('cmtText').value.trim();
        const checks = [['cmtName', name.length >= 2 || t.needName], ['cmtEmail', !mail || /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(mail) || t.badMail], ['cmtText', text.length >= 3 || t.needText]];
        let ok = true;
        checks.forEach(([id, r]) => { const box = $(id).closest('.cf-field'); box.classList.toggle('err', r !== true); box.querySelector('.cf-err').textContent = r === true ? '' : r; if (r !== true) ok = false; });
        if (!ok) { e.target.querySelector('.cf-field.err input, .cf-field.err textarea').focus(); return; }
        const c = { id: 'u' + Date.now(), name, text, time: Date.now() };
        cmtStore.save(post.id, [...cmtStore.list(post.id), c]);
        const y = scrollY; render(); scrollTo(0, y);
        const el = document.getElementById('cmt-' + c.id);
        el.classList.add('cmt-new'); el.scrollIntoView({ behavior: 'smooth', block: 'center' });
        showToast(t.posted);
    });
    document.addEventListener('input', e => { const f = e.target.closest('#cmtForm .cf-field.err'); if (f) { f.classList.remove('err'); f.querySelector('.cf-err').textContent = ''; } });

    // reading progress bar under the header
    const bar = document.getElementById('readBar');
    const prog = () => {
        const art = root.querySelector('.post-main'); if (!art) return;
        const r = art.getBoundingClientRect(), total = Math.max(1, r.height - innerHeight * .6);
        bar.style.transform = `scaleX(${Math.min(1, Math.max(0, -r.top / total))})`;
    };
    window.addEventListener('scroll', prog, { passive: true });
    document.addEventListener('langchange', () => { const v = keepForm(), y = scrollY; render(); restoreForm(v); scrollTo(0, y); });
    render(); prog();
}

/* ---------- Contact page ---------- */
const CT = {
    bn: { pick: 'বিষয় বেছে নিন', subjects: ['কোর্স সম্পর্কে জানতে চাই', 'ভর্তি ও পেমেন্ট', 'ফ্রি সেমিনার', 'কর্পোরেট ট্রেনিং', 'অন্যান্য'],
          need: 'এই ঘরটি পূরণ করুন', badPhone: 'সঠিক মোবাইল নম্বর লিখুন', badMail: 'সঠিক ইমেইল লিখুন',
          sent: 'ধন্যবাদ! আপনার বার্তা পেয়েছি, শীঘ্রই যোগাযোগ করা হবে।', fix: 'লাল চিহ্নিত ঘরগুলো ঠিক করুন',
          open: 'এখন খোলা আছে', closed: 'এখন বন্ধ', opensAt: 'খুলবে সকাল ১০টায়' },
    en: { pick: 'Choose a subject', subjects: ['About a course', 'Admission & payment', 'Free seminar', 'Corporate training', 'Other'],
          need: 'Please fill in this field', badPhone: 'Enter a valid mobile number', badMail: 'Enter a valid email',
          sent: 'Thank you! We got your message and will contact you soon.', fix: 'Please fix the fields marked in red',
          open: 'Open now', closed: 'Closed now', opensAt: 'Opens at 10 AM' },
};
function initContactPage() {
    const $ = id => document.getElementById(id);
    const form = $('contactForm');
    const refresh = () => {
        const t = CT[currentLang];
        const sub = $('cfSubject'), v = sub.value;
        sub.innerHTML = `<option value="">${t.pick}</option>` + t.subjects.map((s, i) => `<option value="${i}">${s}</option>`).join('');
        sub.value = v;
        // open / closed badge: Saturday–Thursday 10:00–20:00, Bangladesh time
        const now = new Date(Date.now() + 6 * 36e5), day = now.getUTCDay(), h = now.getUTCHours();
        const open = day !== 5 && h >= 10 && h < 20;
        $('ctStatus').className = 'ct-status ' + (open ? 'open' : 'closed');
        $('ctStatus').innerHTML = `<i class="fa-solid fa-circle"></i> ${open ? t.open : `${t.closed} · ${t.opensAt}`}`;
    };
    const toLatin = s => s.replace(/[০-৯]/g, d => '০১২৩৪৫৬৭৮৯'.indexOf(d));
    const rules = {
        cfName: v => v.trim().length >= 2 || 'need',
        cfPhone: v => /^(?:\+?88)?01[3-9]\d{8}$/.test(toLatin(v).replace(/[\s-]/g, '')) || 'badPhone',
        cfEmail: v => !v.trim() || /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v.trim()) || 'badMail',
        cfSubject: v => v !== '' || 'need',
        cfMsg: v => v.trim().length >= 5 || 'need',
    };
    const check = id => {
        const el = $(id), r = rules[id](el.value), box = el.closest('.cf-field');
        box.classList.toggle('err', r !== true);
        box.querySelector('.cf-err').textContent = r === true ? '' : CT[currentLang][r];
        return r === true;
    };
    Object.keys(rules).forEach(id => $(id).addEventListener(id === 'cfSubject' ? 'change' : 'input', () => { if ($(id).closest('.cf-field').classList.contains('err')) check(id); }));
    form.addEventListener('submit', e => {
        e.preventDefault();
        const ok = Object.keys(rules).map(check).every(Boolean);
        if (!ok) { showToast(CT[currentLang].fix); form.querySelector('.cf-field.err input, .cf-field.err select, .cf-field.err textarea')?.focus(); return; }
        showToast(CT[currentLang].sent);
        form.reset();
    });
    document.addEventListener('langchange', () => { refresh(); form.querySelectorAll('.cf-field.err').forEach(f => check(f.querySelector('input,select,textarea').id)); });
    refresh();
}

/* =========================================================
   LIVE COURSE SEARCH — suggestions with photos while typing.
   Typo tolerant: "wordpres", "pyhton", "grafic" still find the course;
   when nothing is close, popular courses are suggested instead of "not found".
   ========================================================= */
// extra words people may type for each course (Bangla spelling, short names)
const COURSE_ALIASES = {
    1: 'ডিজিটাল মার্কেটিং এসইও এসএমএম ইমেইল মার্কেটিং smm seo email marketing facebook ফেসবুক',
    2: 'গ্রাফিক ডিজাইন গ্রাফিক্স ফটোশপ ইলাস্ট্রেটর photoshop illustrator graphics canva',
    3: 'ওয়েব ডেভেলপমেন্ট মার্ন রিয়্যাক্ট নোড জাভাস্ক্রিপ্ট react node javascript mongodb website',
    4: 'এসইও গুগল র‍্যাংকিং seo google ranking',
    5: 'এথিক্যাল হ্যাকিং সাইবার সিকিউরিটি হ্যাকিং hacking security',
    6: 'স্পোকেন ইংলিশ ইংরেজি ইংলিশ english ielts',
    7: 'ডিজিটাল মার্কেটিং ফ্রি বেসিক free marketing basic',
    8: 'ভিডিও এডিটিং প্রিমিয়ার আফটার ইফেক্টস ইউটিউব premiere after effects youtube capcut',
    9: 'পাইথন প্রোগ্রামিং জ্যাঙ্গো python django programming',
    10: 'ডাটা এন্ট্রি ডেটা এন্ট্রি এক্সেল কম্পিউটার বেসিক অফিস excel data entry computer office',
    11: 'এআই অটোমেশন এআই এজেন্ট আর্টিফিশিয়াল ইন্টেলিজেন্স ai agent automation n8n',
    12: 'ফ্লাটার অ্যাপ ডেভেলপমেন্ট মোবাইল অ্যাপ অ্যান্ড্রয়েড flutter app android mobile',
    13: 'ইউআই ইউএক্স ফিগমা ডিজাইন ui ux figma',
    14: 'ক্লাউড কম্পিউটিং ডেভঅপস cloud devops aws',
    15: 'আরডুইনো রোবটিক্স রোবট arduino robotics robot',
    16: 'বাচ্চাদের প্রোগ্রামিং কিডস স্ক্র্যাচ পাইথন kids scratch python children',
    17: 'অটোক্যাড ইঞ্জিনিয়ারিং ক্যাড autocad cad engineering',
    18: 'সোশ্যাল মিডিয়া মার্কেটিং ফেসবুক অ্যাডস মেটা social media facebook ads meta',
    19: 'ওয়ার্ডপ্রেস ওয়েবসাইট wordpress website',
    20: 'চ্যাটজিপিটি এআই টুলস chatgpt ai tools gpt',
};
const LS_T = {
    bn: { results: n => `কোর্স (${n})`, didYouMean: 'আপনি কি এগুলো খুঁজছেন?', popular: 'জনপ্রিয় কোর্স', noExact: q => `"${q}" নামে হুবহু কিছু নেই — এই কোর্সগুলো দেখতে পারেন`,
          all: 'সব ফলাফল দেখুন', cats: 'ক্যাটাগরি', hint: '↑ ↓ দিয়ে বাছাই, Enter দিয়ে খুলুন' },
    en: { results: n => `Courses (${n})`, didYouMean: 'Did you mean?', popular: 'Popular courses', noExact: q => `Nothing named "${q}" — you might like these`,
          all: 'See all results', cats: 'Categories', hint: 'Use ↑ ↓ to choose, Enter to open' },
};
const srchNorm = s => String(s).toLowerCase().normalize('NFC').replace(/[^\p{L}\p{N}\p{M}]+/gu, ' ').trim();
// edit distance that counts a swap of two neighbours as one typo
function typoDist(a, b) {
    const m = a.length, n = b.length, d = Array.from({ length: m + 1 }, (_, i) => [i, ...Array(n).fill(0)]);
    for (let j = 1; j <= n; j++) d[0][j] = j;
    for (let i = 1; i <= m; i++) for (let j = 1; j <= n; j++) {
        const cost = a[i - 1] === b[j - 1] ? 0 : 1;
        d[i][j] = Math.min(d[i - 1][j] + 1, d[i][j - 1] + 1, d[i - 1][j - 1] + cost);
        if (i > 1 && j > 1 && a[i - 1] === b[j - 2] && a[i - 2] === b[j - 1]) d[i][j] = Math.min(d[i][j], d[i - 2][j - 2] + 1);
    }
    return d[m][n];
}
const srchIndex = new Map();   // course id -> words it can be found by
function srchWords(c) {
    if (!srchIndex.has(c.id)) {
        const cat = catOf(c.cat), ty = typeOf(c.type);
        srchIndex.set(c.id, [...new Set(srchNorm([c.title, cat.bn, cat.en, ty.bn, ty.en, c.mentor.bn, c.mentor.en, COURSE_ALIASES[c.id] || ''].join(' ')).split(' '))]);
    }
    return srchIndex.get(c.id);
}
// 1 = exact word start, ~.9 = inside a word, .5-.85 = close with typos, 0 = no match
function tokenScore(tok, words) {
    let best = 0;
    const L = [...tok].length, allow = L <= 2 ? 0 : L <= 4 ? 1 : L <= 7 ? 2 : 3;
    for (const w of words) {
        if (w.startsWith(tok)) return 1;
        if (L >= 3 && w.includes(tok)) { best = Math.max(best, .9); continue; }
        if (!allow) continue;
        const cw = [...w], ct = [...tok];
        const d = Math.min(typoDist(ct, cw), typoDist(ct, cw.slice(0, L)) + (cw.length > L ? .5 : 0), typoDist(ct, cw.slice(0, L + 1)) + .5);
        if (d <= allow) best = Math.max(best, .85 - .35 * (d / allow));
    }
    return best;
}
function courseScore(c, q) {
    const toks = srchNorm(q).split(' ').filter(Boolean);
    if (!toks.length) return 0;
    const words = srchWords(c), sc = toks.map(t => tokenScore(t, words));
    const hit = sc.filter(Boolean).length;
    if (hit === 0 || hit < Math.ceil(toks.length / 2)) return 0;
    return sc.reduce((a, b) => a + b, 0) / toks.length;
}
const SRCH_MIN = .45;

function initLiveSearch(form) {
    const input = form.querySelector('input');
    if (!input) return;
    const onCoursesPage = !!document.getElementById('courseGrid');
    const box = document.createElement('div');
    box.className = 'ls-box'; box.hidden = true; box.setAttribute('data-no-i18n', ''); box.setAttribute('role', 'listbox');
    document.body.appendChild(box);
    input.setAttribute('autocomplete', 'off');
    input.setAttribute('role', 'combobox'); input.setAttribute('aria-expanded', 'false');
    let active = -1, timer;

    const place = () => {
        const r = form.getBoundingClientRect();
        box.style.left = (r.left + scrollX) + 'px';
        box.style.top = (r.bottom + scrollY + 10) + 'px';
        box.style.width = r.width + 'px';
    };
    const close = () => { box.hidden = true; active = -1; input.setAttribute('aria-expanded', 'false'); };
    const esc = s => escHTML(s);
    const mark = (title, q) => {
        let out = esc(title);
        srchNorm(q).split(' ').filter(t => t.length >= 2).forEach(t => {
            out = out.replace(new RegExp(`(${t.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')})`, 'ig'), '<mark>$1</mark>');
        });
        return out;
    };
    const small = id => IMG(id).replace('w=800', 'w=160');
    const item = (c, q) => {
        const cat = catOf(c.cat), ty = typeOf(c.type);
        return `<a class="ls-item" role="option" href="course.html?id=${c.id}">
            <img src="${small(c.img)}" alt="" loading="lazy">
            <span class="ls-txt"><b>${mark(c.title, q)}</b>
                <small><i class="fa-solid ${cat.icon}"></i> ${cat[currentLang]} <em style="--tc:${ty.color}">${ty[currentLang]}</em></small></span>
            <span class="ls-price">${c.price ? money(c.price) : `<i class="free">${UI[currentLang].free}</i>`}<small><i class="fa-solid fa-star"></i> ${digits(c.rating)}</small></span>
        </a>`;
    };

    function render() {
        const t = LS_T[currentLang], q = input.value.trim();
        const pop = [...COURSES].sort((a, b) => b.students - a.students);
        let head, list, note = '', cats = '';
        if (!q) { head = t.popular; list = pop; }
        else {
            const scored = COURSES.map(c => ({ c, s: courseScore(c, q) })).filter(x => x.s >= SRCH_MIN)
                .sort((a, b) => b.s - a.s || b.c.students - a.c.students);
            const exact = scored.filter(x => x.s >= .9);
            if (exact.length) { head = t.results(digits(exact.length)); list = exact.map(x => x.c); }
            else if (scored.length) { head = t.didYouMean; list = scored.map(x => x.c); }
            else { head = t.popular; note = t.noExact(esc(q)); list = pop; }
            const qs = srchNorm(q).split(' ');
            const mc = CATEGORIES.filter(cg => { const w = srchNorm(cg.bn + ' ' + cg.en).split(' '); return qs.every(tk => tokenScore(tk, w) >= .6); }).slice(0, 3);
            if (mc.length) cats = `<div class="ls-cats"><span>${t.cats}:</span>${mc.map(cg => `<a href="courses.html?cat=${cg.id}"><i class="fa-solid ${cg.icon}"></i> ${cg[currentLang]}</a>`).join('')}</div>`;
        }
        const shown = list;
        box.innerHTML = `
            ${note ? `<p class="ls-note"><i class="fa-regular fa-lightbulb"></i> ${note}</p>` : ''}
            ${cats}
            <div class="ls-head">${head}</div>
            <div class="ls-list">${shown.map(c => item(c, q)).join('')}</div>
            <div class="ls-foot"><span>${t.hint}</span>${q ? `<a href="courses.html?q=${encodeURIComponent(q)}" class="ls-all">${t.all} <i class="fa-solid fa-arrow-right"></i></a>` : ''}</div>`;
        active = -1; place(); box.hidden = false; input.setAttribute('aria-expanded', 'true');
        // show 5 courses (3 on phones); the rest are reached by scrolling (the scrollbar itself is hidden)
        const ls = box.querySelector('.ls-list'), its = items(), n = matchMedia('(max-width: 720px)').matches ? 3 : 5;
        ls.style.maxHeight = '';
        if (its.length > n) ls.style.maxHeight = Math.ceil(its[n - 1].getBoundingClientRect().bottom - ls.getBoundingClientRect().top + 8) + 'px';
        ls.scrollTop = 0; fade();
    }
    const fade = () => { const ls = box.querySelector('.ls-list'); if (ls) ls.classList.toggle('more', ls.scrollHeight - ls.scrollTop - ls.clientHeight > 4); };
    box.addEventListener('scroll', fade, true);
    const items = () => [...box.querySelectorAll('.ls-item')];
    const setActive = i => {
        const all = items(); if (!all.length) return;
        active = (i + all.length) % all.length;
        all.forEach((el, k) => el.classList.toggle('on', k === active));
        const ls = box.querySelector('.ls-list'), el = all[active];
        if (el.offsetTop < ls.scrollTop + ls.offsetTop) ls.scrollTop = el.offsetTop - ls.offsetTop;
        else if (el.offsetTop + el.offsetHeight > ls.scrollTop + ls.offsetTop + ls.clientHeight) ls.scrollTop = el.offsetTop + el.offsetHeight + 8 - ls.offsetTop - ls.clientHeight;
    };

    input.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(render, 120); });
    input.addEventListener('focus', render);
    input.addEventListener('keydown', e => {
        if (box.hidden && e.key === 'ArrowDown') { render(); return; }
        if (e.key === 'ArrowDown') { e.preventDefault(); setActive(active + 1); }
        else if (e.key === 'ArrowUp') { e.preventDefault(); setActive(active - 1); }
        else if (e.key === 'Escape') close();
        else if (e.key === 'Enter' && active >= 0 && !box.hidden) { e.preventDefault(); location.href = items()[active].href; }
    });
    form.addEventListener('submit', close);
    box.addEventListener('mousedown', e => e.preventDefault());   // keep focus in the input while clicking
    box.addEventListener('click', e => {
        const all = e.target.closest('.ls-all');
        if (all && onCoursesPage) { e.preventDefault(); close(); form.requestSubmit(); }
    });
    document.addEventListener('click', e => { if (!form.contains(e.target) && !box.contains(e.target)) close(); });
    window.addEventListener('resize', () => { if (!box.hidden) place(); });
    document.addEventListener('langchange', () => { if (!box.hidden) render(); });
}

/* =========================================================
   ACCOUNT — login / sign up (auth.html) and the header button
   No server yet: the account (name, email, phone — never the password)
   is kept in this browser only, so the flow can be tried end to end.
   ========================================================= */
const AT = {
    bn: { signIn: 'সাইন ইন', need: 'এই ঘরটি পূরণ করুন', badId: 'সঠিক ইমেইল বা মোবাইল নম্বর লিখুন', badMail: 'সঠিক ইমেইল লিখুন',
          badPhone: 'সঠিক মোবাইল নম্বর লিখুন (০১XXXXXXXXX)', shortPw: 'পাসওয়ার্ড কমপক্ষে ৬ অক্ষরের হতে হবে', noMatch: 'পাসওয়ার্ড দুটি মিলছে না',
          terms: 'শর্তাবলি মেনে নিতে টিক দিন', shortName: 'পূর্ণ নাম লিখুন', fix: 'লাল চিহ্নিত ঘরগুলো ঠিক করুন',
          strength: ['দুর্বল', 'মাঝারি', 'ভালো', 'শক্তিশালী'], social: p => `${p} দিয়ে লগইন শীঘ্রই চালু হবে`,
          sent: 'পাসওয়ার্ড রিসেট লিংক আপনার ইমেইলে পাঠানো হয়েছে', hi: n => `স্বাগতম, ${n}!`, loggedIn: 'আপনি সফলভাবে লগইন করেছেন',
          created: 'আপনার অ্যাকাউন্ট তৈরি হয়েছে', doneTxt: 'আপনার অ্যাকাউন্ট প্রস্তুত। এখন পছন্দের কোর্সে ভর্তি হয়ে শেখা শুরু করুন।',
          courses: 'কোর্সগুলো দেখুন', offers: 'চলমান অফার', logout: 'লগ আউট', loggedOut: 'আপনি লগ আউট করেছেন',
          pickSkill: 'একটি বিষয় বেছে নিন', pickExp: 'অভিজ্ঞতা বেছে নিন', exp: ['১ বছরের কম', '১ – ৩ বছর', '৩ – ৫ বছর', '৫ বছরের বেশি'],
          roleStudent: 'শিক্ষার্থী অ্যাকাউন্ট', roleTeacher: 'শিক্ষক অ্যাকাউন্ট', teacherCreated: 'শিক্ষক হিসেবে আবেদন জমা হয়েছে',
          doneTeacher: 'আপনার আবেদন আমরা পেয়েছি। যাচাইয়ের পর ২৪ ঘণ্টার মধ্যে আমাদের টিম আপনার সাথে যোগাযোগ করবে।', pending: 'যাচাই চলছে',
          member: 'সদস্য', show: 'পাসওয়ার্ড দেখুন', hide: 'পাসওয়ার্ড লুকান', student: 'শিক্ষার্থী',
          quick: [['fa-book-open', 'আমার কোর্স', 'courses.html'], ['fa-tags', 'অফার', 'offers.html'], ['fa-newspaper', 'ব্লগ', 'blog.html'], ['fa-headset', 'সাপোর্ট', 'contact.html']] },
    en: { signIn: 'Sign In', need: 'Please fill in this field', badId: 'Enter a valid email or mobile number', badMail: 'Enter a valid email',
          badPhone: 'Enter a valid mobile number (01XXXXXXXXX)', shortPw: 'Password must be at least 6 characters', noMatch: 'Passwords do not match',
          terms: 'Please accept the terms', shortName: 'Enter your full name', fix: 'Please fix the fields marked in red',
          strength: ['Weak', 'Fair', 'Good', 'Strong'], social: p => `Log in with ${p} is coming soon`,
          sent: 'A password reset link has been sent to your email', hi: n => `Welcome, ${n}!`, loggedIn: 'You are logged in',
          created: 'Your account has been created', doneTxt: 'Your account is ready. Enroll in a course you like and start learning.',
          courses: 'Browse courses', offers: 'Current offers', logout: 'Log out', loggedOut: 'You have logged out',
          pickSkill: 'Choose a subject', pickExp: 'Choose experience', exp: ['Less than 1 year', '1 – 3 years', '3 – 5 years', 'More than 5 years'],
          roleStudent: 'Student account', roleTeacher: 'Teacher account', teacherCreated: 'Your teacher application is in',
          doneTeacher: 'We have your application. After a quick check our team will contact you within 24 hours.', pending: 'Under review',
          member: 'Member', show: 'Show password', hide: 'Hide password', student: 'Student',
          quick: [['fa-book-open', 'My courses', 'courses.html'], ['fa-tags', 'Offers', 'offers.html'], ['fa-newspaper', 'Blog', 'blog.html'], ['fa-headset', 'Support', 'contact.html']] },
};
const acct = {
    user() { try { return JSON.parse(localStorage.getItem('pp-user') || sessionStorage.getItem('pp-user')); } catch { return null; } },
    signIn(u, remember) { (remember ? localStorage : sessionStorage).setItem('pp-user', JSON.stringify(u)); },
    signOut() { localStorage.removeItem('pp-user'); sessionStorage.removeItem('pp-user'); },
    saved() { try { return JSON.parse(localStorage.getItem('pp-account')) || null; } catch { return null; } },
};
const initialOf = n => ([...String(n).trim()][0] || '?').toUpperCase();

// header: "Sign In" button, or the signed-in person's name
function renderAccountBtn() {
    const btn = document.getElementById('signBtn'), ico = document.getElementById('acctIco');
    if (!btn) return;
    const u = acct.user();
    btn.setAttribute('data-no-i18n', '');
    btn.classList.toggle('signed', !!u);
    btn.innerHTML = u ? `<span class="sb-av">${escHTML(initialOf(u.name))}</span>${escHTML(u.name.split(/\s+/)[0])}` : AT[currentLang].signIn;
    if (ico) { ico.classList.toggle('signed', !!u); ico.innerHTML = u ? `<span class="sb-av">${escHTML(initialOf(u.name))}</span>` : '<i class="fa-regular fa-user"></i>'; }
}

function initAuthPage() {
    const $ = id => document.getElementById(id);
    const T = () => AT[currentLang];
    const box = $('auth'), tabs = $('authTabs');
    const panes = [...box.querySelectorAll('.auth-main [data-mode]:not(button):not(a)')];
    let mode = 'login', doneMsg = 'loggedIn';
    const toLatin = s => s.replace(/[০-৯]/g, d => '০১২৩৪৫৬৭৮৯'.indexOf(d));
    const isMail = v => /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v.trim());
    const isPhone = v => /^(?:\+?88)?01[3-9]\d{8}$/.test(toLatin(v).replace(/[\s-]/g, ''));

    function show(m, focus = true) {
        if (acct.user() && m !== 'done') m = 'done';
        mode = m;
        panes.forEach(p => { p.hidden = p.dataset.mode !== m; });
        tabs.hidden = m === 'done' || m === 'forgot';
        tabs.classList.toggle('to-signup', m === 'signup');
        tabs.querySelectorAll('button').forEach(b => { const on = b.dataset.mode === m; b.classList.toggle('active', on); b.setAttribute('aria-selected', on); });
        const pane = panes.find(p => p.dataset.mode === m);
        pane.classList.remove('af-in'); void pane.offsetWidth; pane.classList.add('af-in');
        if (m === 'done') renderDone();
        if (focus && m !== 'done' && matchMedia('(min-width: 721px)').matches) pane.querySelector('input')?.focus();
        const url = new URL(location.href);
        m === 'login' || m === 'done' ? url.searchParams.delete('mode') : url.searchParams.set('mode', m);
        history.replaceState(null, '', url);
    }

    function renderDone() {
        const t = T(), u = acct.user();
        if (!u) return;
        $('authDone').innerHTML = `
            <div class="ad-av">${escHTML(initialOf(u.name))}<i class="fa-solid fa-circle-check"></i></div>
            <span class="ad-tag"><i class="fa-solid fa-circle-check"></i> ${t[doneMsg]}</span>
            <span class="ad-role ${u.role === 'teacher' ? 'teacher' : ''}"><i class="fa-solid ${u.role === 'teacher' ? 'fa-chalkboard-user' : 'fa-user-graduate'}"></i> ${u.role === 'teacher' ? t.roleTeacher : t.roleStudent}${u.role === 'teacher' ? ` <em>${t.pending}</em>` : ''}</span>
            <h1>${t.hi(escHTML(u.name))}</h1>
            <p class="af-lead">${u.role === 'teacher' ? t.doneTeacher : t.doneTxt}</p>
            <div class="ad-info">
                ${u.email ? `<span><i class="fa-regular fa-envelope"></i> ${escHTML(u.email)}</span>` : ''}
                ${u.phone ? `<span><i class="fa-solid fa-mobile-screen"></i> ${escHTML(digits(u.phone))}</span>` : ''}
                ${u.role === 'teacher' && u.skill ? `<span><i class="fa-solid fa-book-open"></i> ${escHTML((CATEGORIES.find(c => c.id === u.skill) || {})[currentLang] || '')}</span>` : ''}
            </div>
            <div class="ad-quick">${t.quick.map(([ic, l, href]) => `<a href="${href}"><i class="fa-solid ${ic}"></i>${l}</a>`).join('')}</div>
            <a href="courses.html" class="btn btn-primary cf-submit">${t.courses} <i class="fa-solid fa-arrow-right"></i></a>
            <button type="button" class="ad-out js-logout"><i class="fa-solid fa-arrow-right-from-bracket"></i> ${t.logout}</button>`;
    }

    // validation, same look as the contact form
    const rules = {
        liId: v => !v.trim() ? 'need' : (isMail(v) || isPhone(v)) || 'badId',
        liPw: v => !v ? 'need' : v.length >= 6 || 'shortPw',
        suName: v => v.trim().length >= 3 || 'shortName',
        suPhone: v => !v.trim() ? 'need' : isPhone(v) || 'badPhone',
        suEmail: v => !v.trim() ? 'need' : isMail(v) || 'badMail',
        suPw: v => !v ? 'need' : v.length >= 6 || 'shortPw',
        suPw2: v => !v ? 'need' : v === $('suPw').value || 'noMatch',
        suTerms: (v, el) => el.checked || 'terms',
        suSkill: v => !isTeacher() || v !== '' || 'pickSkill',
        suExp: v => !isTeacher() || v !== '' || 'pickExp',
        fgEmail: v => !v.trim() ? 'need' : isMail(v) || 'badMail',
    };
    const check = id => {
        const el = $(id), r = rules[id](el.value, el), f = el.closest('.cf-field');
        f.classList.toggle('err', r !== true);
        f.querySelector('.cf-err').textContent = r === true ? '' : T()[r];
        return r === true;
    };
    const checkAll = form => [...form.querySelectorAll('input, select')].filter(i => rules[i.id]).map(i => check(i.id)).every(Boolean);
    // student / teacher choice
    const isTeacher = () => document.querySelector('input[name="suRole"]:checked')?.value === 'teacher';
    function fillTeacherSelects() {
        const t = T(), sk = $('suSkill'), ex = $('suExp'), a = sk.value, b = ex.value;
        sk.innerHTML = `<option value="">${t.pickSkill}</option>` + CATEGORIES.map(c => `<option value="${c.id}">${c[currentLang]}</option>`).join('');
        ex.innerHTML = `<option value="">${t.pickExp}</option>` + t.exp.map((x, i) => `<option value="${i}">${x}</option>`).join('');
        sk.value = a; ex.value = b;
    }
    function syncRole() {
        const tch = isTeacher();
        $('teacherFields').hidden = !tch;
        $('signupForm').classList.toggle('as-teacher', tch);
        if (!tch) ['suSkill', 'suExp'].forEach(id => { const f = $(id).closest('.cf-field'); f.classList.remove('err'); f.querySelector('.cf-err').textContent = ''; });
    }
    fillTeacherSelects();
    box.addEventListener('input', e => {
        const f = e.target.closest('.cf-field.err'); if (f && rules[e.target.id]) check(e.target.id);
        if (e.target.id === 'suPw') { meter(); if ($('suPw2').value) check('suPw2'); }
    });
    box.addEventListener('change', e => {
        if (e.target.name === 'suRole') { syncRole(); return; }
        if (rules[e.target.id] && e.target.closest('.err')) check(e.target.id);
    });

    function meter() {
        const v = $('suPw').value, m = $('pwMeter');
        let sc = 0;
        if (v.length >= 6) sc++;
        if (v.length >= 10) sc++;
        if (/[a-z]/.test(v) && /[A-Z]/.test(v)) sc++;
        if (/\d/.test(v) && /[^A-Za-z0-9]/.test(v)) sc++;
        sc = v ? Math.max(1, sc) : 0;
        m.className = 'pw-meter s' + sc;
        m.querySelector('span').textContent = sc ? T().strength[sc - 1] : '';
    }

    const fail = form => { showToast(T().fix); form.querySelector('.cf-field.err input, .cf-field.err select')?.focus(); };
    $('loginForm').addEventListener('submit', e => {
        e.preventDefault();
        if (!checkAll(e.target)) return fail(e.target);
        const id = $('liId').value.trim(), saved = acct.saved();
        const mine = saved && (saved.email.toLowerCase() === id.toLowerCase() || toLatin(saved.phone).replace(/\D/g, '').endsWith(toLatin(id).replace(/\D/g, '').slice(-10)));
        const name = mine ? saved.name : isMail(id) ? id.split('@')[0].replace(/[._-]+/g, ' ').replace(/\b\w/g, ch => ch.toUpperCase()) : T().student;
        acct.signIn({ name, email: mine ? saved.email : isMail(id) ? id : '', phone: mine ? saved.phone : isPhone(id) ? id : '', role: mine ? saved.role || 'student' : 'student', ...(mine && saved.skill ? { skill: saved.skill } : {}) }, $('liRemember').checked);
        e.target.reset(); $('liRemember').checked = true;
        doneMsg = 'loggedIn'; renderAccountBtn(); show('done'); showToast(T().hi(name));
    });
    $('signupForm').addEventListener('submit', e => {
        e.preventDefault();
        if (!checkAll(e.target)) return fail(e.target);
        const role = isTeacher() ? 'teacher' : 'student';
        const u = { name: $('suName').value.trim(), email: $('suEmail').value.trim(), phone: $('suPhone').value.trim(), role, ...(role === 'teacher' ? { skill: $('suSkill').value, exp: $('suExp').value } : {}) };
        localStorage.setItem('pp-account', JSON.stringify(u));   // no password is stored
        acct.signIn(u, true);
        e.target.reset(); meter(); syncRole();
        doneMsg = role === 'teacher' ? 'teacherCreated' : 'created'; renderAccountBtn(); show('done'); showToast(T()[doneMsg]);
    });
    $('forgotForm').addEventListener('submit', e => {
        e.preventDefault();
        if (!checkAll(e.target)) return fail(e.target);
        showToast(T().sent); e.target.reset(); show('login');
    });

    box.addEventListener('click', e => {
        const m = e.target.closest('.js-mode, #authTabs button');
        if (m) { e.preventDefault(); show(m.dataset.mode); return; }
        const eye = e.target.closest('.pw-eye');
        if (eye) {
            const inp = eye.parentElement.querySelector('input'), vis = inp.type === 'password';
            inp.type = vis ? 'text' : 'password';
            eye.innerHTML = `<i class="fa-regular fa-eye${vis ? '-slash' : ''}"></i>`;
            eye.setAttribute('aria-label', vis ? T().hide : T().show);
            return;
        }
        const soc = e.target.closest('.js-social');
        if (soc) { showToast(T().social(soc.dataset.p)); return; }
        if (e.target.closest('.js-logout')) { acct.signOut(); renderAccountBtn(); show('login'); showToast(T().loggedOut); }
    });

    document.addEventListener('langchange', () => {
        fillTeacherSelects();
        box.querySelectorAll('.cf-field.err input, .cf-field.err select').forEach(i => rules[i.id] && check(i.id));
        meter();
        if (mode === 'done') renderDone();
    });
    if (new URLSearchParams(location.search).get('role') === 'teacher') { document.querySelector('input[name="suRole"][value="teacher"]').checked = true; }
    syncRole();
    const want = new URLSearchParams(location.search).get('mode');
    show(['signup', 'forgot'].includes(want) ? want : 'login', false);
}

/* ---------- Newsletter box (blog + post pages) ---------- */
function initNewsletter() {
    const form = document.getElementById('newsForm');
    form.addEventListener('submit', e => {
        e.preventDefault();
        const inp = document.getElementById('newsEmail'), ok = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(inp.value.trim());
        inp.classList.toggle('err', !ok);
        showToast(ok ? (currentLang === 'en' ? 'Subscribed! New posts will reach your inbox.' : 'সাবস্ক্রাইব হয়েছে! নতুন লেখা আপনার ইনবক্সে পৌঁছে যাবে।')
                     : (currentLang === 'en' ? 'Enter a valid email' : 'সঠিক ইমেইল লিখুন'));
        if (ok) form.reset();
    });
}

// ---------- home: approvals carousel (loops both ways, autoplay, swipe) ----------
(function initApprCarousel() {
    const root = document.getElementById('apprCarousel');
    if (!root) return;
    const track = root.querySelector('.appr-track');
    const originals = [...track.children];
    const n = originals.length;
    let index = n, busy = false, timer = null, paused = false;

    // one copy before and one after the real cards, so the loop never shows an empty edge
    const build = () => {
        track.querySelectorAll('.appr-clone').forEach(c => c.remove());
        const copy = () => originals.map(c => { const k = c.cloneNode(true); k.classList.add('appr-clone'); k.setAttribute('aria-hidden', 'true'); return k; });
        track.prepend(...copy());
        track.append(...copy());
        place(false);
    };
    const step = () => track.children[1].getBoundingClientRect().left - track.children[0].getBoundingClientRect().left;
    const place = animate => {
        track.classList.toggle('anim', animate);
        track.style.transform = `translateX(${-index * step()}px)`;
    };
    const go = to => { if (busy) return; busy = true; index = to; place(true); };
    track.addEventListener('transitionend', e => {
        if (e.target !== track) return;
        if (index >= 2 * n) index -= n;
        if (index < n) index += n;
        place(false);
        busy = false;
    });

    const restart = () => {
        clearInterval(timer);
        timer = setInterval(() => { if (!paused && !document.hidden) go(index + 1); }, 3500);
    };
    root.addEventListener('click', e => {
        if (e.target.closest('.prev')) { go(index - 1); restart(); }
        else if (e.target.closest('.next')) { go(index + 1); restart(); }
    });
    let x0 = null;
    root.addEventListener('pointerdown', e => { if (e.pointerType !== 'mouse' && e.target.closest('.appr-track')) x0 = e.clientX; });
    root.addEventListener('pointerup', e => {
        if (x0 === null) return;
        const dx = e.clientX - x0; x0 = null;
        if (Math.abs(dx) > 40) { go(index + (dx < 0 ? 1 : -1)); restart(); }
    });
    root.addEventListener('mouseenter', () => { paused = true; });
    root.addEventListener('mouseleave', () => { paused = false; });
    root.addEventListener('focusin', () => { paused = true; });
    root.addEventListener('focusout', () => { paused = false; });
    window.addEventListener('resize', () => place(false));
    // the language switch translates the real cards; copy them again so the clones match
    document.addEventListener('langchange', () => setTimeout(build, 0));

    build();
    restart();
})();

// ---------- about: number cards count up once they scroll into view ----------
(function initAboutCounters() {
    const els = [...document.querySelectorAll('.ab-count')];
    if (!els.length) return;
    const show = (el, v) => {
        el._v = v;
        const dec = el.dataset.dec ? 1 : 0;
        const num = dec ? digits(v.toFixed(1)) : fmtNum(Math.round(v));
        el.textContent = num + (el.dataset['sfx' + (currentLang === 'bn' ? 'Bn' : 'En')] || '');
    };
    els.forEach(el => show(el, 0));
    const obs = new IntersectionObserver(entries => entries.forEach(en => {
        if (!en.isIntersecting) return;
        const el = en.target, to = parseFloat(el.dataset.to), t0 = performance.now();
        obs.unobserve(el);
        (function tick(now) {
            const p = Math.min((now - t0) / 1800, 1);
            show(el, to * (1 - Math.pow(1 - p, 3)));
            if (p < 1) requestAnimationFrame(tick); else el.dataset.done = '1';
        })(t0);
    }), { threshold: .4 });
    els.forEach(el => obs.observe(el));
    // switching language redraws the numbers in that language's digits
    document.addEventListener('langchange', () => els.forEach(el => show(el, el._v || 0)));
})();

/* =========================================================
   SUCCESS STORIES — home grid (first 8) and the Feedback page (all).
   A click plays the sample clip until the real student videos are added.
   ========================================================= */
const STORIES = [
    { img: 'images/stories/web-dev-job.jpg', course: 3, bn: "ওয়েব ডেভেলপমেন্ট শিখে পড়াশোনার পাশাপাশি চাকরি", en: "Landed a job while still studying, thanks to web development" },
    { img: 'images/stories/first-dollar.jpg', course: 1, bn: "৩ মাসেই প্রথম ডলার ইনকাম", en: "First dollar income in just 3 months" },
    { img: 'images/stories/graphic-design.jpg', course: 2, bn: "গ্রাফিক ডিজাইনে মাসে লাখ টাকার আয়", en: "Earning a lakh taka a month from graphic design" },
    { img: 'images/stories/foreign-client.jpg', course: 2, bn: "মাত্র ৮ ক্লাসেই প্রথম বিদেশি ক্লায়েন্ট", en: "First international client after only 8 classes" },
    { img: 'images/stories/homemaker-freelancer.jpg', course: 1, bn: "গৃহিণী থেকে সফল ফ্রিল্যান্সার", en: "From homemaker to successful freelancer" },
    { img: 'images/stories/marketing-agency.jpg', course: 18, bn: "ডিজিটাল মার্কেটিং দিয়ে নিজের এজেন্সি", en: "An agency of my own with digital marketing" },
    { img: 'photo-1559629819-638a8f0a4303', course: 8, bn: "ভিডিও এডিটিং শিখে ইউটিউবে সফল ক্যারিয়ার", en: "A YouTube career built on video editing" },
    { img: 'photo-1706943262459-3ef6ce03305c', course: 13, bn: "UI/UX ডিজাইনে রিমোট চাকরি", en: "A remote job in UI/UX design" },
    { img: 'photo-1762709412743-3395ed866302', course: 9, bn: "পাইথন শিখে সফটওয়্যার কোম্পানিতে চাকরি", en: "Learned Python, joined a software company" },
    { img: 'photo-1764740128390-4196892b3f61', course: 6, bn: "স্পোকেন ইংলিশে আত্মবিশ্বাস, এখন বিদেশি ক্লায়েন্টের সাথে মিটিং", en: "Confident in English, now meeting overseas clients" },
    { img: 'photo-1632736849027-25b799ad1527', course: 11, bn: "AI অটোমেশনে অফিসের কাজ অর্ধেক সময়ে", en: "Office work done in half the time with AI automation" },
    { img: 'photo-1690037901153-7fd75205941a', course: 1, bn: "SEO আর সোশ্যাল মিডিয়া শিখে এজেন্সিতে চাকরি", en: "Hired at an agency after learning SEO and social media" },
];
const STORY_IMG = s => s.img.startsWith('images/') ? s.img : `https://images.unsplash.com/${s.img}?w=600&h=1066&fit=crop&crop=faces&q=72&auto=format`;
const ST_T = {
    bn: { view: 'কোর্সটি দেখুন', close: 'বন্ধ করুন' },
    en: { view: 'View Course', close: 'Close' },
};
let storyModal = null;
function openStory(s) {
    const t = ST_T[currentLang], c = COURSES.find(x => x.id === s.course), cat = catOf(c.cat);
    if (!storyModal) {
        storyModal = document.createElement('div');
        storyModal.className = 'vp-modal';
        storyModal.setAttribute('data-no-i18n', '');
        storyModal.innerHTML = `
            <div class="vp-dialog" role="dialog" aria-modal="true">
                <button type="button" class="vp-close"><i class="fa-solid fa-xmark"></i></button>
                <div class="vp-frame"><video controls playsinline preload="none"></video></div>
                <div class="vp-meta"><div><span class="ccat"></span><h3></h3><p></p></div><a class="btn btn-primary"></a></div>
            </div>`;
        document.body.appendChild(storyModal);
        const close = () => { storyModal.classList.remove('open'); storyModal.querySelector('video').pause(); document.body.style.overflow = ''; };
        storyModal.addEventListener('click', e => { if (e.target === storyModal || e.target.closest('.vp-close')) close(); });
        document.addEventListener('keydown', e => { if (e.key === 'Escape' && storyModal.classList.contains('open')) close(); });
        document.addEventListener('langchange', () => { if (storyModal.classList.contains('open')) close(); });
    }
    const m = storyModal, v = m.querySelector('video'), link = m.querySelector('.vp-meta .btn');
    m.querySelector('.vp-close').setAttribute('aria-label', t.close);
    m.querySelector('.ccat').innerHTML = `<i class="fa-solid ${cat.icon}"></i> ${Lng(cat)}`;
    m.querySelector('h3').textContent = Lng(s);
    m.querySelector('p').textContent = c.title;
    link.href = `course.html?id=${c.id}`;
    link.innerHTML = `${t.view} <i class="fa-solid fa-arrow-right"></i>`;
    v.poster = STORY_IMG(s);
    v.src = LESSON_VIDEO;
    m.classList.add('open');
    document.body.style.overflow = 'hidden';
    v.play().catch(() => {});
}
(function initStoryGrid() {
    const grid = document.getElementById('storyGrid');
    if (!grid) return;
    const list = STORIES.slice(0, +grid.dataset.limit || STORIES.length);
    const render = () => {
        grid.innerHTML = list.map((s, i) => {
            const c = COURSES.find(x => x.id === s.course);
            return `
            <a href="course.html?id=${c.id}" class="story reel st-card s${i % 3 + 1}" data-i="${i}">
                <img class="story-img" src="${STORY_IMG(s)}" alt="" loading="lazy">
                <span class="reel-badge"><i class="fa-solid fa-clapperboard"></i> Reels</span>
                <span class="play"><i class="fa-solid fa-play"></i></span>
                <span class="st-text"><h3>${Lng(s)}</h3><small>${Lng(catOf(c.cat))}</small></span>
            </a>`;
        }).join('');
    };
    grid.addEventListener('click', e => {
        const card = e.target.closest('.st-card'); if (!card) return;
        e.preventDefault();
        openStory(list[+card.dataset.i]);
    });
    document.addEventListener('langchange', render);
    render();
})();

/* ---------- Student reviews page: every review, filtered by course ---------- */
(function initReviewsPage() {
    const grid = document.getElementById('rvGrid');
    if (!grid) return;
    const tabs = document.getElementById('rvTabs');
    const all = reviewItems();
    let filter = +new URLSearchParams(location.search).get('course') || 0;
    if (!all.some(r => r.course === filter)) filter = 0;
    const render = () => {
        reviewTabs(tabs, all, filter);
        grid.innerHTML = (filter ? all.filter(r => r.course === filter) : all).map(r => reviewCard(r, false)).join('');
    };
    tabs.addEventListener('click', e => {
        const b = e.target.closest('.sr-tab'); if (!b) return;
        filter = +b.dataset.course;
        history.replaceState(null, '', filter ? `?course=${filter}` : location.pathname);
        render();
    });
    document.addEventListener('langchange', render);
    render();
})();

/* =========================================================
   MENTORS — names, roles, photos and bios come from BLOG_AUTHORS
   ========================================================= */
const MENTORS = [
    {
        "id": "hasan",
        "a": 1,
        "field": {
            "bn": "বেসিক কম্পিউটার",
            "en": "Basic Computer"
        },
        "skills": [
            "MS Word",
            "MS Excel",
            "PowerPoint",
            "Google Workspace",
            "Zoom"
        ],
        "topics": {
            "bn": [
                "কম্পিউটারের মৌলিক ব্যবহার ও ফাইল ব্যবস্থাপনা",
                "MS Word, Excel ও PowerPoint",
                "ইন্টারনেট, ইমেইল ও অনলাইন নিরাপত্তা",
                "বাংলা ও ইংরেজি টাইপিং"
            ],
            "en": [
                "Computer basics and file management",
                "MS Word, Excel and PowerPoint",
                "Internet, email and staying safe online",
                "Bangla and English typing"
            ]
        }
    },
    {
        "id": "nipa",
        "a": 2,
        "field": {
            "bn": "ব্র্যান্ডিং ও UI/UX ডিজাইন",
            "en": "Branding & UI/UX Design"
        },
        "skills": [
            "Photoshop",
            "Illustrator",
            "Figma",
            "Canva",
            "Midjourney"
        ],
        "topics": {
            "bn": [
                "লোগো ও ব্র্যান্ড আইডেন্টিটি ডিজাইন",
                "সোশ্যাল মিডিয়া ও প্রিন্ট ডিজাইন",
                "Figma-তে UI/UX ডিজাইন",
                "পোর্টফোলিও তৈরি ও ক্লায়েন্টের সাথে কাজ"
            ],
            "en": [
                "Logo and brand identity design",
                "Social media and print design",
                "UI/UX design in Figma",
                "Building a portfolio and working with clients"
            ]
        }
    },
    {
        "id": "shovon",
        "a": 3,
        "field": {
            "bn": "ওয়ার্ডপ্রেস ওয়েবসাইট ডিজাইন",
            "en": "WordPress Website Design"
        },
        "skills": [
            "WordPress",
            "Elementor",
            "WooCommerce",
            "HTML5",
            "CSS3"
        ],
        "topics": {
            "bn": [
                "ডোমেইন, হোস্টিং ও ওয়ার্ডপ্রেস সেটআপ",
                "Elementor দিয়ে পেজ ডিজাইন",
                "WooCommerce দিয়ে অনলাইন শপ",
                "ওয়েবসাইটের স্পিড ও নিরাপত্তা"
            ],
            "en": [
                "Domain, hosting and WordPress setup",
                "Page design with Elementor",
                "Online shops with WooCommerce",
                "Website speed and security"
            ]
        }
    },
    {
        "id": "belal",
        "a": 5,
        "field": {
            "bn": "ডিজিটাল মার্কেটিং",
            "en": "Digital Marketing"
        },
        "skills": [
            "Meta Ads Manager",
            "Google Ads",
            "Google Analytics 4",
            "Search Console",
            "Mailchimp"
        ],
        "topics": {
            "bn": [
                "ফেসবুক ও ইনস্টাগ্রাম মার্কেটিং",
                "SEO ও গুগল র‍্যাংকিং",
                "পেইড অ্যাড ক্যাম্পেইন",
                "ইমেইল মার্কেটিং ও রিপোর্টিং"
            ],
            "en": [
                "Facebook and Instagram marketing",
                "SEO and Google ranking",
                "Paid ad campaigns",
                "Email marketing and reporting"
            ]
        }
    }
];
const MT_T = {
    bn: { profile: 'প্রোফাইল দেখুন', back: 'সকল মেন্টর', about: 'পরিচিতি', topics: 'যা শেখান', skills: 'দক্ষতা ও টুলস', talk: 'ফ্রি কাউন্সেলিং নিন', site: 'প্রযুক্তির পাঠশালা ইনস্টিটিউট' },
    en: { profile: 'View Profile', back: 'All Mentors', about: 'About', topics: 'What they teach', skills: 'Skills & Tools', talk: 'Get Free Counselling', site: 'Projuktir Pathshala Institute' },
};
(function initMentorsPage() {
    const grid = document.getElementById('mentorGrid');
    if (!grid) return;
    const render = () => {
        const t = MT_T[currentLang];
        grid.innerHTML = MENTORS.map(m => {
            const p = BLOG_AUTHORS[m.id], a = p[currentLang], url = `mentor.html?id=${m.id}`;
            return `
            <div class="mentor">
                <a href="${url}" class="mentor-photo a${m.a}"><img src="${p.img}" alt="${a.name}" loading="lazy"></a>
                <h3><a href="${url}">${a.name}</a></h3>
                <span class="role">${a.role}</span>
                <p>${Lng(m.field)}</p>
                <a href="${url}">${t.profile} <i class="fa-solid fa-arrow-right"></i></a>
            </div>`;
        }).join('');
    };
    document.addEventListener('langchange', render);
    render();
})();
(function initMentorPage() {
    const root = document.getElementById('mentorProfile');
    if (!root) return;
    const m = MENTORS.find(x => x.id === new URLSearchParams(location.search).get('id')) || MENTORS[0];
    const render = () => {
        const t = MT_T[currentLang], p = BLOG_AUTHORS[m.id], a = p[currentLang];
        document.title = `${a.name} | ${t.site}`;
        root.innerHTML = `
            <a class="mp-back" href="mentors.html"><i class="fa-solid fa-arrow-left"></i> ${t.back}</a>
            <div class="mp-grid">
                <aside class="mp-card">
                    <div class="mp-photo mentor-photo a${m.a}"><img src="${p.img}" alt="${a.name}"></div>
                    <h1>${a.name}</h1>
                    <span class="role">${a.role}</span>
                    <span class="mp-field"><i class="fa-solid fa-briefcase"></i> ${Lng(m.field)}</span>
                    <div class="mp-social">
                        <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                        <a href="#" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
                    </div>
                    <a href="contact.html" class="btn btn-primary"><i class="fa-solid fa-headset"></i> ${t.talk}</a>
                </aside>
                <div class="mp-main">
                    <section class="mp-box"><h2><i class="fa-regular fa-user"></i> ${t.about}</h2><p>${a.bio}</p></section>
                    <section class="mp-box"><h2><i class="fa-solid fa-book-open"></i> ${t.topics}</h2>
                        <ul class="mp-topics">${m.topics[currentLang].map(x => `<li><i class="fa-solid fa-circle-check"></i> ${x}</li>`).join('')}</ul></section>
                    <section class="mp-box"><h2><i class="fa-solid fa-screwdriver-wrench"></i> ${t.skills}</h2>
                        <div class="mp-skills">${m.skills.map(toolChip).join('')}</div></section>
                </div>
            </div>`;
    };
    document.addEventListener('langchange', render);
    render();
})();

/* =========================================================
   POLICIES — terms, privacy, refund and disclaimer on one page (legal.html?p=...)
   Sample wording: have it checked before relying on it.
   ========================================================= */
const LEGAL = {
  "terms": {
    "icon": "fa-file-contract",
    "bn": {
      "nav": "শর্তাবলি",
      "title": [
        "শর্তাবলি",
        "ও নিয়মাবলি"
      ],
      "intro": "প্রযুক্তির পাঠশালা ইনস্টিটিউটের ওয়েবসাইট ব্যবহার এবং যেকোনো কোর্সে ভর্তির মাধ্যমে আপনি নিচের শর্তাবলি মেনে নিচ্ছেন। ভর্তির আগে অনুগ্রহ করে মনোযোগ দিয়ে পড়ুন।",
      "sections": [
        [
          "ভর্তি ও অ্যাকাউন্ট",
          [
            "ভর্তির সময় নিজের সঠিক নাম, মোবাইল নম্বর ও ইমেইল দিতে হবে।",
            "একটি অ্যাকাউন্ট শুধু একজন শিক্ষার্থী ব্যবহার করতে পারবেন; অ্যাকাউন্টের পাসওয়ার্ড গোপন রাখার দায়িত্ব শিক্ষার্থীর।",
            "ভুল তথ্য দিলে ভর্তি বাতিল করা হতে পারে।"
          ]
        ],
        [
          "কোর্স ফি ও পেমেন্ট",
          [
            "কোর্স ফি ওয়েবসাইটে দেখানো দাম অনুযায়ী প্রযোজ্য; অফারের দাম শুধু অফারের নির্দিষ্ট সময়ের জন্য।",
            "পেমেন্ট বিকাশ, নগদ, রকেট, ব্যাংক ট্রান্সফার বা ক্যাম্পাসে সরাসরি করা যায়।",
            "কিস্তিতে ভর্তি হলে নির্ধারিত তারিখের মধ্যে বাকি ফি পরিশোধ করতে হবে।"
          ]
        ],
        [
          "ক্লাস ও সময়সূচি",
          "ব্যাচের সময়সূচি ভর্তির সময় জানিয়ে দেওয়া হয়। প্রয়োজনে ক্লাসের সময় বা মেন্টর পরিবর্তন হতে পারে; সেক্ষেত্রে আগে থেকেই শিক্ষার্থীদের জানানো হবে। প্রতিটি লাইভ ক্লাসের রেকর্ডিং কোর্সের সময়কাল জুড়ে দেখা যাবে।"
        ],
        [
          "কোর্স কনটেন্টের ব্যবহার",
          "ক্লাস রেকর্ডিং, নোট, ফাইল ও অন্যান্য কনটেন্ট শুধু নিজের শেখার জন্য। এগুলো অন্য কারও সাথে শেয়ার, বিক্রি, ডাউনলোড করে বিতরণ বা পুনঃপ্রকাশ করা যাবে না।"
        ],
        [
          "আচরণবিধি",
          [
            "ক্লাসে ও সাপোর্ট গ্রুপে সবার প্রতি সম্মানজনক আচরণ করতে হবে।",
            "অশালীন ভাষা, হয়রানি বা স্প্যাম করা যাবে না।",
            "নিয়ম ভাঙলে সতর্ক করা হবে; বারবার ভাঙলে কোনো ফেরত ছাড়াই ভর্তি বাতিল হতে পারে।"
          ]
        ],
        [
          "সার্টিফিকেট",
          "কোর্সের নির্ধারিত ক্লাস, অ্যাসাইনমেন্ট ও ফাইনাল প্রজেক্ট সম্পন্ন করলে সার্টিফিকেট দেওয়া হয়।"
        ],
        [
          "শর্তাবলির পরিবর্তন",
          "প্রয়োজনে এই শর্তাবলি হালনাগাদ করা হতে পারে। সর্বশেষ সংস্করণ সবসময় এই পেজে পাওয়া যাবে।"
        ]
      ]
    },
    "en": {
      "nav": "Terms & Conditions",
      "title": [
        "Terms",
        "& Conditions"
      ],
      "intro": "By using the Projuktir Pathshala Institute website or enrolling in any of our courses, you agree to the terms below. Please read them carefully before you enrol.",
      "sections": [
        [
          "Enrolment and account",
          [
            "Give your correct name, mobile number and email when you enrol.",
            "An account is for one learner only, and keeping its password private is the learner's responsibility.",
            "Enrolment may be cancelled if the information given is false."
          ]
        ],
        [
          "Course fees and payment",
          [
            "Course fees are as shown on the website; offer prices apply only for the offer period.",
            "You can pay by bKash, Nagad, Rocket, bank transfer or in person at the campus.",
            "If you enrol in instalments, the rest of the fee must be paid by the agreed dates."
          ]
        ],
        [
          "Classes and schedule",
          "The batch schedule is shared when you enrol. Class times or mentors may change when needed, and learners will be told in advance. Recordings of every live class stay available for the length of the course."
        ],
        [
          "Use of course content",
          "Class recordings, notes, files and other content are for your own learning only. They may not be shared, sold, downloaded for distribution or republished."
        ],
        [
          "Code of conduct",
          [
            "Treat everyone in class and in the support group with respect.",
            "No offensive language, harassment or spam.",
            "Breaking the rules brings a warning; repeated breaches may cancel the enrolment without a refund."
          ]
        ],
        [
          "Certificate",
          "A certificate is given once the course's set classes, assignments and final project are complete."
        ],
        [
          "Changes to these terms",
          "These terms may be updated when needed. The latest version is always on this page."
        ]
      ]
    }
  },
  "privacy": {
    "icon": "fa-user-shield",
    "bn": {
      "nav": "প্রাইভেসি ও কুকিজ",
      "title": [
        "প্রাইভেসি",
        "ও কুকিজ পলিসি"
      ],
      "intro": "আপনার ব্যক্তিগত তথ্যের গোপনীয়তা আমাদের কাছে গুরুত্বপূর্ণ। আমরা কোন তথ্য সংগ্রহ করি, কেন করি আর কীভাবে সুরক্ষিত রাখি, তা এই পেজে জানানো হলো।",
      "sections": [
        [
          "যে তথ্য সংগ্রহ করি",
          [
            "নাম, মোবাইল নম্বর, ইমেইল ও প্রয়োজনে ঠিকানা।",
            "পেমেন্টের রেফারেন্স নম্বর (কার্ড বা পিন নম্বর আমরা সংরক্ষণ করি না)।",
            "কোর্সের অগ্রগতি, অ্যাসাইনমেন্ট ও ক্লাসে উপস্থিতি।",
            "ওয়েবসাইট ব্যবহারের সাধারণ তথ্য, যেমন ডিভাইস ও ব্রাউজারের ধরন।"
          ]
        ],
        [
          "তথ্যের ব্যবহার",
          [
            "ভর্তি, ক্লাসের আপডেট ও সাপোর্ট দিতে।",
            "সার্টিফিকেট তৈরি ও যাচাই করতে।",
            "আপনার সম্মতি থাকলে নতুন কোর্স ও অফারের খবর জানাতে।",
            "ওয়েবসাইট ও ক্লাসের মান উন্নত করতে।"
          ]
        ],
        [
          "কুকিজ ও ব্রাউজারে সংরক্ষিত তথ্য",
          "ভাষা, উইশলিস্ট ও লগইনের মতো পছন্দ মনে রাখতে আপনার ব্রাউজারে ছোট কিছু তথ্য সংরক্ষণ করা হয়। ব্রাউজারের সেটিংস থেকে যেকোনো সময় এগুলো মুছে ফেলতে পারেন; তবে তখন কিছু সুবিধা ঠিকমতো কাজ নাও করতে পারে।"
        ],
        [
          "তথ্য শেয়ার",
          "আমরা আপনার তথ্য কারও কাছে বিক্রি করি না। শুধু পেমেন্ট সেবাদাতা, ক্লাসের প্ল্যাটফর্ম বা আইনি প্রয়োজনে যতটুকু দরকার, ততটুকুই শেয়ার করা হয়।"
        ],
        [
          "তথ্যের নিরাপত্তা",
          "আপনার তথ্য সুরক্ষিত রাখতে আমরা প্রয়োজনীয় প্রযুক্তিগত ও প্রশাসনিক ব্যবস্থা নিই, এবং শুধু দায়িত্বপ্রাপ্ত কর্মীরাই তা দেখতে পারেন।"
        ],
        [
          "আপনার অধিকার",
          "নিজের তথ্য দেখা, সংশোধন বা মুছে ফেলার অনুরোধ করতে পারেন, এবং যেকোনো সময় প্রচারমূলক মেসেজ বন্ধ করতে পারেন। এজন্য নিচের ইমেইল বা ফোনে যোগাযোগ করুন।"
        ]
      ]
    },
    "en": {
      "nav": "Privacy & Cookies",
      "title": [
        "Privacy",
        "& Cookies Policy"
      ],
      "intro": "The privacy of your personal information matters to us. This page explains what we collect, why we collect it and how we keep it safe.",
      "sections": [
        [
          "What we collect",
          [
            "Your name, mobile number, email and, when needed, your address.",
            "Payment reference numbers (we never store card numbers or PINs).",
            "Course progress, assignments and class attendance.",
            "General website usage, such as device and browser type."
          ]
        ],
        [
          "How we use it",
          [
            "To handle enrolment, class updates and support.",
            "To issue and verify certificates.",
            "With your consent, to tell you about new courses and offers.",
            "To improve the website and our classes."
          ]
        ],
        [
          "Cookies and data saved in your browser",
          "Small pieces of data are saved in your browser to remember choices such as language, wishlist and sign-in. You can clear them from your browser settings at any time, though some features may then not work properly."
        ],
        [
          "Sharing",
          "We never sell your information. We share only what is needed with payment providers, class platforms or where the law requires it."
        ],
        [
          "Keeping it safe",
          "We take the technical and administrative steps needed to protect your information, and only authorised staff can see it."
        ],
        [
          "Your rights",
          "You can ask to see, correct or delete your information, and you can stop promotional messages at any time. Contact us by the email or phone below."
        ]
      ]
    }
  },
  "refund": {
    "icon": "fa-rotate-left",
    "bn": {
      "nav": "রিফান্ড পলিসি",
      "title": [
        "রিফান্ড",
        "পলিসি"
      ],
      "intro": "আমরা চাই প্রতিটি শিক্ষার্থী বুঝে-শুনে ভর্তি হোক। তাই ভর্তির আগে ফ্রি সেমিনার ও কাউন্সেলিংয়ের সুযোগ রাখা হয়েছে। এরপরও কোনো কারণে কোর্স চালিয়ে যেতে না পারলে নিচের নিয়মে ফি ফেরত বা ব্যাচ পরিবর্তনের সুযোগ আছে।",
      "sections": [
        [
          "কখন ফি ফেরত পাবেন",
          [
            "ব্যাচের প্রথম ক্লাস শুরুর আগে বাতিল করলে সম্পূর্ণ ফি ফেরত দেওয়া হবে।",
            "প্রথম দুটি ক্লাসের মধ্যে আবেদন করলে পরিশোধিত ফি-র ৫০% ফেরত দেওয়া হবে।",
            "আমাদের কারণে কোর্স বা ব্যাচ বাতিল হলে সম্পূর্ণ ফি ফেরত দেওয়া হবে।"
          ]
        ],
        [
          "কখন ফি ফেরত হবে না",
          [
            "তৃতীয় ক্লাস শুরু হওয়ার পর।",
            "রেকর্ডেড কোর্সের কনটেন্ট দেখা শুরু করার পর।",
            "ফ্রি কোর্স বা অফারের সাথে পাওয়া গিফট কোর্সের ক্ষেত্রে।",
            "আচরণবিধি ভাঙার কারণে ভর্তি বাতিল হলে।"
          ]
        ],
        [
          "ব্যাচ পরিবর্তন",
          "ব্যক্তিগত কারণে ক্লাস চালিয়ে যেতে না পারলে কোর্স চলাকালীন একবার পরের যেকোনো ব্যাচে ফ্রি ট্রান্সফার নিতে পারবেন।"
        ],
        [
          "আবেদনের নিয়ম",
          "ভর্তির নাম, মোবাইল নম্বর ও পেমেন্টের রেফারেন্স নম্বরসহ নিচের ইমেইলে বা ফোনে আবেদন করুন। অনুমোদনের পর ৭–১০ কার্যদিবসের মধ্যে যে মাধ্যমে পেমেন্ট করেছিলেন, সেই মাধ্যমেই টাকা ফেরত দেওয়া হবে।"
        ],
        [
          "চার্জ",
          "মোবাইল ব্যাংকিং বা ব্যাংকের লেনদেন খরচ ফেরতের পরিমাণ থেকে বাদ যেতে পারে।"
        ]
      ]
    },
    "en": {
      "nav": "Refund Policy",
      "title": [
        "Refund",
        "Policy"
      ],
      "intro": "We want every learner to enrol knowing exactly what they are joining, which is why there are free seminars and counselling before you enrol. If you still cannot continue a course, you can get a refund or change batch under the rules below.",
      "sections": [
        [
          "When you get a refund",
          [
            "Cancel before the batch's first class and the full fee is refunded.",
            "Apply within the first two classes and 50% of the fee paid is refunded.",
            "If we cancel a course or batch, the full fee is refunded."
          ]
        ],
        [
          "When there is no refund",
          [
            "After the third class has started.",
            "Once you have started watching a recorded course.",
            "For free courses and gift courses that come with an offer.",
            "When enrolment is cancelled for breaking the code of conduct."
          ]
        ],
        [
          "Changing batch",
          "If personal reasons stop you from continuing, you can move once, free of charge, to any later batch while the course is running."
        ],
        [
          "How to apply",
          "Write to the email below or call us with the name you enrolled under, your mobile number and the payment reference. Once approved, the money is returned within 7–10 working days, by the same method you paid with."
        ],
        [
          "Charges",
          "Mobile banking or bank transfer charges may be deducted from the refund."
        ]
      ]
    }
  },
  "disclaimer": {
    "icon": "fa-circle-exclamation",
    "bn": {
      "nav": "ডিসক্লেইমার",
      "title": [
        "ডিসক্লেইমার",
        ""
      ],
      "intro": "এই ওয়েবসাইটের তথ্য সাধারণ ধারণা দেওয়ার জন্য। তথ্যগুলো সঠিক ও হালনাগাদ রাখতে আমরা সবসময় চেষ্টা করি, তবে কোর্সের বিষয়বস্তু, ফি ও সময়সূচি পরিবর্তন হতে পারে।",
      "sections": [
        [
          "আয় বা চাকরির নিশ্চয়তা নয়",
          "সাফল্যের গল্প ও রিভিউগুলো আমাদের শিক্ষার্থীদের নিজস্ব অভিজ্ঞতা। কোর্স করলেই নির্দিষ্ট আয় বা চাকরির নিশ্চয়তা দেওয়া হয় না; ফলাফল নির্ভর করে শিক্ষার্থীর নিজের চেষ্টা, অনুশীলন আর বাজারের চাহিদার ওপর।"
        ],
        [
          "তৃতীয় পক্ষের প্ল্যাটফর্ম",
          "Fiverr, Upwork, Facebook, Google-এর মতো প্ল্যাটফর্মের নিয়ম ও সিদ্ধান্ত তাদের নিজস্ব। সেসব প্ল্যাটফর্মে অ্যাকাউন্ট বন্ধ হওয়া বা পেমেন্ট আটকে যাওয়ার দায় আমাদের নয়।"
        ],
        [
          "বাইরের লিংক",
          "ওয়েবসাইটে অন্য সাইটের লিংক থাকতে পারে। সেসব সাইটের বিষয়বস্তু ও প্রাইভেসি নীতির দায় সংশ্লিষ্ট সাইটের।"
        ],
        [
          "ট্রেডমার্ক",
          "ওয়েবসাইটে উল্লেখ করা টুল, সফটওয়্যার ও প্ল্যাটফর্মের নাম ও লোগো তাদের নিজ নিজ মালিকের। শুধু কোর্সের বিষয়বস্তু বোঝাতে এগুলো ব্যবহার করা হয়েছে।"
        ],
        [
          "ছবি ও উদাহরণ",
          "ওয়েবসাইটের কিছু ছবি ও উদাহরণ বোঝানোর সুবিধার জন্য ব্যবহার করা হয়েছে, এবং বাস্তব ক্লাস বা ক্যাম্পাসের সাথে হুবহু নাও মিলতে পারে।"
        ]
      ]
    },
    "en": {
      "nav": "Disclaimer",
      "title": [
        "Disclaimer",
        ""
      ],
      "intro": "The information on this website is for general guidance. We always try to keep it accurate and up to date, but course content, fees and schedules can change.",
      "sections": [
        [
          "No guarantee of income or a job",
          "Success stories and reviews are our learners' own experiences. Taking a course does not guarantee any particular income or job; results depend on each learner's effort, practice and market demand."
        ],
        [
          "Third-party platforms",
          "Platforms such as Fiverr, Upwork, Facebook and Google make their own rules and decisions. We are not responsible for accounts closed or payments held on those platforms."
        ],
        [
          "Outside links",
          "This website may link to other sites. Those sites are responsible for their own content and privacy practices."
        ],
        [
          "Trademarks",
          "Names and logos of tools, software and platforms mentioned on this website belong to their owners and are used only to describe course content."
        ],
        [
          "Images and examples",
          "Some images and examples on this website are used for illustration and may not match the actual classes or campus exactly."
        ]
      ]
    }
  }
};
(function initLegalPage() {
    const doc = document.getElementById('lgDoc');
    if (!doc) return;
    const keys = Object.keys(LEGAL);
    const want = new URLSearchParams(location.search).get('p');
    const p = keys.includes(want) ? want : keys[0];
    const T = {
        bn: { updated: 'সর্বশেষ হালনাগাদ', ask: 'কোনো প্রশ্ন থাকলে যোগাযোগ করুন', site: 'প্রযুক্তির পাঠশালা ইনস্টিটিউট' },
        en: { updated: 'Last updated', ask: 'Questions? Get in touch', site: 'Projuktir Pathshala Institute' },
    };
    const render = () => {
        const t = T[currentLang], L = LEGAL[p][currentLang];
        document.title = `${L.nav} | ${t.site}`;
        document.getElementById('lgHead').innerHTML = `<h1>${L.title[0]} <span>${L.title[1]}</span></h1>`;
        document.getElementById('lgNav').innerHTML = keys.map(k => `
            <a href="legal.html?p=${k}" class="${k === p ? 'active' : ''}"${k === p ? ' aria-current="page"' : ''}><i class="fa-solid ${LEGAL[k].icon}"></i> ${LEGAL[k][currentLang].nav}</a>`).join('');
        doc.innerHTML = `
            <p class="lg-updated"><i class="fa-regular fa-calendar"></i> ${t.updated}: ${blogDate('2026-12-15')}</p>
            <p class="lg-intro">${L.intro}</p>
            ${L.sections.map(([h, body], i) => `
            <section>
                <h2><span>${digits(i + 1)}</span>${h}</h2>
                ${Array.isArray(body) ? `<ul>${body.map(x => `<li>${x}</li>`).join('')}</ul>` : `<p>${body}</p>`}
            </section>`).join('')}
            <div class="lg-contact">
                <b>${t.ask}</b>
                <a href="tel:+8801733662435"><i class="fa-solid fa-phone"></i> ${digits('01733-662435')}</a>
                <a href="mailto:enroll@projuktirpathshalabd.com"><i class="fa-regular fa-envelope"></i> enroll@projuktirpathshalabd.com</a>
            </div>`;
    };
    document.addEventListener('langchange', render);
    render();
})();
