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
    oldLink: {
        bn: 'লিংকটির মেয়াদ শেষ অথবা আগেই ব্যবহার হয়েছে। নতুন একটি লিংক নিন',
        en: 'This link is too old or already used. Please ask for a new one',
    },

    // Seminars
    seminarOver: { bn: 'এই সেমিনারের রেজিস্ট্রেশন শেষ', en: 'Registration for this seminar is closed' },

    // Cart and orders
    wrongCart: {
        bn: 'কার্টের কোর্সগুলো ঠিক নেই, কার্টটি আবার দেখে নিন',
        en: 'Something in the cart is not right, please check the cart',
    },
    wrongCoupon: { bn: 'এই কুপন কোডটি ঠিক নেই', en: 'This coupon code is not right' },
    closedCoupon: { bn: 'এই কুপন এখন চালু নেই', en: 'This coupon is not running now' },
    usedCoupon: { bn: 'আপনি এই কুপন আগেই ব্যবহার করেছেন', en: 'You have already used this coupon' },
    uselessCoupon: {
        bn: 'এই কুপনে কার্টের কোর্সের দাম আর কমবে না',
        en: 'This coupon does not lower the price of these courses',
    },
    paymentUsed: {
        bn: 'এই TrxID দিয়ে আগে একটি অর্ডার হয়েছে',
        en: 'There is already an order with this TrxID',
    },
    cashOff: {
        bn: 'ক্যাশ পেমেন্ট এখন বন্ধ আছে। অন্য একটি পেমেন্ট বেছে নিন',
        en: 'Cash payment is off now. Please choose another way to pay',
    },
    onlineOff: {
        bn: 'অনলাইন পেমেন্ট এখনো চালু হয়নি। আপাতত ক্যাশ পেমেন্ট বেছে নিন',
        en: 'Online payment is not ready yet. Please choose cash payment for now',
    },
    bkashFailed: {
        bn: 'বিকাশের সাথে সংযোগ করা যাচ্ছে না। কিছুক্ষণ পর আবার চেষ্টা করুন, অথবা অন্যভাবে পেমেন্ট করুন',
        en: 'We can not reach bKash. Please try again later, or pay another way',
    },
    epsFailed: {
        bn: 'EPS এর সাথে সংযোগ করা যাচ্ছে না। কিছুক্ষণ পর আবার চেষ্টা করুন, অথবা ক্যাশ পেমেন্ট বেছে নিন',
        en: 'We can not reach EPS. Please try again later, or choose cash payment',
    },
    priceChanged: {
        bn: 'দাম বদলে গেছে। পেজটি রিফ্রেশ করে নতুন দাম দেখে নিন',
        en: 'The price has changed. Please reload the page to see the new one',
    },
    batchClosed: {
        bn: '{title}: এই ব্যাচে ভর্তি বন্ধ হয়ে গেছে। পেজটি রিফ্রেশ করে অন্য ব্যাচ দেখুন',
        en: '{title}: the admission of this batch is closed. Please reload the page to see the other batches',
    },
    alreadyBought: {
        bn: 'আপনি আগেই অর্ডার করেছেন: {titles}। কার্ট থেকে এটি সরিয়ে দিন, আর "আমার কোর্স" পেজে দেখুন',
        en: 'You have already ordered: {titles}. Remove it from the cart, and see "My courses"',
    },

    // Dashboard
    notSignedIn: { bn: 'আগে সাইন ইন করুন', en: 'Please sign in first' },
    onlyAdmin: { bn: 'শুধু অ্যাডমিন এটি করতে পারেন', en: 'Only an admin can do this' },
    wrongKind: { bn: 'এই ঘরের তথ্যের ধরন ঠিক নেই', en: 'This field has a wrong kind of value' },
    wrongValue: { bn: 'এই ঘরের তথ্য ঠিক নেই', en: 'This value is not right' },
    unknownField: { bn: 'এই নামে কোনো ঘর নেই', en: 'There is no field with this name' },
    emptyList: { bn: 'তালিকায় অন্তত একটি থাকতে হবে', en: 'The list needs at least one item' },
    fixedLength: {
        bn: 'ডিজাইন অনুযায়ী এই তালিকার সংখ্যা বদলানো যাবে না',
        en: 'The design has a fixed number of items here',
    },
    fixedIds: {
        bn: 'এই তালিকার id বদলানো, বাড়ানো বা কমানো যাবে না',
        en: 'The ids of this list can not be changed, added or removed',
    },
    wrongIds: {
        bn: 'আলাদা একটি id দিন: ছোট হাতের ইংরেজি অক্ষর, সংখ্যা ও হাইফেন',
        en: 'Use a different id: small English letters, digits and hyphens',
    },
    wrongColor: { bn: 'এই রং এখানে ব্যবহার করা যাবে না', en: 'This colour can not be used here' },
    wrongIcon: {
        bn: 'আইকন এভাবে লিখুন: fa-solid fa-phone',
        en: 'Write the icon like this: fa-solid fa-phone',
    },
    wrongLink: {
        bn: 'লিংক শুরু হবে /, #, https://, tel: বা mailto: দিয়ে',
        en: 'A link starts with /, #, https://, tel: or mailto:',
    },
    wrongFile: {
        bn: 'ছবি বা ভিডিওর ঠিকানা শুরু হবে / বা https:// দিয়ে',
        en: 'The address of a picture or a video starts with / or https://',
    },
    wrongDate: { bn: 'সঠিক তারিখ দিন', en: 'Enter a valid date' },
    idUsed: { bn: 'এই id আগে থেকেই আছে', en: 'This id is already used' },
    inUse: {
        bn: 'এটি অন্য জায়গায় ব্যবহার হচ্ছে, তাই মোছা যাবে না',
        en: 'This is used somewhere else, so it can not be deleted',
    },
    lastOne: { bn: 'শেষটি মোছা যাবে না', en: 'The last one can not be deleted' },
    unknownChoice: { bn: 'এটি খুঁজে পাওয়া যায়নি, আগে এটি যোগ করুন', en: 'Not found, please add it first' },
    needsDetails: {
        bn: 'আগে categoryDetails সেকশনে এই ক্যাটাগরির তথ্য দিন',
        en: 'First add this category to the categoryDetails section',
    },
    noFile: { bn: 'একটি ছবি বা ভিডিও দিন', en: 'Choose a picture or a video' },
    wrongFileType: {
        bn: 'শুধু JPG, PNG, WebP, GIF, MP4 ও WebM ফাইল দেওয়া যাবে',
        en: 'Only JPG, PNG, WebP, GIF, MP4 and WebM files are allowed',
    },
    bigFile: {
        bn: 'ফাইলটি বেশি বড়: ছবি ৫ MB, ভিডিও ১০০ MB পর্যন্ত',
        en: 'The file is too big: up to 5 MB for a picture and 100 MB for a video',
    },

    // Wishlist
    onlyStudents: { bn: 'উইশলিস্ট শুধু শিক্ষার্থী অ্যাকাউন্টের জন্য', en: 'The wishlist is only for student accounts' },
    fullWishlist: { bn: 'উইশলিস্ট ভরে গেছে, আগে কিছু কোর্স সরান', en: 'Your wishlist is full, please remove some courses first' },

    // Everything else
    notFound: { bn: 'খুঁজে পাওয়া যায়নি', en: 'Not found' },
    tooMany: {
        bn: 'অনেকবার চেষ্টা করা হয়েছে, কিছুক্ষণ পর আবার চেষ্টা করুন',
        en: 'Too many tries, please try again later',
    },
    serviceUnavailable: {
        bn: 'সেবাটি এই মুহূর্তে বন্ধ আছে, কিছুক্ষণ পর আবার চেষ্টা করুন',
        en: 'The service is not available right now, please try again in a moment',
    },
    serverError: {
        bn: 'সার্ভারে সমস্যা হয়েছে, কিছুক্ষণ পর আবার চেষ্টা করুন',
        en: 'Something went wrong on the server, please try again later',
    },
};
