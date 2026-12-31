/* Texts of the all courses page. The courses themselves are in courses.js */

export const coursesPage = {
    pageTitle: {
        bn: 'সকল কোর্স | প্রযুক্তির পাঠশালা ইনস্টিটিউট',
        en: 'All Courses | Projuktir Pathshala Institute',
    },

    title: { bn: 'সকল', en: 'All' },
    titleHighlight: { bn: 'কোর্স', en: 'Courses' },
    searchPlaceholder: {
        bn: 'কোর্সের নাম লিখুন... যেমন: SEO, Python',
        en: 'Type a course name... e.g. SEO, Python',
    },
    searchButton: { bn: 'খুঁজুন', en: 'Search' },

    // The two parts of the page. Free courses are videos too, so they are in the second one
    groups: [
        {
            id: 'batch',
            icon: 'fa-solid fa-chalkboard-user',
            name: { bn: 'অনলাইন ও অফলাইন', en: 'Online & Offline' },
            text: { bn: 'ব্যাচে, নির্দিষ্ট সময়ে ক্লাস', en: 'Classes in a batch, at fixed times' },
        },
        {
            id: 'recorded',
            icon: 'fa-solid fa-circle-play',
            name: { bn: 'রেকর্ডেড', en: 'Recorded' },
            text: { bn: 'ভিডিও দেখে নিজের সময়ে শেখা', en: 'Videos, at your own pace' },
        },
    ],

    allCourses: { bn: 'সব কোর্স', en: 'All Courses' },

    filters: {
        title: { bn: 'ফিল্টার', en: 'Filters' },
        reset: { bn: 'রিসেট', en: 'Reset' },
        close: { bn: 'ফিল্টার বন্ধ করুন', en: 'Close filters' },
        type: { bn: 'কোর্সের ধরন', en: 'Course Type' },
        price: { bn: 'মূল্য', en: 'Price' },
        prices: [
            { id: 'all', text: { bn: 'সব', en: 'All' } },
            { id: 'paid', text: { bn: 'পেইড', en: 'Paid' } },
            { id: 'free', text: { bn: 'ফ্রি', en: 'Free' } },
        ],
        rating: { bn: 'রেটিং', en: 'Rating' },
        ratings: [
            { lowest: 0, text: { bn: 'সব রেটিং', en: 'All ratings' } },
            { lowest: 4.8, text: { bn: '4.8 বা তার বেশি', en: '4.8 & above' } },
            { lowest: 4.5, text: { bn: '4.5 বা তার বেশি', en: '4.5 & above' } },
        ],
        category: { bn: 'ক্যাটাগরি', en: 'Category' },
        help: {
            title: { bn: 'কোর্স বাছাইয়ে সাহায্য লাগবে?', en: 'Need help choosing a course?' },
            phone: { bn: '০১৭৩৩-৬৬২৪৩৫', en: '01733-662435' },
            link: 'tel:+8801733662435',
        },
    },

    // Small labels of the chosen filters, above the courses
    active: {
        search: { bn: 'খোঁজ', en: 'Search' },
        paid: { bn: 'পেইড', en: 'Paid' },
        free: { bn: 'ফ্রি', en: 'FREE' },
        rating: { bn: 'রেটিং', en: 'rating' },
        clearAll: { bn: 'সব মুছুন', en: 'Clear all' },
    },

    // After the number: "২০টি কোর্স পাওয়া গেছে"
    found: { bn: 'টি কোর্স পাওয়া গেছে', en: ' courses found' },

    sortOptions: [
        { id: 'popular', text: { bn: 'জনপ্রিয়', en: 'Most Popular' } },
        { id: 'rating', text: { bn: 'সর্বোচ্চ রেটিং', en: 'Highest Rated' } },
        { id: 'newest', text: { bn: 'নতুন যোগ হয়েছে', en: 'Newest' } },
        { id: 'low', text: { bn: 'দাম: কম থেকে বেশি', en: 'Price: Low to High' } },
        { id: 'high', text: { bn: 'দাম: বেশি থেকে কম', en: 'Price: High to Low' } },
    ],

    gridView: { bn: 'গ্রিড ভিউ', en: 'Grid view' },
    listView: { bn: 'লিস্ট ভিউ', en: 'List view' },

    nothingFound: {
        title: { bn: 'কোনো কোর্স পাওয়া যায়নি', en: 'No courses found' },
        text: {
            bn: 'অন্য কিছু লিখে খুঁজুন অথবা ফিল্টার রিসেট করুন।',
            en: 'Try a different search or reset the filters.',
        },
        button: { bn: 'সব কোর্স দেখুন', en: 'Show all courses' },
    },

    showMore: { bn: 'আরও কোর্স দেখুন', en: 'Load more courses' },
    addedToWishlist: { bn: 'উইশলিস্টে যোগ হয়েছে ❤', en: 'Added To Wishlist ❤' },
    removedFromWishlist: { bn: 'উইশলিস্ট থেকে সরানো হয়েছে', en: 'Removed From Wishlist' },
};
