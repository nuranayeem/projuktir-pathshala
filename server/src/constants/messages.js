/* Messages the visitor sees when something is wrong */
export const messages = {
    // Forms
    wrongFields: { bn: 'লাল চিহ্নিত ঘরগুলো ঠিক করুন', en: 'Please fix the fields marked in red' },
    empty: { bn: 'এই ঘরটি পূরণ করুন', en: 'Please fill in this field' },
    tooLong: { bn: 'লেখাটি বেশি বড় হয়ে গেছে', en: 'This text is too long' },
    email: { bn: 'সঠিক ইমেইল লিখুন', en: 'Enter a valid email' },
    phone: { bn: 'সঠিক মোবাইল নম্বর লিখুন', en: 'Enter a valid mobile number' },
    choose: { bn: 'তালিকা থেকে একটি বেছে নিন', en: 'Choose one from the list' },
    shortPassword: { bn: 'পাসওয়ার্ড কমপক্ষে ৬ অক্ষরের হতে হবে', en: 'Password must be at least 6 characters' },

    // Accounts
    emailUsed: { bn: 'এই ইমেইলে আগে থেকেই অ্যাকাউন্ট আছে', en: 'There is already an account with this email' },
    phoneUsed: {
        bn: 'এই মোবাইল নম্বরে আগে থেকেই অ্যাকাউন্ট আছে',
        en: 'There is already an account with this mobile number',
    },
    wrongLogin: {
        bn: 'ইমেইল/মোবাইল নম্বর অথবা পাসওয়ার্ড ঠিক নেই',
        en: 'The email/mobile number or the password is not correct',
    },

    // Seminars
    seminarOver: { bn: 'এই সেমিনারের রেজিস্ট্রেশন শেষ', en: 'Registration for this seminar is closed' },

    // Everything else
    notFound: { bn: 'খুঁজে পাওয়া যায়নি', en: 'Not found' },
    tooMany: {
        bn: 'অনেকবার চেষ্টা করা হয়েছে, কিছুক্ষণ পর আবার চেষ্টা করুন',
        en: 'Too many tries, please try again later',
    },
    serverError: {
        bn: 'সার্ভারে সমস্যা হয়েছে, কিছুক্ষণ পর আবার চেষ্টা করুন',
        en: 'Something went wrong on the server, please try again later',
    },
};
