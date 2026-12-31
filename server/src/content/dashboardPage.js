/* /dashboard: opens the dashboard of a student or a teacher. A teacher who is not approved yet waits here */

export const dashboardPage = {
    pageTitle: { bn: 'ড্যাশবোর্ড | প্রযুক্তির পাঠশালা ইনস্টিটিউট', en: 'Dashboard | Projuktir Pathshala Institute' },
    opening: { bn: 'আপনার ড্যাশবোর্ড খোলা হচ্ছে…', en: 'Opening your dashboard…' },
    problem: { bn: 'ড্যাশবোর্ডটি এখন খোলা যাচ্ছে না', en: 'The dashboard can not be opened right now' },
    tryAgain: { bn: 'আবার চেষ্টা করুন', en: 'Try again' },
    myCourses: { bn: 'আমার কোর্স ও অর্ডার', en: 'My courses and orders' },
    // A new teacher first opens the link in our email
    verify: {
        title: { bn: 'আপনার ইমেইল নিশ্চিত করুন', en: 'Confirm Your Email' },
        text: {
            bn: '{email} ঠিকানায় একটি লিংক পাঠিয়েছি। লিংকে চাপ দিলে আপনার ইনস্ট্রাক্টর ড্যাশবোর্ড খুলবে।',
            en: 'We have sent a link to {email}. Press it to open your instructor dashboard.',
        },
        hint: {
            bn: 'লিংকটি ২৪ ঘণ্টা কাজ করবে। না পেলে স্প্যাম ফোল্ডার দেখুন।',
            en: 'The link works for 24 hours. Not there? Look in the spam folder.',
        },
        sendAgain: { bn: 'আবার পাঠান', en: 'Send Again' },
        sent: { bn: 'নতুন লিংক পাঠানো হয়েছে', en: 'We have sent a new link' },
        wrongEmail: { bn: 'ইমেইল ভুল হয়েছে?', en: 'Wrong email address?' },
        email: { bn: 'সঠিক ইমেইল', en: 'The Right Email' },
        change: { bn: 'এই ঠিকানায় পাঠান', en: 'Send It Here' },
        checking: { bn: 'আপনার ইমেইল নিশ্চিত করা হচ্ছে…', en: 'Confirming your email…' },
        oldLink: { bn: 'লিংকটি আর কাজ করছে না', en: 'This link does not work any more' },
        oldLinkText: {
            bn: 'লগইন করলে নতুন লিংক নেওয়ার বাটন পাবেন।',
            en: 'Log in, and there is a button for a new link.',
        },
        logIn: { bn: 'লগইন করুন', en: 'Log In' },
    },
    waiting: {
        title: { bn: 'আপনার আবেদন যাচাই হচ্ছে', en: 'We are reviewing your application' },
        text: {
            bn: 'অনুমোদন হলে এই পেজ থেকেই আপনার ড্যাশবোর্ড খুলে যাবে।',
            en: 'Your dashboard opens from this page once you are approved.',
        },
        steps: [
            { bn: 'আবেদন জমা হয়েছে', en: 'Application received' },
            { bn: 'আমাদের টিম যাচাই করছে', en: 'Our team is reviewing it' },
            { bn: 'ড্যাশবোর্ড চালু', en: 'Dashboard opens' },
        ],
    },
    rejected: {
        title: { bn: 'আবেদনটি অনুমোদিত হয়নি', en: 'Your application was not approved' },
        text: { bn: 'প্রশ্ন থাকলে আমাদের সাথে কথা বলুন।', en: 'Talk to us if you have a question.' },
        button: { bn: 'যোগাযোগ করুন', en: 'Contact us' },
    },
};
