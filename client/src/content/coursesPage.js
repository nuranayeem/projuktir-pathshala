/* Texts of the all courses page. The courses themselves are in courses.js */

export const coursesPage = {
    pageTitle: {
        bn: 'সকল কোর্স | প্রযুক্তির পাঠশালা ইনস্টিটিউট',
        en: 'All Courses | Projuktir Pathshala Institute',
    },

    hero: {
        pageName: { bn: 'সকল কোর্স', en: 'All Courses' },
        title: { bn: 'আপনার স্বপ্নের ক্যারিয়ার শুরু হোক', en: 'Start Your Dream Career with' },
        titleHighlight: { bn: 'সঠিক কোর্সে', en: 'the Right Course' },
        text: {
            bn: 'লাইভ, অফলাইন, ভিডিও আর ফ্রি — সব ধরনের কোর্স এক জায়গায়। ফিল্টার করে মুহূর্তেই খুঁজে নিন আপনার জন্য পারফেক্ট কোর্সটি।',
            en: 'Live, offline, video and free — every kind of course in one place. Filter and find your perfect course in seconds.',
        },
        searchPlaceholder: {
            bn: 'কোর্সের নাম লিখুন... যেমন: SEO, Python',
            en: 'Type a course name... e.g. SEO, Python',
        },
        searchButton: { bn: 'খুঁজুন', en: 'Search' },
        badges: [
            {
                icon: 'fa-solid fa-tower-broadcast',
                text: { bn: 'লাইভ ক্লাস', en: 'Live Classes' },
            },
            {
                icon: 'fa-solid fa-certificate',
                text: { bn: 'ভেরিফাইড সার্টিফিকেট', en: 'Verified Certificate' },
            },
            {
                icon: 'fa-solid fa-headset',
                text: { bn: 'লাইফটাইম সাপোর্ট', en: 'Lifetime Support' },
            },
            {
                icon: 'fa-solid fa-wallet',
                text: { bn: 'কিস্তিতে পেমেন্ট', en: 'Pay in Instalments' },
            },
        ],
    },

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
    addedToWishlist: { bn: 'উইশলিস্টে যোগ হয়েছে ❤', en: 'Added to wishlist ❤' },
    removedFromWishlist: { bn: 'উইশলিস্ট থেকে সরানো হয়েছে', en: 'Removed from wishlist' },
};
