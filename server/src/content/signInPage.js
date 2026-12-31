/* Log in / Sign up page */

export const signInPage = {
    pageTitle: {
        bn: 'লগইন / সাইন আপ | প্রযুক্তির পাঠশালা ইনস্টিটিউট',
        en: 'Log in / Sign up | Projuktir Pathshala Institute',
    },
    tabs: [
        { id: 'login', icon: 'fa-solid fa-right-to-bracket', text: { bn: 'লগইন', en: 'Log In' } },
        { id: 'signup', icon: 'fa-solid fa-user-plus', text: { bn: 'সাইন আপ', en: 'Sign Up' } },
    ],
    wrongMessage: { bn: 'লাল চিহ্নিত ঘরগুলো ঠিক করুন', en: 'Please fix the fields marked in red' },
    errors: {
        empty: { bn: 'এই ঘরটি পূরণ করুন', en: 'Please fill in this field' },
        emailOrPhone: { bn: 'সঠিক ইমেইল বা মোবাইল নম্বর লিখুন', en: 'Enter a valid email or mobile number' },
        email: { bn: 'সঠিক ইমেইল লিখুন', en: 'Enter a valid email' },
        phone: { bn: 'সঠিক মোবাইল নম্বর লিখুন (০১XXXXXXXXX)', en: 'Enter a valid mobile number (01XXXXXXXXX)' },
        shortPassword: {
            bn: 'পাসওয়ার্ড কমপক্ষে ৬ অক্ষরের হতে হবে',
            en: 'Password must be at least 6 characters',
        },
        differentPasswords: { bn: 'পাসওয়ার্ড দুটি মিলছে না', en: 'Passwords do not match' },
        terms: { bn: 'শর্তাবলি মেনে নিতে টিক দিন', en: 'Please accept the terms' },
        name: { bn: 'পূর্ণ নাম লিখুন', en: 'Enter your full name' },
        subject: { bn: 'একটি বিষয় বেছে নিন', en: 'Choose a subject' },
        experience: { bn: 'অভিজ্ঞতা বেছে নিন', en: 'Choose experience' },
    },
};

/* Blue part with the advantages */
export const welcomePanel = {
    label: { bn: '২৫,০০০+ শিক্ষার্থীর আস্থার প্রতিষ্ঠান', en: 'Trusted by 25,000+ learners' },
    title: { bn: 'দক্ষতা গড়ুন,', en: 'Build Skills,' },
    titleHighlight: { bn: 'ক্যারিয়ার গড়ুন', en: 'Build Your Career' },
    text: {
        bn: 'একটি অ্যাকাউন্টেই আপনার সব কোর্স, লাইভ ক্লাস, সার্টিফিকেট আর মেন্টর সাপোর্ট — যেকোনো ডিভাইস থেকে।',
        en: 'All your courses, live classes, certificates and mentor support in one account — on any device.',
    },
    points: [
        {
            icon: 'fa-solid fa-circle-play',
            title: { bn: 'যেকোনো সময় ক্লাস', en: 'Learn Any Time' },
            text: {
                bn: 'লাইভ ক্লাস মিস করলেও রেকর্ডিং দেখে নিন',
                en: 'Missed a live class? Watch the recording',
            },
        },
        {
            icon: 'fa-solid fa-award',
            title: { bn: 'ভেরিফাইড সার্টিফিকেট', en: 'Verified Certificate' },
            text: { bn: 'কোর্স শেষে এক ক্লিকে ডাউনলোড করুন', en: 'Download it in one click when you finish' },
        },
        {
            icon: 'fa-solid fa-headset',
            title: { bn: 'লাইফটাইম সাপোর্ট', en: 'Lifetime Support' },
            text: { bn: 'যেকোনো সমস্যায় মেন্টর পাশে আছেন', en: 'Mentors are there whenever you are stuck' },
        },
        {
            icon: 'fa-solid fa-chart-line',
            title: { bn: 'অগ্রগতি ট্র্যাকিং', en: 'Progress Tracking' },
            text: { bn: 'নিজের শেখার অগ্রগতি দেখুন প্রতিদিন', en: 'See how far you have come, every day' },
        },
    ],
    photos: [
        '/images/mentors/hasanul-islam-khan.webp',
        '/images/mentors/nipa-manda.png',
        '/images/mentors/shovon-sinha.webp',
        '/images/mentors/belal-hossain.webp',
    ],
    rating: { bn: '৪.৯', en: '4.9' },
    ratingText: {
        bn: 'অভিজ্ঞ মেন্টরদের সাথে শিখছেন হাজারো শিক্ষার্থী',
        en: 'Thousands of students learning with expert mentors',
    },
};

export const loginForm = {
    title: { bn: 'আবার স্বাগতম!', en: 'Welcome Back!' },
    text: {
        bn: 'আপনার অ্যাকাউন্টে লগইন করে শেখা চালিয়ে যান।',
        en: 'Log in to your account and keep learning.',
    },
    emailOrPhone: { bn: 'ইমেইল বা মোবাইল নম্বর', en: 'Email Or Mobile Number' },
    emailOrPhonePlaceholder: { bn: 'you@example.com / ০১XXXXXXXXX', en: 'you@example.com / 01XXXXXXXXX' },
    password: { bn: 'পাসওয়ার্ড', en: 'Password' },
    passwordPlaceholder: { bn: 'আপনার পাসওয়ার্ড', en: 'Your Password' },
    remember: { bn: 'আমাকে মনে রাখুন', en: 'Remember me' },
    forgotPassword: { bn: 'পাসওয়ার্ড ভুলে গেছেন?', en: 'Forgot Password?' },
    button: { bn: 'লগইন করুন', en: 'Log In' },
    noAccount: { bn: 'অ্যাকাউন্ট নেই?', en: 'No Account Yet?' },
    openAccount: { bn: 'ফ্রি অ্যাকাউন্ট খুলুন', en: 'Create A Free Account' },
};

export const signUpForm = {
    title: { bn: 'নতুন অ্যাকাউন্ট খুলুন', en: 'Create Your Account' },
    text: {
        bn: 'মাত্র ১ মিনিটে ফ্রি রেজিস্ট্রেশন করে আজই শেখা শুরু করুন।',
        en: 'Sign up free in one minute and start learning today.',
    },
    roleQuestion: { bn: 'আপনি কীভাবে যোগ দিতে চান?', en: 'How Do You Want To Join?' },
    roles: [
        {
            id: 'student',
            icon: 'fa-solid fa-user-graduate',
            title: { bn: 'আমি শিক্ষার্থী', en: 'Student' },
            text: { bn: 'কোর্সে ভর্তি হয়ে শিখতে চাই', en: 'I want to enroll and learn' },
        },
        {
            id: 'teacher',
            icon: 'fa-solid fa-chalkboard-user',
            title: { bn: 'আমি শিক্ষক', en: 'Teacher' },
            text: { bn: 'মেন্টর হিসেবে ক্লাস নিতে চাই', en: 'I want to teach as a mentor' },
        },
    ],
    name: { bn: 'পূর্ণ নাম', en: 'Full Name' },
    namePlaceholder: { bn: 'আপনার নাম', en: 'Your name' },
    phone: { bn: 'মোবাইল নম্বর', en: 'Mobile Number' },
    phonePlaceholder: { bn: '০১XXXXXXXXX', en: '01XXXXXXXXX' },
    email: { bn: 'ইমেইল', en: 'Email' },
    teacherNote: {
        bn: 'আমাদের টিম অনুমোদন দিলে আপনার ড্যাশবোর্ড চালু হবে।',
        en: 'Your dashboard opens after our team approves you.',
    },
    subject: { bn: 'যে বিষয়ে পড়াবেন', en: 'Subject You Will Teach' },
    chooseSubject: { bn: 'একটি বিষয় বেছে নিন', en: 'Choose a subject' },
    experience: { bn: 'শিক্ষকতার অভিজ্ঞতা', en: 'Teaching Experience' },
    chooseExperience: { bn: 'অভিজ্ঞতা বেছে নিন', en: 'Choose experience' },
    experiences: [
        { bn: '১ বছরের কম', en: 'Less than 1 year' },
        { bn: '১ – ৩ বছর', en: '1 – 3 years' },
        { bn: '৩ – ৫ বছর', en: '3 – 5 years' },
        { bn: '৫ বছরের বেশি', en: 'More than 5 years' },
    ],
    password: { bn: 'পাসওয়ার্ড', en: 'Password' },
    passwordPlaceholder: { bn: 'কমপক্ষে ৬ অক্ষর', en: 'At least 6 characters' },
    repeatPassword: { bn: 'পাসওয়ার্ড নিশ্চিত করুন', en: 'Confirm Password' },
    repeatPlaceholder: { bn: 'আবার লিখুন', en: 'Type it again' },
    passwordStrength: [
        { bn: 'দুর্বল', en: 'Weak' },
        { bn: 'মাঝারি', en: 'Fair' },
        { bn: 'ভালো', en: 'Good' },
        { bn: 'শক্তিশালী', en: 'Strong' },
    ],
    terms: {
        bn: 'আমি {terms} ও {privacy} মেনে নিচ্ছি',
        en: 'I agree to the {terms} and {privacy}',
    },
    termsLinks: {
        terms: { text: { bn: 'সকল শর্তাবলি', en: 'Terms & Conditions' }, link: '/legal/terms' },
        privacy: { text: { bn: 'প্রাইভেসি পলিসি', en: 'Privacy Policy' }, link: '/legal/privacy' },
    },
    button: { bn: 'অ্যাকাউন্ট তৈরি করুন', en: 'Create Account' },
    haveAccount: { bn: 'আগে থেকেই অ্যাকাউন্ট আছে?', en: 'Already Have An Account?' },
    logIn: { bn: 'লগইন করুন', en: 'Log In' },
};

export const forgotPasswordForm = {
    back: { bn: 'লগইনে ফিরে যান', en: 'Back to log in' },
    title: { bn: 'পাসওয়ার্ড ভুলে গেছেন?', en: 'Forgot Password?' },
    text: {
        bn: 'আপনার অ্যাকাউন্টের ইমেইল দিন, আমরা পাসওয়ার্ড রিসেট করার লিংক পাঠিয়ে দেব।',
        en: 'Enter your account email and we will send you a link to reset your password.',
    },
    email: { bn: 'ইমেইল', en: 'Email' },
    button: { bn: 'রিসেট লিংক পাঠান', en: 'Send reset link' },
    sentTitle: { bn: 'ইমেইল দেখুন', en: 'Check your email' },
    sentText: {
        bn: '{email} দিয়ে অ্যাকাউন্ট থাকলে একটি লিংক পাঠানো হয়েছে। লিংকটি ১ ঘণ্টা কাজ করবে। না পেলে স্প্যাম ফোল্ডার দেখুন।',
        en: 'If there is an account with {email}, we have sent a link to it. It works for 1 hour. Not there? Look in the spam folder.',
    },
    sendAgain: { bn: 'আবার পাঠান', en: 'Send again' },
    needHelp: { bn: 'সাহায্য দরকার?', en: 'Need help?' },
    contact: { bn: 'আমাদের সাথে যোগাযোগ করুন', en: 'Contact us' },
};

/* The page of the link in the email */
export const resetPasswordForm = {
    title: { bn: 'নতুন পাসওয়ার্ড দিন', en: 'Choose A New Password' },
    text: {
        bn: 'এরপর থেকে এই পাসওয়ার্ড দিয়ে লগইন করবেন।',
        en: 'You will log in with this password from now on.',
    },
    password: { bn: 'নতুন পাসওয়ার্ড', en: 'New Password' },
    button: { bn: 'পাসওয়ার্ড বদলান', en: 'Change Password' },
    newLink: { bn: 'নতুন লিংক নিন', en: 'Get a new link' },
};

/* Shown after log in or sign up */
export const signedIn = {
    welcome: { bn: 'স্বাগতম, {name}!', en: 'Welcome, {name}!' },
    loggedIn: { bn: 'আপনি সফলভাবে লগইন করেছেন', en: 'You are logged in' },
    accountCreated: { bn: 'আপনার অ্যাকাউন্ট তৈরি হয়েছে', en: 'Your account has been created' },
    teacherApplied: { bn: 'শিক্ষক হিসেবে আবেদন জমা হয়েছে', en: 'Your teacher application is in' },
    studentAccount: { bn: 'শিক্ষার্থী অ্যাকাউন্ট', en: 'Student account' },
    teacherAccount: { bn: 'শিক্ষক অ্যাকাউন্ট', en: 'Teacher account' },
    unverified: { bn: 'ইমেইল নিশ্চিত হয়নি', en: 'Email not confirmed' },
    unverifiedText: {
        bn: 'আপনার ইমেইলে পাঠানো লিংকে চাপ দিন, তারপর ড্যাশবোর্ড খুলবে।',
        en: 'Press the link in our email, then your dashboard opens.',
    },
    underReview: { bn: 'যাচাই চলছে', en: 'Under review' },
    studentText: {
        bn: 'আপনার অ্যাকাউন্ট প্রস্তুত। এখন পছন্দের কোর্সে ভর্তি হয়ে শেখা শুরু করুন।',
        en: 'Your account is ready. Enroll in a course you like and start learning.',
    },
    teacherText: {
        bn: 'আপনার আবেদন আমরা পেয়েছি। যাচাইয়ের পর ২৪ ঘণ্টার মধ্যে আমাদের টিম আপনার সাথে যোগাযোগ করবে।',
        en: 'We have your application. After a quick check our team will contact you within 24 hours.',
    },
    activeTeacherText: {
        bn: 'আপনার শিক্ষক অ্যাকাউন্ট চালু হয়েছে। আমাদের সাথে থাকার জন্য ধন্যবাদ।',
        en: 'Your teacher account is active. Thank you for being with us.',
    },
    links: [
        { icon: 'fa-solid fa-book-open', text: { bn: 'আমার কোর্স', en: 'My courses' }, link: '/orders' },
        { icon: 'fa-solid fa-tags', text: { bn: 'অফার', en: 'Offers' }, link: '/offers' },
        { icon: 'fa-solid fa-newspaper', text: { bn: 'ব্লগ', en: 'Blog' }, link: '/blog' },
        { icon: 'fa-solid fa-headset', text: { bn: 'সাপোর্ট', en: 'Support' }, link: '/contact' },
    ],
    dashboardButton: { bn: 'আমার ড্যাশবোর্ড', en: 'Go to my dashboard' },
    logOut: { bn: 'লগ আউট', en: 'Log out' },
    loggedOut: { bn: 'আপনি লগ আউট করেছেন', en: 'You have logged out' },
};
