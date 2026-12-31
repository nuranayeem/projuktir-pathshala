/* The editor of the website: one form for every section and list.
   It builds the fields from the content itself, so a new section needs no new form.

   samples  what the first content has at the same place. They tell the kind of a field, which
            fields are optional and which colours the design knows (like checkContent.js in our API) */
(function () {
    'use strict';

    /* The language of the admin area (app/Site/AdminLanguage.php) */
    const LANGUAGE = document.querySelector('[data-site-language]').dataset.siteLanguage;
    const pick = (bangla, english) => (LANGUAGE === 'bn' ? bangla : english);

    /* The Bangla names of the fields. In English the name in the content is shown: titleHighlight
       is "Title highlight" */
    const LABELS = {
        en: 'English', bn: 'বাংলা',
        title: 'শিরোনাম', titleHighlight: 'শিরোনামের রঙিন অংশ', text: 'লেখা', moreText: 'আরও লেখা',
        subtitle: 'ছোট শিরোনাম', name: 'নাম', label: 'উপরের ছোট লেখা', lead: 'শুরুর লেখা', intro: 'ভূমিকা',
        pageTitle: 'ব্রাউজারের ট্যাবে পেজের নাম', googleText: 'Google-এ দেখানো লেখা', pageName: 'পেজের নাম',
        icon: 'আইকন', image: 'ছবি', photo: 'ছবি', photos: 'ছবি', logos: 'লোগো', logo: 'লোগো', flag: 'পতাকা',
        imageText: 'ছবির বর্ণনা', video: 'ভিডিও', sampleVideo: 'নমুনা ভিডিও', videoTag: 'ভিডিওর ছোট লেখা',
        videoText: 'ভিডিওর লেখা', videoLength: 'ভিডিওর সময়', length: 'সময়', width: 'প্রস্থ', height: 'উচ্চতা',
        link: 'লিংক', links: 'লিংক', button: 'বাটন', mainButton: 'প্রথম বাটন', secondButton: 'দ্বিতীয় বাটন',
        courseButton: 'কোর্সের বাটন', phoneButton: 'ফোনের বাটন', coursesButton: 'কোর্সের বাটন', allButton: 'সবগুলোর বাটন',
        liveButton: 'লাইভ ক্লাসের বাটন', homeButton: 'হোমের বাটন', allCoursesButton: 'সব কোর্সের বাটন',
        color: 'রং', tagColor: 'ট্যাগের রং', colors: 'রং', tag: 'ট্যাগ', tags: 'ট্যাগ', badge: 'ব্যাজ', badges: 'ব্যাজ',
        cards: 'কার্ড', card: 'কার্ড', items: 'তালিকা', list: 'তালিকা', points: 'পয়েন্ট', steps: 'ধাপ', features: 'সুবিধা',
        reasons: 'কারণ', benefits: 'সুবিধা', people: 'যারা শিখতে পারবেন', requirements: 'যা যা লাগবে', chips: 'ছোট লেখা',
        requirementsTitle: 'যা যা লাগবে: শিরোনাম', number: 'সংখ্যা / নম্বর', numbers: 'সংখ্যা', suffix: 'সংখ্যার পরের চিহ্ন',
        phone: 'ফোন', phones: 'ফোনের ছবি', morePhones: 'আরও ফোন নম্বর', email: 'ইমেইল', address: 'ঠিকানা', map: 'গুগল ম্যাপ',
        call: 'কল', callText: 'কলের লেখা', callLink: 'কলের লিংক', whatsapp: 'হোয়াটসঅ্যাপ', value: 'মান', message: 'মেসেজ',
        question: 'প্রশ্ন', answer: 'উত্তর', tabs: 'ট্যাব', category: 'ক্যাটাগরি', categories: 'ক্যাটাগরি',
        titleWord: 'কোর্সের নামে যে শব্দ থাকবে', coursesInFirstTab: 'প্রথম ট্যাবে কয়টি কোর্স', courseCount: 'কোর্সের সংখ্যা',
        search: 'সার্চ', placeholder: 'ঘরের ভেতরের হালকা লেখা', searchPlaceholder: 'সার্চ ঘরের হালকা লেখা',
        namePlaceholder: 'নামের ঘরের হালকা লেখা', phonePlaceholder: 'ফোনের ঘরের হালকা লেখা',
        messagePlaceholder: 'মেসেজের ঘরের হালকা লেখা', passwordPlaceholder: 'পাসওয়ার্ড ঘরের হালকা লেখা',
        popularLabel: 'জনপ্রিয় লিংকের আগে লেখা', popularLinks: 'জনপ্রিয় লিংক', typingLabel: 'টাইপিং লেখার আগে',
        typingWords: 'টাইপ হয়ে আসা শব্দ', submenu: 'সাব মেনু', linkText: 'লিংকের লেখা', smallText: 'ছোট লেখা',
        linkColumns: 'লিংকের কলাম', contactTitle: 'যোগাযোগের শিরোনাম', contactItems: 'যোগাযোগের তথ্য',
        policyLinks: 'পলিসির লিংক', copyright: 'কপিরাইট', madeBy: 'যারা বানিয়েছে', stores: 'অ্যাপ স্টোর',
        previousText: 'আগের বাটনের লেখা', nextText: 'পরের বাটনের লেখা', posts: 'পোস্ট', date: 'তারিখ ও সময়', removeAfter: 'অটো-রিমুভ তারিখ (ঐচ্ছিক)', time: 'সময়',
        startDate: 'শুরুর তারিখ', start: 'শুরু', end: 'শেষ', offerEnd: 'অফার শেষ হবে', updatedDate: 'সর্বশেষ আপডেটের তারিখ',
        couponText: 'কুপনের লেখা', couponCode: 'কুপন কোড', coupon: 'কুপন কোড', copiedMessage: 'কপি হওয়ার পরের বার্তা',
        discount: 'ছাড় (%)', price: 'দাম', extraPrice: 'বাড়তি দাম (৳)', seats: 'মোট আসন', seatsLeft: 'বাকি আসন',
        bold: 'মোটা লেখা', days: 'দিন', hours: 'ঘণ্টা', minutes: 'মিনিট', seconds: 'সেকেন্ড', rows: 'সময়সূচি',
        openHour: 'খোলে (০ থেকে ২৩)', closeHour: 'বন্ধ হয় (০ থেকে ২৩)', closedDay: 'সাপ্তাহিক বন্ধ', isClosed: 'বন্ধ থাকে',
        open: 'খোলা থাকলে লেখা', closed: 'বন্ধ থাকলে লেখা', courseId: 'কোর্স', topic: 'বিষয়', venue: 'কোথায়', about: 'বিস্তারিত',
        result: 'ফলাফল', everyYear: 'প্রতি বছর যে সময়ে চলে', dates: 'নির্দিষ্ট তারিখ', photoPosition: 'ছবির যে অংশ দেখাবে',
        isUpTo: '“পর্যন্ত ছাড়” লেখা দেখাবে', modeDiscounts: 'শেখার ধরন অনুযায়ী ছাড় (%)', online: 'অনলাইন', offline: 'অফলাইন',
        recorded: 'রেকর্ডেড', bn: 'বাংলা', en: 'English', empty: 'খালি থাকলে লেখা', errors: 'ভুলের বার্তা', note: 'নোট',
        paymentMethods: 'পেমেন্ট মাধ্যম', parts: 'অংশ', description: 'বিবরণ', learn: 'যা শিখবে', tools: 'টুল', jobs: 'চাকরি',
        modules: 'মডিউল', lessons: 'লেসন', paths: 'পাথ', freeLabel: 'ফ্রি লেবেল', freeLinkText: 'ফ্রি লিংকের লেখা',
        freeCourses: 'ফ্রি কোর্স', tableHeadings: 'টেবিলের শিরোনাম', venueNames: 'স্থানের নাম', registerText: 'রেজিস্ট্রেশনের লেখা',
        detailsText: 'বিস্তারিত লেখা', showOnHome: 'হোম পেজে দেখান', signIn: 'সাইন ইন', signInLink: 'সাইন ইনের লিংক',
        cart: 'কার্ট', account: 'অ্যাকাউন্ট', menu: 'মেনু', linksTitle: 'লিংকের শিরোনাম', socialLinks: 'সোশ্যাল লিংক',
        rating: 'রেটিং', ratingText: 'রেটিংয়ের লেখা', line1: 'প্রথম লাইন', line2: 'দ্বিতীয় লাইন', line3: 'তৃতীয় লাইন',
        id: 'আইডি', code: 'কোড', type: 'ধরন',
        // The texts of buttons and messages
        startText: 'শুরুর লেখা', batches: 'ব্যাচ', seatsLeftText: '“আসন বাকি” লেখা',
        seatsTotalText: 'মোট আসনের লেখা', bookText: 'আসন নেওয়ার বাটন', selfPaced: 'নিজের সময়ে শেখার কোর্স',
        access: 'কত দিন দেখা যাবে', allPosts: '“সব লেখা” বাটন', readMore: '“পুরোটা পড়ুন” লেখা',
        featured: '“ফিচারড” লেখা', found: '“পাওয়া গেছে” লেখা', showAllPosts: '“সব লেখা দেখুন” বাটন',
        popularPosts: 'জনপ্রিয় লেখা', popularCourses: 'জনপ্রিয় কোর্স', allCourses: '“সব কোর্স” লেখা',
        students: '“শিক্ষার্থী” লেখা', certificateLabel: 'সার্টিফিকেটের উপরের লেখা',
        certificateTitle: 'সার্টিফিকেটের শিরোনাম', certificateText: 'সার্টিফিকেটের লেখা',
        emptyText: 'খালি থাকলে নিচের লেখা', remove: 'বাদ দেওয়ার লেখা', free: '“ফ্রি” লেখা',
        summaryTitle: 'হিসাবের শিরোনাম', regularPrice: '“রেগুলার ফি” লেখা', saving: '“ছাড়” লেখা',
        total: '“মোট” লেখা', checkoutButton: 'চেকআউটের বাটন', moreCourses: '“আরও কোর্স” লেখা',
        studentTitle: 'শিক্ষার্থীর তথ্যের শিরোনাম', paymentTitle: 'পেমেন্টের শিরোনাম',
        chooseMethod: 'মাধ্যম বাছাইয়ের লেখা', copy: 'কপি বাটন', copied: 'কপি হওয়ার পরের বার্তা',
        sender: 'যে নম্বর থেকে পাঠিয়েছেন', transactionId: 'লেনদেন নম্বর (TrxID)',
        couponPlaceholder: 'কুপন ঘরের হালকা লেখা', couponButton: 'কুপনের বাটন',
        couponRemove: 'কুপন বাদ দেওয়ার লেখা', orderButton: 'অর্ডারের বাটন', terms: 'শর্তের লেখা',
        termsLinks: 'শর্তের লিংক', formTitle: 'ফর্মের শিরোনাম', reply: '“উত্তর দিন” লেখা',
        like: '“ভালো লেগেছে” লেখা', author: '“লেখক” লেখা', you: '“আপনি” লেখা', justNow: '“এইমাত্র” লেখা',
        minutesAgo: '“মিনিট আগে” লেখা', hoursAgo: '“ঘণ্টা আগে” লেখা', count: 'সংখ্যার পরের লেখা',
        posted: 'প্রকাশ হওয়ার পরের বার্তা', removed: 'মুছে ফেলার পরের বার্তা', subject: 'বিষয়',
        chooseSubject: 'বিষয় বাছাইয়ের লেখা', subjects: 'বিষয়ের তালিকা', sentMessage: 'পাঠানোর পরের বার্তা',
        wrongMessage: 'ভুল থাকলে বার্তা', best: '“বেস্টসেলার” লেখা', new: '“নতুন” লেখা',
        classes: '“ক্লাস” লেখা', months: '“মাস” লেখা', reviews: '“রিভিউ” লেখা', details: '“বিস্তারিত” লেখা',
        taught: '“শিখিয়েছেন” লেখা', experience: 'অভিজ্ঞতা', basedOn: '“রিভিউয়ের ভিত্তিতে” লেখা',
        hero: 'পেজের উপরের অংশ', searchButton: 'খোঁজার বাটন', filters: 'ফিল্টার', reset: '“রিসেট” লেখা',
        close: 'বন্ধ করার লেখা', prices: 'দামের ফিল্টার', ratings: 'রেটিংয়ের ফিল্টার',
        lowest: 'সর্বনিম্ন রেটিং', help: 'সাহায্যের অংশ', active: 'চালু ফিল্টারের লেখা', paid: '“পেইড” লেখা',
        clearAll: '“সব মুছুন” লেখা', sortOptions: 'সাজানোর উপায়', gridView: '“গ্রিড ভিউ” লেখা',
        listView: '“লিস্ট ভিউ” লেখা', nothingFound: 'কিছু না পেলে', showMore: '“আরও দেখুন” বাটন',
        addedToWishlist: 'উইশলিস্টে যোগ হওয়ার বার্তা', removedFromWishlist: 'উইশলিস্ট থেকে সরানোর বার্তা',
        freeLessons: 'কয়টি ফ্রি লেসন', freeVideos: 'ফ্রি ভিডিওর লেখা', openAll: '“সব খুলুন” লেখা',
        closeAll: '“সব বন্ধ করুন” লেখা', videoClass: '“ভিডিও ক্লাস” লেখা', freePreview: '“ফ্রি প্রিভিউ” লেখা',
        locked: '“লক করা” লেখা', lockedTitle: 'লক করা ক্লাসের শিরোনাম', lockedText: 'লক করা ক্লাসের লেখা',
        save: '“সাশ্রয়” লেখা', offerEndsText: 'অফার শেষ হওয়ার লেখা', timeNames: 'সময়ের নাম',
        chooseMode: 'শেখার ধরন বাছাইয়ের লেখা', wishlist: '“উইশলিস্ট” লেখা', share: '“শেয়ার” লেখা',
        includesTitle: 'যা পাচ্ছেন: শিরোনাম', includedClasses: 'লাইভ ক্লাসের লেখা',
        includedMonths: 'কত মাসের কোর্স: লেখা', includes: 'যা যা পাচ্ছেন', back: 'ফিরে যাওয়ার লেখা',
        soon: '“শীঘ্রই চালু হবে” লেখা', needHelp: '“সাহায্য দরকার?” লেখা', contact: 'যোগাযোগের লেখা',
        showPassword: '“পাসওয়ার্ড দেখুন” লেখা', hidePassword: '“পাসওয়ার্ড লুকান” লেখা',
        siteName: 'সাইটের নাম', updated: '“সর্বশেষ হালনাগাদ” লেখা', emailOrPhone: 'ইমেইল বা মোবাইল',
        emailOrPhonePlaceholder: 'ইমেইল বা মোবাইল ঘরের হালকা লেখা', password: 'পাসওয়ার্ড',
        remember: '“মনে রাখুন” লেখা', forgotPassword: '“পাসওয়ার্ড ভুলে গেছেন?” লেখা',
        noAccount: '“অ্যাকাউন্ট নেই?” লেখা', openAccount: 'অ্যাকাউন্ট খোলার লেখা', topics: 'যা শেখান',
        skills: 'দক্ষতা ও টুল', counselling: 'কাউন্সেলিং', viewProfile: 'প্রোফাইল দেখার লেখা',
        subscribed: 'সাবস্ক্রাইবের পরের বার্তা', wrongEmail: 'ভুল ইমেইলের বার্তা', listTitle: 'তালিকার শিরোনাম',
        listText: 'তালিকার লেখা', statuses: 'অবস্থার নাম', live: '“এখন চলছে” লেখা', ended: '“শেষ হয়েছে” লেখা',
        nextOffer: '“পরবর্তী অফার” লেখা', discountUpTo: '“পর্যন্ত ছাড়” লেখা',
        endsIn: 'অফার শেষ হতে বাকি: লেখা', startsIn: 'অফার শুরু হতে বাকি: লেখা', enroll: 'ভর্তির বাটন',
        couponSoon: 'কুপন এখনো না খুললে লেখা', couponExpired: 'কুপনের মেয়াদ শেষের লেখা',
        comesAgain: '“আবার আসবে” লেখা', remind: 'রিমাইন্ডারের বাটন', reminded: 'রিমাইন্ডার সেট হলে লেখা',
        reminderOn: 'রিমাইন্ডার চালুর বার্তা', reminderOff: 'রিমাইন্ডার বন্ধের বার্তা',
        coursesTitle: 'কোর্স অংশের শিরোনাম', coursesText: 'কোর্স অংশের লেখা', opensAt: 'কখন খুলবে: লেখা',
        thanks: 'ধন্যবাদের লেখা', thanksPending: 'পেমেন্ট যাচাইয়ের সময়ের লেখা',
        thanksConfirmed: 'ভর্তি নিশ্চিত হওয়ার লেখা', order: '“অর্ডার” লেখা', pending: '“যাচাই চলছে” লেখা',
        confirmed: '“ভর্তি নিশ্চিত” লেখা', cancelled: '“বাতিল” লেখা', cancelledText: 'বাতিল হলে বিস্তারিত লেখা',
        learnTitle: 'যা শিখবেন: শিরোনাম', toolsTitle: 'টুলসের শিরোনাম', home: '“হোম” লেখা', language: 'ভাষা',
        mentor: '“মেন্টর” লেখা', enrollFree: 'ফ্রি ভর্তির বাটন', wishlistAdded: 'উইশলিস্টে যোগ হওয়ার বার্তা',
        wishlistRemoved: 'উইশলিস্ট থেকে সরানোর বার্তা', linkCopied: 'লিংক কপির বার্তা',
        relatedTitle: 'আরও কোর্সের শিরোনাম', notFound: 'না পাওয়া গেলে লেখা',
        backToCourses: 'কোর্সে ফেরার বাটন', contents: 'সূচিপত্রের শিরোনাম', keyPoints: 'মূল কথার শিরোনাম',
        copyLink: '“লিংক কপি করুন” লেখা', writtenBy: '“লেখক” লেখা', previousPost: '“আগের লেখা” লেখা',
        nextPost: '“পরের লেখা” লেখা', relatedPosts: '“আরও পড়ুন” শিরোনাম',
        courseOnTopic: 'একই বিষয়ের কোর্সের শিরোনাম', backToBlog: 'ব্লগে ফেরার লেখা', isLong: 'লম্বা লেখা',
        popular: '“জনপ্রিয় কোর্স” লেখা', similar: 'কাছাকাছি ফলের লেখা', nothing: 'কিছু না পেলে লেখা',
        allResults: '“সব ফলাফল” লেখা', keyboardHint: 'কিবোর্ডের পরামর্শ', done: 'রেজিস্ট্রেশনের পর',
        over: 'সেমিনার শেষ হলে', allSeminars: 'সব সেমিনার', venues: 'স্থান', pointsTitle: 'যা জানবেন: শিরোনাম',
        courseLink: 'কোর্সের লিংকের লেখা', seatsTotal: 'মোট আসনের লেখা', register: 'রেজিস্ট্রেশনের বাটন',
        started: 'শুরু হয়ে গেলে লেখা', or: '“অথবা” লেখা', socialSoon: 'সোশ্যাল লগইনের বার্তা',
        shortPassword: 'ছোট পাসওয়ার্ডের বার্তা', differentPasswords: 'পাসওয়ার্ড না মিললে বার্তা',
        roleQuestion: 'কে যোগ দিচ্ছেন: প্রশ্ন', roles: 'ভূমিকা', teacherNote: 'শিক্ষকের জন্য নোট',
        chooseExperience: 'অভিজ্ঞতা বাছাইয়ের লেখা', experiences: 'অভিজ্ঞতার তালিকা',
        repeatPassword: 'পাসওয়ার্ড নিশ্চিত করার লেখা', repeatPlaceholder: 'পাসওয়ার্ড নিশ্চিত করার হালকা লেখা',
        passwordStrength: 'পাসওয়ার্ড কতটা শক্ত', haveAccount: '“আগে থেকেই অ্যাকাউন্ট আছে?” লেখা',
        logIn: 'লগইনের লেখা', welcome: 'স্বাগতম লেখা', loggedIn: 'লগইনের পরের বার্তা',
        accountCreated: 'অ্যাকাউন্ট খোলার পরের বার্তা', teacherApplied: 'শিক্ষকের আবেদনের পরের বার্তা',
        studentAccount: '“শিক্ষার্থী অ্যাকাউন্ট” লেখা', teacherAccount: '“শিক্ষক অ্যাকাউন্ট” লেখা',
        underReview: '“যাচাই চলছে” লেখা', studentText: 'শিক্ষার্থীর জন্য লেখা',
        teacherText: 'শিক্ষকের জন্য লেখা', activeTeacherText: 'চালু শিক্ষকের জন্য লেখা',
        logOut: 'লগ আউটের লেখা', loggedOut: 'লগ আউটের পরের বার্তা', viewCourse: 'কোর্স দেখার লেখা',
    };

    const COLORS = {
        red: 'লাল', blue: 'নীল', green: 'সবুজ', dark: 'গাঢ়', yellow: 'হলুদ', orange: 'কমলা', purple: 'বেগুনি',
        pink: 'গোলাপি', teal: 'টিল', white: 'সাদা', black: 'কালো', 'dark-red': 'গাঢ় লাল', 'dark-blue': 'গাঢ় নীল',
    };

    const WEEK = pick(
        ['রবিবার', 'সোমবার', 'মঙ্গলবার', 'বুধবার', 'বৃহস্পতিবার', 'শুক্রবার', 'শনিবার'],
        ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday']
    );

    const PAGES = [
        '/', '/courses', '/offers', '/blog', '/about', '/contact', '/mentors', '/reviews', '/success-stories',
        '/sign-in', '/cart', '/orders', '/#seminar', '/legal/terms', '/legal/privacy', '/legal/refund', '#',
    ];

    const ICONS = (
        'user-graduate star microchip laptop-house bullhorn pen-nib code graduation-cap house-laptop building rocket ' +
        'language file-signature terminal film database shield-halved comments mobile-screen compass-drafting ' +
        'industry robot diagram-project circle-play user-tie certificate briefcase tower-broadcast school gift ' +
        'headset wallet phone globe location-dot envelope book display rotate-left book-open-reader laptop-code ' +
        'trophy chart-line file-lines file-contract user-shield circle-exclamation calendar-day layer-group ' +
        'bullseye eye heart desktop users chalkboard-user award fire hourglass-half clock-rotate-left ' +
        'square-phone envelope-open-text map-location-dot laptop right-to-bracket user-plus book-open tags ' +
        'newspaper magnifying-glass id-badge store video rotate house clock check circle-check bolt lightbulb ' +
        'palette camera music cart-shopping money-bill percent handshake medal crown thumbs-up lock key gear ' +
        'wifi cloud download upload image pen-ruler paintbrush brain network-wired server mobile'
    )
        .split(' ')
        .map((name) => `fa-solid fa-${name}`)
        .concat(
            'facebook-f facebook-messenger youtube linkedin-in whatsapp square-whatsapp instagram tiktok telegram x-twitter google google-drive wordpress behance github figma python js react android apple'
                .split(' ')
                .map((name) => `fa-brands fa-${name}`)
        );

    const ICON = /^fa-(solid|regular|brands) fa-[a-z0-9-]+$/;
    const HEX = /^#[0-9a-f]{6}$/i;
    const DAY = /^\d{4}-\d{2}-\d{2}/;
    const LINK = /^(\/(?!\/)|#|https?:\/\/|tel:|mailto:)/;
    const VIDEO = /\.(mp4|webm)$/i;
    const FILE = /^(\/|https?:).*\.(png|jpe?g|webp|gif|svg|mp4|webm)$/i;

    /* The fields of the lists. "optional" can be left out, "start" is a new item */
    const text = () => ({ bn: '', en: '' });
    const LISTS = {
        reviews: {
            optional: ['image'],
            sample: { courseId: 1, name: text(), image: '/a.png', result: text(), text: text() },
            start: { courseId: null, name: text(), result: text(), text: text() },
        },
        stories: {
            optional: ['courseId'],
            sample: { category: 'web', title: text(), video: '/a.mp4', image: '/a.png', showOnHome: true, courseId: 1 },
            start: { category: '', title: text(), video: '', image: '', showOnHome: false }, // an older item gets what it has not
            hints: {
                video: pick(
                    'সবচেয়ে সহজ: ভিডিওটি ইউটিউবে দিয়ে লিংকটি এখানে পেস্ট করুন (Shorts-ও চলবে)। খালি রাখলে নমুনা ভিডিও দেখাবে।',
                    'The easiest way: put the video on YouTube and paste the link here, Shorts work too. Without it the sample video is shown.'
                ),
                image: pick('ইউটিউব লিংক দিলে ছবি না দিলেও চলবে, ইউটিউবের ছবিটাই দেখাবে।', 'With a YouTube link you can leave it empty: the picture of YouTube is shown.'),
                courseId: pick('ভিডিওর নিচে এই কোর্সের বাটন থাকবে।', 'The button under the video opens this course.'),
            },
        },
        offers: {
            needsId: true,
            fixedLists: ['colors'],
            optional: ['everyYear', 'dates', 'photoPosition', 'isUpTo', 'modeDiscounts', 'points'],
            sample: {
                name: text(), text: text(), photo: '/a.png', photoPosition: 'center', colors: ['#000000', '#ffffff'],
                discount: 1, isUpTo: true, modeDiscounts: { online: 1, offline: 1, recorded: 1 }, coupon: 'A',
                everyYear: { start: '12-01', end: '12-31' }, dates: [{ start: '2026-12-01', end: '2026-12-31' }],
                points: [text()],
            },
            start: {
                name: text(), text: text(), photo: '', colors: ['#0b3b8c', '#e11d2e'], discount: 10, coupon: '',
                dates: [{ start: '', end: '' }], points: [text()],
            },
        },
        seminars: {
            needsId: false,
            hints: true,
            optional: ['courseId', 'removeAfter', 'about', 'points'],
            sample: {
                courseId: 1, topic: text(), title: text(), date: '2026-12-21T14:30:00.000Z',
                removeAfter: '2026-12-22T14:30:00.000Z', venue: 'online',
                seats: 1, seatsLeft: 1, about: text(), points: [text()],
            },
            start: {
                courseId: null, topic: text(), title: text(), date: '', removeAfter: '',
                venue: 'online', seats: 50, seatsLeft: 50, about: text(), points: [],
            },
        },
    };

    const token = document.querySelector('meta[name="csrf-token"]').content;

    async function send(method, url, body) {
        const isFile = body instanceof FormData;
        try {
            const response = await fetch(url, {
                method,
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': token,
                    ...(!isFile && { 'Content-Type': 'application/json' }),
                },
                body: isFile ? body : body && JSON.stringify(body),
            });
            const answer = await response.json().catch(() => ({}));
            const isSignedOut = response.status === 401 || response.status === 419;
            const problem = isSignedOut
                ? pick('পেজটি রিফ্রেশ করে আবার সাইন ইন করুন', 'Refresh the page and sign in again')
                : answer.message?.[LANGUAGE];

            return { ok: response.ok, problem: problem || pick('সমস্যা হয়েছে, আবার চেষ্টা করুন', 'Something went wrong, try again'), ...answer };
        } catch {
            const problem = pick('ইন্টারনেট বা সার্ভারে সমস্যা, আবার চেষ্টা করুন', 'No connection, try again');
            return { ok: false, problem };
        }
    }

    async function ask(question, button) {
        const { isConfirmed } = await Swal.fire({
            text: question,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: button,
            cancelButtonText: pick('না', 'No'),
        });
        return isConfirmed;
    }

    /* make('p', { className: 'note' }, 'text', otherElement) */
    function make(tag, properties = {}, ...children) {
        const element = Object.assign(document.createElement(tag), properties);
        element.append(...children.filter((child) => child !== null && child !== undefined));
        return element;
    }

    const makeIcon = (name) => make('i', { className: name });

    function makeTool(icon, title, onclick) {
        const button = make('button', { type: 'button', title, onclick }, makeIcon(`fa-solid ${icon}`));
        button.setAttribute('aria-label', title);
        return button;
    }

    startIndex();
    startItems();
    startEditor();

    /* The first page: open a page, search, hide, delete and the texts for Google */
    function startIndex() {
        const layout = document.querySelector('[data-site-layout]');
        if (!layout) return;

        const OPEN = 'website-editor-open';
        const pages = [...layout.querySelectorAll('.site-page')];
        const search = document.querySelector('[data-site-search]');
        const deleted = document.querySelector('[data-site-deleted]');

        function open(page, isOpen) {
            page.classList.toggle('open', isOpen);
            page.querySelector('.site-toggle').setAttribute('aria-expanded', isOpen);
        }

        // The pages that were open stay open after going to a form and back
        const saved = JSON.parse(sessionStorage.getItem(OPEN) ?? 'null');
        if (saved) pages.forEach((page) => open(page, saved.includes(page.dataset.page)));
        const remember = () => {
            const ids = pages.filter((page) => page.classList.contains('open')).map((page) => page.dataset.page);
            sessionStorage.setItem(OPEN, JSON.stringify(ids));
        };

        search.addEventListener('input', () => {
            const word = search.value.trim().toLowerCase();
            const has = (element) => element.dataset.name.toLowerCase().includes(word);
            let isFound = false;

            for (const page of pages) {
                const isPage = has(page);
                const parts = [...page.querySelectorAll('.site-parts > li')];
                const found = parts.filter(has);
                parts.forEach((part) => (part.hidden = !isPage && !found.includes(part)));
                page.hidden = !isPage && found.length === 0;
                page.classList.toggle('found', word !== '' && found.length > 0);
                isFound ||= !page.hidden;
            }
            document.querySelector('[data-site-nothing]').hidden = isFound;
        });

        const getItem = (element) => element.closest('[data-place]');
        const getName = (item) => item.querySelector('.site-name').textContent;

        async function saveStatus(item, status) {
            const before = ['live', 'hidden', 'deleted'].find((name) => item.classList.contains(`is-${name}`));
            show(status);
            const answer = await send('PUT', `${layout.dataset.siteLayout}/${item.dataset.place}`, { status });
            if (!answer.ok) {
                show(before);
                tell(answer.problem, true);
                return;
            }
            const today = pick('আজ', 'Today');
            item.querySelector('[data-date]').textContent = today;
            const page = item.closest('.site-page');
            page.querySelector('[data-date]').textContent = today;
            tell({
                live: pick(`${getName(item)}: ওয়েবসাইটে চালু`, `${getName(item)} is live`),
                hidden: pick(`${getName(item)}: হাইড করা হয়েছে`, `${getName(item)} is hidden`),
                deleted: pick(`${getName(item)}: মুছে ফেলা হয়েছে`, `${getName(item)} is deleted`),
            }[status]);

            function show(name) {
                item.classList.remove('is-live', 'is-hidden', 'is-deleted');
                item.classList.add(`is-${name}`);
                const input = item.querySelector(`[data-status][value="${name}"]`);
                if (input) input.checked = true;
                drawDeleted();
            }
        }

        /* What was deleted can come back, so nothing is lost by mistake */
        function drawDeleted() {
            const items = [...layout.querySelectorAll('.is-deleted')];
            deleted.hidden = items.length === 0;
            deleted.querySelector('ul').replaceChildren(
                ...items.map((item) => {
                    const page = item.closest('.site-page');
                    const button = make('button', { type: 'button', className: 'site-button small' }, makeIcon('fa-solid fa-rotate-left'), pick(' ফিরিয়ে আনুন', ' Bring back'));
                    button.onclick = () => saveStatus(item, 'live');
                    const name = make('span', { className: 'site-part-name' }, make('span', { className: 'site-name' }, getName(item)));
                    if (page !== item) name.append(make('small', {}, getName(page)));
                    return make('li', { className: 'site-entry' }, name, make('span', { className: 'site-actions' }, button));
                })
            );
        }
        drawDeleted();

        layout.addEventListener('change', (event) => {
            if (event.target.matches('[data-status]')) saveStatus(getItem(event.target), event.target.value);
        });
        layout.addEventListener('click', async (event) => {
            const button = event.target.closest('button');
            if (!button) return;

            if ('togglePage' in button.dataset) {
                const page = button.closest('.site-page');
                open(page, !page.classList.contains('open'));
                remember();
            } else if ('deletePlace' in button.dataset) {
                const item = getItem(button);
                const question = pick(
                    `“${getName(item)}” ওয়েবসাইট থেকে মুছে ফেলবেন? নিচের “মুছে ফেলা” থেকে আবার ফিরিয়ে আনা যাবে।`,
                    `Delete “${getName(item)}” from the website? You can bring it back from “Recently deleted” below.`
                );
                if (await ask(question, pick('মুছুন', 'Delete'))) saveStatus(item, 'deleted');
            } else if (button.dataset.openSeo) {
                openSeo(button.dataset.openSeo, getName(getItem(button)), getItem(button));
            }
        });

        /* The title, description and picture of a page, with a preview of Google */
        const dialog = document.querySelector('[data-site-dialog]');
        const form = dialog.querySelector('form');
        const find = (name) => dialog.querySelector(`[data-${name}]`);
        const saveButton = form.querySelector('[type="submit"]');
        let seo = null;
        let seoItem = null;

        async function openSeo(page, name, item) {
            const answer = await send('GET', layout.dataset.siteSeo.replace('PAGE', page));
            if (!answer.ok) return tell(answer.problem, true);

            seo = { page, title: answer.title, description: answer.description, image: answer.image };
            seoItem = item;
            dialog.querySelector('h2').textContent = pick(`${name}: Google-এ যেমন দেখাবে`, `${name} on Google`);
            find('google-link').textContent = layout.dataset.siteWebsite.replace(/^https?:\/\//, '') + answer.path;
            find('seo-problem').textContent = '';
            find('seo-fields').replaceChildren(
                makeText('title', 'en', 60),
                makeText('title', 'bn', 60),
                makeText('description', 'en', 160),
                makeText('description', 'bn', 160),
                makePicture()
            );
            preview('en');
            dialog.showModal();
        }

        function preview(language) {
            find('google-title').textContent = seo.title[language] || pick('পেজের টাইটেল', 'Title of the page');
            find('google-text').textContent =
                seo.description[language] || pick('বিবরণ না দিলে Google নিজে একটি লেখা বেছে নেয়।', 'Without a description Google chooses a text itself.');
        }

        /* best: Google cuts off a longer text */
        function makeText(name, language, best) {
            const isLong = name === 'description';
            const input = make(isLong ? 'textarea' : 'input', { value: seo[name][language], lang: language });
            if (isLong) input.rows = 3;
            const count = make('small');
            const update = () => {
                const { length } = input.value.trim();
                count.textContent = `${length} / ${best}`;
                count.classList.toggle('long', length > best);
            };
            input.oninput = () => {
                seo[name][language] = input.value;
                update();
                preview(language);
            };
            input.onfocus = () => preview(language);
            update();

            const label = isLong ? pick('বিবরণ', 'Description') : pick('টাইটেল', 'Title');
            const place = `${label}, ${language === 'en' ? 'English' : 'বাংলা'}`;
            const field = make('label', { className: 'site-seo-field' }, make('span', {}, place, count), input);
            field.dataset.field = `${name}.${language}`;
            return field;
        }

        function makePicture() {
            const image = make('img', { alt: '' });
            const file = make('input', { type: 'file', accept: 'image/jpeg,image/png,image/webp', hidden: true });
            const choose = make('button', { type: 'button', className: 'site-button small' }, pick('ছবি বাছুন', 'Choose a picture'));
            const remove = make('button', { type: 'button', className: 'site-button small' }, pick('বাদ দিন', 'Remove'));
            const show = () => {
                image.hidden = remove.hidden = !seo.image;
                if (seo.image) image.src = seo.image.startsWith('/') ? layout.dataset.siteWebsite + seo.image : seo.image;
            };
            choose.onclick = () => file.click();
            remove.onclick = () => {
                seo.image = '';
                show();
            };
            file.onchange = async () => {
                if (!file.files[0]) return;
                const body = new FormData();
                body.append('file', file.files[0]);
                file.value = '';
                choose.disabled = saveButton.disabled = true;
                const answer = await send('POST', layout.dataset.siteUpload, body);
                choose.disabled = saveButton.disabled = false;
                find('seo-problem').textContent = answer.ok ? '' : answer.problem;
                if (answer.ok) seo.image = answer.item.url;
                show();
            };
            show();
            const text = pick('Facebook-এ শেয়ারের ছবি', 'Picture when shared on Facebook');
            return make('div', { className: 'site-seo-field' }, make('span', {}, text), make('div', { className: 'site-seo-picture' }, image, choose, remove, file));
        }

        find('seo-close').onclick = () => dialog.close();
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            saveButton.disabled = true;
            dialog.querySelectorAll('.wrong').forEach((field) => field.classList.remove('wrong'));
            const { page, ...body } = seo;
            const answer = await send('PUT', `${layout.dataset.siteSaveSeo}/${page}`, body);
            saveButton.disabled = false;

            if (!answer.ok) {
                const wrong = Object.keys(answer.fields ?? {});
                wrong.forEach((name) => dialog.querySelector(`[data-field="${name}"]`)?.classList.add('wrong'));
                find('seo-problem').textContent = answer.problem;
                dialog.querySelector('.wrong input, .wrong textarea')?.focus();
                return;
            }
            dialog.close();
            seoItem.querySelector('[data-date]').textContent = pick('আজ', 'Today');
            tell(pick('SEO সেভ হয়েছে', 'SEO saved'));
        });
    }

    /* A short message at the bottom of the screen */
    let messageTimer;
    function tell(text, isProblem = false) {
        let box = document.querySelector('.site-message');
        if (!box) {
            box = make('div', { className: 'site-message', role: 'status' });
            document.body.append(box);
        }
        box.replaceChildren(makeIcon(`fa-solid ${isProblem ? 'fa-circle-exclamation' : 'fa-circle-check'}`), text);
        box.classList.toggle('problem', isProblem);
        box.classList.add('shown');
        clearTimeout(messageTimer);
        messageTimer = setTimeout(() => box.classList.remove('shown'), isProblem ? 6000 : 2500);
    }

    /* The page of a list: move and delete */
    function startItems() {
        const list = document.querySelector('[data-site-items]');
        const url = list?.dataset.siteItems;
        const total = document.querySelector('[data-on-home]');
        const countOnHome = () => total && (total.textContent = list.querySelectorAll('[data-home][aria-pressed="true"]').length);

        list?.addEventListener('click', async (event) => {
            const button = event.target.closest('button');
            const item = button?.closest('li');
            if (!item) return;

            if ('home' in button.dataset) {
                const showOnHome = button.getAttribute('aria-pressed') !== 'true';
                button.disabled = true;
                const { ok, problem } = await send('PUT', `${url}/${item.dataset.id}`, { showOnHome });
                button.disabled = false;
                if (!ok) return Swal.fire({ text: problem, icon: 'error' });
                button.setAttribute('aria-pressed', showOnHome);
                countOnHome();
            } else if (button.dataset.move) {
                const isUp = button.dataset.move === '-1';
                const other = isUp ? item.previousElementSibling : item.nextElementSibling;
                if (!other) return;
                isUp ? other.before(item) : other.after(item);

                const ids = [...list.children].map((element) => element.dataset.id);
                const { ok, problem } = await send('POST', `${url}/order`, { ids });
                if (!ok) {
                    isUp ? other.after(item) : other.before(item);
                    Swal.fire({ text: problem, icon: 'error' });
                }
            } else if (await ask(pick('এটি মুছে ফেলবেন? পরে আর ফেরত আনা যাবে না।', 'Delete this? It can not be brought back.'), pick('মুছুন', 'Delete'))) {
                const { ok, problem } = await send('DELETE', `${url}/${item.dataset.id}`);
                if (ok) {
                    item.remove();
                    countOnHome();
                } else Swal.fire({ text: problem, icon: 'error' });
            }
        });
    }

    /* On a phone the other sections are one row: show the open one */
    const side = document.querySelector('.site-side');
    const active = side?.querySelector('.active');
    if (active) side.scrollLeft = active.offsetLeft - 16;

    /* The form */
    function startEditor() {
        const form = document.querySelector('[data-site-editor]');
        if (!form) return;

        const data = JSON.parse(document.getElementById('site-editor-data').textContent);
        const fields = form.querySelector('[data-site-fields]');
        const status = form.querySelector('[data-site-status]');
        const saveButton = form.querySelector('[type="submit"]');
        const list = LISTS[data.list];
        const isNew = Boolean(list) && !data.content;
        const { openLists = [], fixedLists = list?.fixedLists ?? [] } = data;

        let content = data.content ?? structuredClone(list.start);
        let newId = '';
        let hasChanges = false;
        let samples;

        if (list) {
            delete content.id;
            delete content.order;
            if (list.hints) content = { ...structuredClone(list.start), ...content };
            if (isNew && data.list === 'seminars' && !content.date) {
                const soon = new Date(Date.now() + 3 * 24 * 3600 * 1000 + 6 * 3600 * 1000);
                content.date = `${soon.toISOString().slice(0, 10)}T20:00:00+06:00`;
            }
            const needed = Object.entries(list.sample).filter(([name]) => !list.optional.includes(name));
            samples = [list.sample, Object.fromEntries(needed)];
        } else {
            samples = [data.firstContent];
        }

        form.append(
            make('datalist', { id: 'site-pages' }, ...PAGES.map((value) => make('option', { value })))
        );
        draw();

        function draw() {
            const root = { content };
            const idField = isNew && list.needsId ? makeIdField() : null;
            fields.replaceChildren(
                ...[idField, drawValue(root, 'content', samples, '', true)].filter(Boolean)
            );
        }

        /* The id is the address of the page, it can not change later */
        function makeIdField() {
            const input = make('input', { className: 'form-control', type: 'text', placeholder: 'free-seo-class' });
            input.oninput = () => (newId = input.value.trim());
            return wrap('id', pick('ঠিকানা (ইংরেজি ছোট হাতের অক্ষর)', 'Address (small English letters)'), input, pick('পরে আর বদলানো যাবে না।', 'It can not be changed later.'));
        }

        function changed() {
            hasChanges = true;
            status.textContent = pick('সেভ করা হয়নি', 'Not saved yet');
            status.className = 'site-status changed';
        }

        /* One value of the content: parent[name] */
        function drawValue(parent, name, allSamples, path, isRoot = false) {
            const value = parent[name];
            const kind = getKind(value);
            const known = allSamples.filter((sample) => getKind(sample) === kind);

            if (kind === 'list') return drawList(value, known, path, name, isRoot);
            if (kind === 'object') return drawObject(value, known, path, name, isRoot);
            if (kind === 'two languages') return drawTwoLanguages(value, path, name, isRoot);
            return drawField(parent, name, value, known, path);
        }

        function drawTwoLanguages(value, path, name, isRoot) {
            const makeInput = (language) => {
                const isLong = Math.max(value.bn.length, value.en.length) > 70 || value[language].includes('\n');
                const input = make(isLong ? 'textarea' : 'input', { className: 'form-control', value: value[language] });
                if (isLong) input.rows = Math.min(8, Math.ceil(value[language].length / 45) + 1);
                input.lang = language;
                input.oninput = () => {
                    value[language] = input.value;
                    changed();
                };
                return make('label', {}, make('span', {}, language === 'bn' ? 'বাংলা' : 'English'), input);
            };
            const words = value.bn.match(/\{\w+\}/g);
            const hint = words && pick(
                `${words.join(', ')} লেখাটি রেখে দিন, ওয়েবসাইট এখানে নিজে তথ্য বসায়।`,
                `Keep ${words.join(', ')}, the website puts the information there.`
            );

            return wrap(
                path,
                isRoot ? getLabel('text') : getLabel(name),
                make('div', { className: 'site-languages' }, makeInput('en'), makeInput('bn')),
                hint
            );
        }

        function drawObject(object, known, path, name, isRoot) {
            const names = [...new Set([...known.flatMap(Object.keys), ...Object.keys(object)])];
            // The title and the other texts first, long lists under them
            const isLongList = (key) => getKind((object[key] ?? known[0]?.[key]) ?? '') === 'list';
            if (isRoot) names.sort((a, b) => isLongList(a) - isLongList(b));
            if (names.includes('en') && names.includes('bn')) names.sort((a, b) => (b === 'en') - (a === 'en'));
            const box = make('div', { className: 'site-group' });

            for (const key of names) {
                const values = known.filter((sample) => key in sample).map((sample) => sample[key]);
                const isOptional = values.length < known.length;
                const keyPath = join(path, key);

                if (key in object) {
                    // The text of an optional field can be there in another item only
                    const field = drawValue(object, key, values.length ? values : [object[key]], keyPath);
                    const hint = isRoot && list?.hints?.[key];
                    if (hint) field.append(make('small', { className: 'site-hint' }, hint));
                    if (isOptional && values.length) {
                        const remove = makeTool('fa-xmark', pick(`${getLabel(key)} বাদ দিন`, `Remove: ${getLabel(key)}`), () => {
                            delete object[key];
                            changed();
                            redraw();
                        });
                        remove.classList.add('site-remove');
                        field.classList.add('optional');
                        field.append(remove);
                    }
                    box.append(field);
                } else if (isOptional) {
                    const add = make('button', { type: 'button', className: 'site-add small' }, `+ ${getLabel(key)}`);
                    add.onclick = () => {
                        object[key] = makeBlank(values[0]);
                        changed();
                        redraw();
                    };
                    box.append(add);
                }
            }

            function redraw() {
                const fresh = drawObject(object, known, path, name, isRoot);
                element.replaceWith(fresh);
            }

            const isPlain = isRoot || typeof name === 'number';
            const element = isPlain
                ? box
                : make('fieldset', { className: 'site-fieldset' }, make('legend', {}, getLabel(name)), box);
            if (!isPlain) element.dataset.path = path;
            return element;
        }

        function drawList(items, known, path, name, isRoot) {
            const samplesOfItems = known.flat();
            const key = ['id', 'code'].find((field) => samplesOfItems[0]?.[field] !== undefined);
            const isOpen = openLists.includes(path);
            const isFixed = fixedLists.includes(path) || (Boolean(key) && !isOpen);
            const isSmall = items.every((item) => typeof item !== 'object');
            const box = make('div', { className: 'site-list' });
            const opened = new Set(items.length === 1 ? items : []);

            function redraw() {
                box.replaceChildren(...items.map(drawItem));
                if (!isFixed) {
                    const add = make('button', { type: 'button', className: 'site-add' }, pick('+ নতুন যোগ করুন', '+ Add new'));
                    add.onclick = addItem;
                    box.append(add);
                }
            }

            function addItem() {
                const last = items.at(-1) ?? samplesOfItems[0];
                const item = makeBlank(last);
                // An optional field of the last item is not needed in the new one
                if (getKind(item) === 'object') {
                    for (const field of Object.keys(item)) {
                        const isNeeded = samplesOfItems.every((sample) => field in sample);
                        if (!isNeeded) delete item[field];
                    }
                    if (key) item[key] = '';
                }
                items.push(item);
                opened.add(item);
                changed();
                redraw();
                box.children[items.length - 1].querySelector('input, textarea')?.focus();
            }

            function moveItem(index, step) {
                const [item] = items.splice(index, 1);
                items.splice(index + step, 0, item);
                changed();
                redraw();
            }

            function drawItem(item, index) {
                const itemPath = join(path, index);
                const tools = make('span', { className: 'site-tools' });
                if (index > 0) tools.append(makeTool('fa-arrow-up', pick('উপরে নিন', 'Move up'), () => moveItem(index, -1)));
                if (index < items.length - 1) {
                    tools.append(makeTool('fa-arrow-down', pick('নিচে নিন', 'Move down'), () => moveItem(index, 1)));
                }
                if (!isFixed && items.length > 1) {
                    const remove = () => {
                        items.splice(index, 1);
                        changed();
                        redraw();
                    };
                    tools.append(makeTool('fa-trash', pick('মুছুন', 'Delete'), remove));
                }

                const isNewItem = isOpen && !samplesOfItems.some((sample) => sample[key] === item[key]);
                const field = drawValue(items, index, samplesOfItems, itemPath);
                if (isNewItem) {
                    const input = field.querySelector(`[data-path="${join(itemPath, key)}"] input`);
                    if (input) input.readOnly = false;
                }

                if (isSmall || getKind(item) !== 'object') {
                    return make('div', { className: 'site-row' }, field, tools);
                }

                const heading = make('b', {}, getHeading(item) || `${index + 1}`);
                const summary = make('summary', {}, heading, tools);
                tools.addEventListener('click', (event) => event.preventDefault());
                const details = make('details', { open: opened.has(item) }, summary, field);
                details.addEventListener('toggle', () => (details.open ? opened.add(item) : opened.delete(item)));
                details.addEventListener('input', () => (heading.textContent = getHeading(item) || `${index + 1}`));
                return details;
            }

            redraw();
            const label = isRoot ? null : make('legend', {}, getLabel(name));
            const element = make('fieldset', { className: 'site-fieldset' }, label, box);
            element.dataset.path = path || 'content';
            return element;
        }

        /* A single text, number or yes / no */
        function drawField(parent, name, value, known, path) {
            const set = (newValue) => {
                parent[name] = newValue;
                changed();
            };
            const all = (pattern) => known.length > 0 && known.every((sample) => pattern.test(sample));
            const label = typeof name === 'number' ? '' : getLabel(name);
            const choices = getChoices(name, path);
            const isText = typeof value === 'string';

            if (typeof value === 'boolean') {
                const input = make('input', { type: 'checkbox', checked: value });
                input.onchange = () => set(input.checked);
                return wrap(path, '', make('label', { className: 'site-check' }, input, label));
            }
            if (choices && name === 'category' && data.newCategory) return wrap(path, label, makeCategoryField(choices, value, set));
            if (choices) return wrap(path, label, makeSelect(choices, value, set));
            if (name === 'id' || name === 'code' || path.endsWith('.type')) {
                const input = makeInput('text', value, set);
                input.readOnly = true;
                return wrap(path, label, input, pick('ডিজাইনের সাথে যুক্ত, তাই বদলানো যায় না।', 'The design needs it, so it can not be changed.'));
            }
            if (typeof value === 'number' || value === null) {
                const input = makeInput('number', value ?? '', (entered) => set(entered === '' ? null : Number(entered)));
                input.step = 'any';
                return wrap(path, label, input);
            }
            if (isText && all(HEX)) return wrap(path, label, makeInput('color', value, set));
            if (isText && /color$/i.test(name)) {
                const colors = [...new Set([...known, value])];
                const options = colors.map((color) => ({ value: color, text: pick(COLORS[color], color) ?? color }));
                return wrap(path, label, makeSelect(options, value, set));
            }
            if (isText && all(ICON)) return wrap(path, label, makeIconField(value, set));
            if (isText && all(FILE)) return wrap(path, label, makeFileField(value, set, known.some((file) => VIDEO.test(file))));
            if (isText && all(DAY)) {
                const hint = name === 'removeAfter'
                    ? pick(
                        'খালি রাখলে সেমিনারের তারিখ পার হলেই অটোমেটিক সাইট থেকে সরে যাবে। নির্দিষ্ট তারিখ দিলে ওই তারিখের পর রিমুভ হবে।',
                        'Leave empty to auto-remove right after the seminar date. Set a date to auto-remove after that date.'
                    )
                    : null;
                return wrap(path, label, makeDateField(value, set, known[0].includes('T')), hint);
            }

            const input = makeInput('text', value, set);
            if (all(LINK)) input.setAttribute('list', 'site-pages');
            const isYearDay = path.startsWith('everyYear');
            return wrap(path, label, input, isYearDay ? pick('মাস-দিন, যেমন: 12-01', 'Month-day, for example 12-01') : null);
        }

        /* Fields with a list to choose from */
        function getChoices(name, path) {
            if (name === 'courseId') return data.choices.courses;
            if (name === 'category') return data.choices.categories;
            if (name === 'closedDay') return WEEK.map((day, index) => ({ value: index, text: day }));
            if (name === 'venue' && data.list) {
                return [
                    { value: 'online', text: pick('অনলাইন', 'Online') },
                    { value: 'offline', text: pick('অফলাইন', 'Offline') },
                ];
            }
            if (data.id === 'popularPosts') return data.choices.posts;
            return null;
        }

        function makeInput(type, value, set) {
            const input = make('input', { className: 'form-control', type, value });
            input.oninput = () => set(input.value);
            return input;
        }

        function makeSelect(options, value, set) {
            const isKnown = options.some((option) => option.value === value);
            const all = isKnown ? options : [{ value, text: value || pick('বেছে নিন', 'Choose') }, ...options];
            const select = make(
                'select',
                { className: 'form-control' },
                ...all.map((option) => make('option', { selected: option.value === value }, String(option.text)))
            );
            select.onchange = () => set(all[select.selectedIndex].value);
            return select;
        }

        /* The categories, and a button that makes a new one without leaving the form */
        function makeCategoryField(choices, value, set) {
            const select = makeSelect(choices, value, set);
            const button = make('button', { type: 'button', className: 'btn btn-outline-primary' });
            button.append(makeIcon('fas fa-plus'), ' ', pick('নতুন ক্যাটাগরি', 'New category'));

            button.onclick = async () => {
                const english = make('input', { className: 'form-control', placeholder: 'English: Data Science', maxLength: 100 });
                const bangla = make('input', { className: 'form-control', placeholder: 'বাংলা: ডেটা সায়েন্স', maxLength: 100 });
                const { value: answer } = await Swal.fire({
                    title: pick('নতুন ক্যাটাগরি', 'New category'),
                    html: make('div', { className: 'site-new-category' }, english, bangla),
                    showCancelButton: true,
                    confirmButtonText: pick('যোগ করুন', 'Add'),
                    cancelButtonText: pick('না', 'No'),
                    didOpen: () => english.focus(),
                    preConfirm: async () => {
                        const sent = await send('POST', data.newCategory, { en: english.value.trim(), bn: bangla.value.trim() });
                        if (!sent.ok) Swal.showValidationMessage(sent.problem);
                        return sent.ok && sent;
                    },
                });
                if (!answer) return;

                if (!choices.some((choice) => choice.value === answer.value)) {
                    choices.push({ value: answer.value, text: answer.text });
                }
                set(answer.value);
                field.replaceWith((field = makeCategoryField(choices, answer.value, set)));
            };
            let field = make('div', { className: 'site-category' }, select, button);
            return field;
        }

        function makeIconField(value, set) {
            const preview = makeIcon(value);
            const input = makeInput('text', value, (icon) => choose(icon));
            const grid = make('div', { className: 'site-icons', hidden: true });
            const button = make('button', { type: 'button', className: 'btn btn-outline-secondary' }, pick('আইকন বাছুন', 'Choose an icon'));

            function choose(icon) {
                preview.className = icon;
                set(icon);
            }
            button.onclick = () => {
                grid.hidden = !grid.hidden;
                if (grid.childElementCount > 0) return;
                for (const icon of ICONS) {
                    const choice = make('button', { type: 'button', title: icon }, makeIcon(icon));
                    choice.setAttribute('aria-label', icon);
                    choice.onclick = () => {
                        input.value = icon;
                        choose(icon);
                        grid.hidden = true;
                    };
                    grid.append(choice);
                }
            };
            return make('div', {}, make('div', { className: 'site-icon' }, preview, input, button), grid);
        }

        function makeFileField(value, set, isVideo) {
            const preview = make('img', { alt: '' });
            const input = makeInput('text', value, show);
            const file = make('input', { type: 'file', hidden: true });
            const button = make('button', { type: 'button', className: 'btn btn-outline-primary' });
            const buttonText = isVideo ? pick('ভিডিও আপলোড', 'Upload a video') : pick('ছবি বদলান', 'Change the picture');
            const problem = make('small', { className: 'site-problem' });

            input.placeholder = isVideo ? pick('ইউটিউব লিংক অথবা ভিডিও', 'YouTube link or video') : '';
            file.accept = isVideo ? 'video/mp4,video/webm' : 'image/jpeg,image/png,image/webp,image/gif';
            button.textContent = buttonText;
            button.onclick = () => file.click();
            file.onchange = async () => {
                if (!file.files[0]) return;
                const body = new FormData();
                body.append('file', file.files[0]);
                file.value = '';
                button.disabled = saveButton.disabled = true;
                button.textContent = pick('আপলোড হচ্ছে…', 'Uploading…');
                problem.textContent = '';

                const answer = await send('POST', data.upload, body);
                button.disabled = saveButton.disabled = false;
                button.textContent = buttonText;
                if (!answer.ok) return (problem.textContent = answer.problem);
                input.value = answer.item.url;
                show(answer.item.url);
            };

            function show(url) {
                showPreview(url);
                set(url);
            }
            function showPreview(url) {
                const photo = isVideo ? getYouTubePhoto(url) : url;
                preview.hidden = !photo;
                if (photo) preview.src = photo.startsWith('/') ? data.website + photo : photo;
            }
            showPreview(value);
            return make('div', { className: 'site-file' }, preview, make('div', {}, input, button, file, problem));
        }

        /* The website keeps the time zone, the form shows the time in Bangladesh */
        function makeDateField(value, set, hasTime) {
            if (!hasTime) return makeInput('date', value.slice(0, 10), set);

            const time = Date.parse(value);
            const shown = Number.isNaN(time) ? '' : new Date(time + 6 * 3600 * 1000).toISOString().slice(0, 16);
            return makeInput('datetime-local', shown, (entered) => {
                const seconds = entered.endsWith('23:59') ? '59' : '00';
                set(entered && `${entered}:${seconds}+06:00`);
            });
        }

        function wrap(path, label, input, hint) {
            const element = make(
                'div',
                { className: 'site-field' },
                label && make('span', { className: 'site-label' }, label),
                input,
                hint && make('small', { className: 'site-hint' }, hint)
            );
            element.dataset.path = path || 'content';
            const control = input.matches('input, select') ? input : null;
            if (control && label) control.setAttribute('aria-label', label);
            return element;
        }

        function showProblems(problems) {
            for (const [path, message] of Object.entries(problems)) {
                let field = null;
                for (let place = path; place && !field; place = place.split('.').slice(0, -1).join('.')) {
                    field = fields.querySelector(`[data-path="${CSS.escape(place)}"]`);
                }
                field ??= fields.querySelector('[data-path]');
                field.classList.add('wrong');
                field.append(make('small', { className: 'site-problem', role: 'alert' }, message[LANGUAGE] ?? message.bn));
                for (let box = field.closest('details'); box; box = box.parentElement.closest('details')) box.open = true;
            }
            fields.querySelector('.wrong')?.scrollIntoView({ block: 'center', behavior: 'smooth' });
        }

        async function save() {
            if (saveButton.disabled) return;
            fields.querySelectorAll('.wrong').forEach((field) => field.classList.remove('wrong'));
            fields.querySelectorAll('.site-problem').forEach((problem) => (problem.textContent = ''));
            saveButton.disabled = true;
            status.className = 'site-status';
            status.textContent = pick('সেভ হচ্ছে…', 'Saving…');

            // null: an optional field of a list item that was taken away
            const removed = list ? list.optional.filter((name) => !(name in content)).map((name) => [name, null]) : [];
            const payload = list ? structuredClone(content) : content;
            if (data.list === 'seminars') {
                const fillBoth = (pair) => {
                    if (!pair || typeof pair !== 'object') return pair;
                    const en = (pair.en ?? '').trim();
                    const bn = (pair.bn ?? '').trim();
                    return { en: en || bn, bn: bn || en };
                };
                payload.title = fillBoth(payload.title);
                payload.topic = fillBoth(payload.topic);
                if (!payload.topic?.en && !payload.topic?.bn) payload.topic = { ...payload.title };
                payload.about = fillBoth(payload.about);
                if (!payload.about?.en && !payload.about?.bn) payload.about = null;
                if (!payload.courseId) payload.courseId = null;
                if (!payload.removeAfter) payload.removeAfter = null;
                if (Array.isArray(payload.points)) {
                    payload.points = payload.points.map(fillBoth).filter((p) => p?.en || p?.bn);
                }
            }
            const body = list ? { ...payload, ...Object.fromEntries(removed), ...(isNew && { id: newId }) } : { content };
            if (isNew && !list.needsId) delete body.id;

            hasChanges = false; // what is typed while it is being saved counts as a new change
            const answer = await send(isNew ? 'POST' : 'PUT', data.save, body);
            saveButton.disabled = false;

            if (!answer.ok) {
                hasChanges = true;
                status.className = 'site-status wrong';
                status.textContent = answer.problem;
                showProblems(answer.fields ?? {});
                return;
            }
            if (isNew) return location.assign(data.back);
            if (hasChanges) return changed();
            status.className = 'site-status saved';
            status.textContent = pick('সেভ হয়েছে, ওয়েবসাইটে দেখা যাচ্ছে', 'Saved, the website shows it now');
            showWebsite();
        }

        form.addEventListener('submit', (event) => {
            event.preventDefault();
            save();
        });
        document.addEventListener('keydown', (event) => {
            if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 's') {
                event.preventDefault();
                save();
            }
        });
        window.addEventListener('beforeunload', (event) => {
            if (hasChanges) event.preventDefault();
        });

        form.querySelector('[data-site-reset]')?.addEventListener('click', async () => {
            const question = pick('এই অংশের সব বদল মুছে একদম প্রথমের লেখা ও ছবি ফিরে আসবে। করবেন?', 'All changes of this part are removed and the first texts and pictures come back. Do it?');
            if (!(await ask(question, pick('হ্যাঁ, ফিরে যান', 'Yes, go back')))) return;

            const answer = await send('DELETE', data.save);
            if (!answer.ok) return Swal.fire({ text: answer.problem, icon: 'error' });
            content = answer.content;
            hasChanges = false;
            draw();
            status.className = 'site-status saved';
            status.textContent = pick('প্রথম অবস্থায় ফিরে গেছে', 'The first content is back');
            showWebsite();
        });
    }

    /* Loads the picture of the website under the form again */
    function showWebsite() {
        const frame = document.querySelector('[data-site-preview]');
        if (frame) frame.src = frame.src;
    }

    function getKind(value) {
        if (Array.isArray(value)) return 'list';
        if (value === null || typeof value !== 'object') return value === null ? 'number' : typeof value;

        const isTwoLanguages =
            Object.keys(value).sort().join() === 'bn,en' &&
            typeof value.bn === 'string' &&
            typeof value.en === 'string';
        return isTwoLanguages ? 'two languages' : 'object';
    }

    /* A new item like the given one: texts are empty; icons, colours, links and pictures stay */
    function makeBlank(value, name = '') {
        const kind = getKind(value);
        if (kind === 'list') return value.length > 0 ? [makeBlank(value[0], name)] : [];
        if (kind === 'two languages') return { bn: '', en: '' };
        if (kind === 'object') {
            return Object.fromEntries(Object.entries(value).map(([key, item]) => [key, makeBlank(item, key)]));
        }
        const isDesign = typeof value !== 'string' || /color$/i.test(name) || LINK.test(value) || ICON.test(value);
        return isDesign || DAY.test(value) ? value : '';
    }

    /* The first text of an item, for its closed box */
    function getHeading(item) {
        const texts = ['title', 'name', 'question', 'text', 'days', 'number', 'id', 'link']
            .map((name) => (getKind(item[name] ?? '') === 'two languages' ? item[name][LANGUAGE] || item[name].bn : item[name]))
            .filter((value) => typeof value === 'string' && value !== '');
        return texts[0]?.slice(0, 70) ?? '';
    }

    /* The picture of a YouTube video, so it is easy to see that the link is right */
    function getYouTubePhoto(link) {
        const id = link.match(/^https?:\/\/(?:www\.|m\.)?(?:youtu\.be\/|youtube(?:-nocookie)?\.com\/(?:watch\?(?:.*&)?v=|shorts\/|embed\/|live\/))([\w-]{11})/)?.[1];
        return id && `https://i.ytimg.com/vi/${id}/hqdefault.jpg`;
    }

    function getLabel(name) {
        if (name === 'en' || name === 'bn') return LABELS[name];
        const words = String(name).replace(/Id$/, '').replace(/([A-Z])/g, ' $1').toLowerCase();
        return pick(LABELS[name]) ?? words.charAt(0).toUpperCase() + words.slice(1);
    }

    function join(path, name) {
        return path === '' ? String(name) : `${path}.${name}`;
    }
})();
