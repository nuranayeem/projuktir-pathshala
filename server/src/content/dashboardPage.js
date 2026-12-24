/* /dashboard: opens the dashboard of a student or a teacher. A teacher who is not approved yet waits here */

export const dashboardPage = {
    pageTitle: { bn: 'ড্যাশবোর্ড | প্রযুক্তির পাঠশালা ইনস্টিটিউট', en: 'Dashboard | Projuktir Pathshala Institute' },
    opening: { bn: 'আপনার ড্যাশবোর্ড খোলা হচ্ছে…', en: 'Opening your dashboard…' },
    problem: { bn: 'ড্যাশবোর্ডটি এখন খোলা যাচ্ছে না', en: 'The dashboard can not be opened right now' },
    tryAgain: { bn: 'আবার চেষ্টা করুন', en: 'Try again' },
    myCourses: { bn: 'আমার কোর্স ও অর্ডার', en: 'My courses and orders' },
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
