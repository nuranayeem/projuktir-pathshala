/* The seasonal offers */

/* All seasonal offers. The page finds out by itself which one is running, coming or ended.

   everyYear  start and end: month-day. The offer comes back every year
   dates      exact dates, for days that change every year such as Eid
   colors     the two colours of the offer
   isUpTo     true: "up to 50% off", otherwise "50% off"
   modeDiscounts  when online, offline and recorded do not get the same discount */
export const seasonalOffers = [
    {
        id: 'winter',
        everyYear: { start: '12-01', end: '12-31' },
        photo: '/images/offers/winter.jpg',
        colors: ['#0f5fb4', '#1ba3e0'],
        discount: 30,
        modeDiscounts: { online: 30, offline: 10, recorded: 0 },
        coupon: 'PP26',
        name: { bn: 'উইন্টার মেগা অফার', en: 'Winter Mega Offer' },
        text: {
            bn: 'পুরো ডিসেম্বরজুড়ে BUY 1 GET 3 — সাথে ফ্ল্যাট ৩০% ছাড়',
            en: 'Buy 1 Get 3 all December, plus a flat 30% off',
        },
        points: [
            {
                bn: 'অনলাইন কোর্সে ফ্ল্যাট ৩০%, অফলাইনে ১০% ছাড়',
                en: 'Flat 30% off online courses, 10% off offline',
            },
            {
                bn: '৩টি ফ্রি গিফট কোর্স: Spoken English, Google Workspace ও CV Writing',
                en: '3 free gift courses: Spoken English, Google Workspace & CV Writing',
            },
            { bn: 'সব লাইভ ও অফলাইন ব্যাচে প্রযোজ্য', en: 'Valid on every live and offline batch' },
        ],
    },
    {
        id: 'victory',
        everyYear: { start: '12-10', end: '12-17' },
        photo: '/images/offers/victory.jpg',
        colors: ['#006a4e', '#d62839'],
        discount: 50,
        isUpTo: true,
        coupon: 'BIJOY16',
        name: { bn: 'বিজয় দিবস অফার', en: 'Victory Day Offer' },
        text: {
            bn: 'বিজয়ের মাসে দক্ষতার জয় — ১৬ ডিসেম্বর উপলক্ষে বিশেষ ছাড়',
            en: 'Celebrate 16 December with a special discount on skills',
        },
        points: [
            { bn: 'সব লাইভ কোর্সে ৫০% পর্যন্ত ছাড়', en: 'Up to 50% off every live course' },
            {
                bn: 'প্রথম ১৬ জনের জন্য ফ্রি মেন্টরশিপ সেশন',
                en: 'Free mentorship session for the first 16 students',
            },
            { bn: 'বিজয় দিবস স্পেশাল ই-সার্টিফিকেট', en: 'Victory Day special e-certificate' },
        ],
    },
    {
        id: 'christmas',
        everyYear: { start: '12-20', end: '12-26' },
        photo: '/images/offers/christmas.jpg',
        colors: ['#c8102e', '#0b6e3a'],
        discount: 35,
        coupon: 'XMAS35',
        name: { bn: 'ক্রিসমাস অফার', en: 'Christmas Offer' },
        text: {
            bn: 'বড়দিনের উপহার — পছন্দের কোর্সে ৩৫% ছাড় আর সারপ্রাইজ গিফট',
            en: 'A Christmas gift: 35% off your favourite course and a surprise',
        },
        points: [
            { bn: 'সব কোর্সে ফ্ল্যাট ৩৫% ছাড়', en: 'Flat 35% off every course' },
            {
                bn: 'বন্ধুকে সাথে নিলে দুজনেই পাবেন অতিরিক্ত ৫%',
                en: 'Bring a friend and you both get an extra 5%',
            },
            { bn: 'ভর্তির সাথে সারপ্রাইজ গিফট বক্স', en: 'Surprise gift box with admission' },
        ],
    },
    {
        id: 'newyear',
        everyYear: { start: '12-28', end: '01-05' },
        photo: '/images/offers/newyear.jpg',
        colors: ['#5b3fc4', '#c13fb3'],
        discount: 40,
        isUpTo: true,
        coupon: 'NEWYEAR',
        name: { bn: 'নিউ ইয়ার অফার', en: 'New Year Offer' },
        text: {
            bn: 'নতুন বছর, নতুন দক্ষতা — বছরের শুরুতেই ক্যারিয়ার গড়ার সুযোগ',
            en: 'New year, new skills: start your career on day one',
        },
        points: [
            { bn: 'সব কোর্সে ৪০% পর্যন্ত ছাড়', en: 'Up to 40% off every course' },
            { bn: '২টি কোর্স একসাথে নিলে তৃতীয়টি ফ্রি', en: 'Take 2 courses, get the third free' },
            { bn: 'বছরজুড়ে ফ্রি ক্যারিয়ার কাউন্সেলিং', en: 'Free career counselling all year' },
        ],
    },
    {
        id: 'falgun',
        everyYear: { start: '02-13', end: '02-15' },
        photo: '/images/offers/falgun.jpg',
        colors: ['#e8456f', '#f2a20c'],
        discount: 25,
        coupon: 'FALGUN',
        name: { bn: 'ফাল্গুন ও ভালোবাসা দিবস অফার', en: 'Spring & Valentine’s Offer' },
        text: {
            bn: 'বসন্তের রঙে শেখার আনন্দ — প্রিয়জনের সাথে ভর্তি হলে ডাবল সুবিধা',
            en: 'Spring colours, joyful learning: double benefits when you join together',
        },
        points: [
            { bn: 'সব কোর্সে ২৫% ছাড়', en: '25% off every course' },
            {
                bn: 'বন্ধু বা প্রিয়জনের সাথে ভর্তিতে দ্বিতীয়জনের অতিরিক্ত ১০% ছাড়',
                en: 'Join with a friend and the second person gets an extra 10%',
            },
            {
                bn: 'ডিজাইন কোর্সে ফ্রি প্রিমিয়াম রিসোর্স প্যাক',
                en: 'Free premium resource pack with design courses',
            },
        ],
    },
    {
        id: 'ekushe',
        everyYear: { start: '02-19', end: '02-22' },
        photo: '/images/offers/ekushe.jpg',
        colors: ['#13223b', '#b8161c'],
        discount: 21,
        coupon: 'EKUSHE21',
        name: { bn: 'অমর একুশে অফার', en: 'Ekushey February Offer' },
        text: {
            bn: 'মাতৃভাষা দিবসে বাংলায় প্রযুক্তি শেখার বিশেষ সুযোগ',
            en: 'Learn technology in Bangla on International Mother Language Day',
        },
        points: [
            { bn: 'সব কোর্সে ২১% ছাড়', en: '21% off every course' },
            { bn: 'Spoken English কোর্সে ফ্রি ভর্তি', en: 'Free admission to Spoken English' },
            { bn: 'বাংলা কনটেন্ট রাইটিং মাস্টারক্লাস ফ্রি', en: 'Free Bangla content writing masterclass' },
        ],
    },
    {
        id: 'eidfitr',
        dates: [
            { start: '2026-03-12', end: '2026-03-25' },
            { start: '2027-03-01', end: '2027-03-14' },
            { start: '2028-02-18', end: '2028-03-02' },
            { start: '2029-02-06', end: '2029-02-19' },
        ],
        photo: '/images/offers/eidfitr.jpg',
        photoPosition: 'center 16%',
        colors: ['#0e7c86', '#c9a227'],
        discount: 40,
        isUpTo: true,
        coupon: 'EIDMUBARAK',
        name: { bn: 'ঈদুল ফিতর অফার', en: 'Eid-ul-Fitr Offer' },
        text: {
            bn: 'ঈদের খুশিতে দক্ষতার উপহার — সালামির টাকায় ক্যারিয়ার গড়ুন',
            en: 'A gift of skills for Eid: build a career with your Eid money',
        },
        points: [
            { bn: 'সব কোর্সে ৪০% পর্যন্ত ছাড়', en: 'Up to 40% off every course' },
            { bn: 'ঈদ সালামি ক্যাশব্যাক ৳৫০০ পর্যন্ত', en: 'Eid cashback up to ৳500' },
            { bn: 'ঈদের পর নতুন ব্যাচে সিট নিশ্চিত', en: 'Guaranteed seat in the batch after Eid' },
        ],
    },
    {
        id: 'independence',
        everyYear: { start: '03-24', end: '03-27' },
        photo: '/images/offers/independence.jpg',
        colors: ['#0a7d4f', '#e3242b'],
        discount: 26,
        coupon: 'SHADHINOTA',
        name: { bn: 'স্বাধীনতা দিবস অফার', en: 'Independence Day Offer' },
        text: {
            bn: '২৬ মার্চ — স্বাধীনভাবে আয় করার দক্ষতা গড়ুন',
            en: '26 March: build the skills to earn independently',
        },
        points: [
            { bn: 'ফ্রিল্যান্সিং কোর্সে ২৬% ছাড়', en: '26% off freelancing courses' },
            { bn: 'ফ্রি মার্কেটপ্লেস প্রোফাইল রিভিউ', en: 'Free marketplace profile review' },
            { bn: 'লাইভ Q&A: প্রথম ক্লায়েন্ট পাওয়ার কৌশল', en: 'Live Q&A: how to land your first client' },
        ],
    },
    {
        id: 'boishakh',
        everyYear: { start: '04-12', end: '04-16' },
        photo: '/images/offers/boishakh.jpg',
        colors: ['#d62839', '#f08a24'],
        discount: 30,
        coupon: 'BOISHAKH',
        name: { bn: 'পহেলা বৈশাখ অফার', en: 'Pohela Boishakh Offer' },
        text: { bn: 'শুভ নববর্ষ — নতুন বছরে নতুন করে শুরু', en: 'Happy Bangla New Year: a fresh start' },
        points: [
            { bn: 'সব কোর্সে ৩০% ছাড়', en: '30% off every course' },
            { bn: 'বৈশাখী কিস্তি: ৩ ভাগে পেমেন্ট, কোনো চার্জ নেই', en: 'Pay in 3 instalments with no charge' },
            { bn: 'ভর্তির সাথে বৈশাখী গিফট', en: 'Boishakh gift with admission' },
        ],
    },
    {
        id: 'eidadha',
        dates: [
            { start: '2026-05-20', end: '2026-05-31' },
            { start: '2027-05-10', end: '2027-05-21' },
            { start: '2028-04-28', end: '2028-05-09' },
            { start: '2029-04-17', end: '2029-04-28' },
        ],
        photo: '/images/offers/eidadha.jpg',
        colors: ['#14915f', '#b8902a'],
        discount: 35,
        coupon: 'EIDADHA',
        name: { bn: 'ঈদুল আজহা অফার', en: 'Eid-ul-Adha Offer' },
        text: { bn: 'কোরবানির ঈদে ক্যারিয়ারের জন্য সেরা বিনিয়োগ', en: 'The best Eid investment: your career' },
        points: [
            { bn: 'সব কোর্সে ৩৫% ছাড়', en: '35% off every course' },
            { bn: 'ভিডিও কোর্স কিনলে আরেকটি ফ্রি', en: 'Buy a video course, get another free' },
            { bn: 'ঈদের ছুটিতে স্পেশাল বুটক্যাম্প', en: 'Special holiday bootcamp' },
        ],
    },
    {
        id: 'youth',
        everyYear: { start: '08-10', end: '08-14' },
        photo: '/images/offers/youth.jpg',
        colors: ['#1ba3e0', '#5b3fc4'],
        discount: 25,
        coupon: 'YOUTH25',
        name: { bn: 'আন্তর্জাতিক যুব দিবস অফার', en: 'International Youth Day Offer' },
        text: {
            bn: 'শিক্ষার্থীদের জন্য — স্টুডেন্ট আইডি দেখালেই অতিরিক্ত ছাড়',
            en: 'For students: show your student ID for an extra discount',
        },
        points: [
            { bn: 'শিক্ষার্থীদের জন্য ২৫% ছাড়', en: '25% off for students' },
            { bn: 'স্টুডেন্ট আইডিতে অতিরিক্ত ৫%', en: 'Extra 5% with a student ID' },
            { bn: 'ফ্রি ইন্টার্নশিপ গাইডলাইন সেশন', en: 'Free internship guidance session' },
        ],
    },
    {
        id: 'd1111',
        everyYear: { start: '11-11', end: '11-11' },
        photo: '/images/offers/d1111.jpg',
        colors: ['#ee6a2c', '#f2a20c'],
        discount: 45,
        isUpTo: true,
        coupon: 'PP1111',
        name: { bn: '১১.১১ ফ্ল্যাশ সেল', en: '11.11 Flash Sale' },
        text: { bn: 'মাত্র ২৪ ঘণ্টার মেগা ফ্ল্যাশ সেল', en: 'A 24-hour mega flash sale' },
        points: [
            { bn: 'সব কোর্সে ৪৫% পর্যন্ত ছাড়', en: 'Up to 45% off every course' },
            { bn: 'প্রথম ১১১ জনের জন্য অতিরিক্ত গিফট', en: 'Extra gift for the first 111 students' },
            { bn: 'রাত ১২টা থেকে রাত ১২টা পর্যন্ত', en: 'Midnight to midnight only' },
        ],
    },
    {
        id: 'blackfriday',
        dates: [
            { start: '2025-11-28', end: '2025-12-01' },
            { start: '2026-11-27', end: '2026-11-30' },
            { start: '2027-11-26', end: '2027-11-29' },
            { start: '2028-11-24', end: '2028-11-27' },
            { start: '2029-11-23', end: '2029-11-26' },
            { start: '2030-11-29', end: '2030-12-02' },
            { start: '2031-11-28', end: '2031-12-01' },
            { start: '2032-11-26', end: '2032-11-29' },
        ],
        photo: '/images/offers/blackfriday.jpg',
        colors: ['#0b1424', '#3b4252'],
        discount: 60,
        isUpTo: true,
        coupon: 'BLACKFRIDAY',
        name: { bn: 'ব্ল্যাক ফ্রাইডে মেগা সেল', en: 'Black Friday Mega Sale' },
        text: {
            bn: 'বছরের সবচেয়ে বড় ছাড় — চলবে সাইবার মানডে পর্যন্ত',
            en: 'The biggest discount of the year, through Cyber Monday',
        },
        points: [
            { bn: 'সব কোর্সে ৬০% পর্যন্ত ছাড়', en: 'Up to 60% off every course' },
            { bn: 'ভিডিও কোর্স মাত্র ৳৯৯৯ থেকে', en: 'Video courses from just ৳999' },
            { bn: 'যেকোনো ২টি কোর্সে লাইফটাইম অ্যাক্সেস', en: 'Lifetime access on any 2 courses' },
        ],
    },
    {
        id: 'd1212',
        everyYear: { start: '12-12', end: '12-12' },
        photo: '/images/offers/d1212.jpg',
        colors: ['#c13fb3', '#5b3fc4'],
        discount: 50,
        isUpTo: true,
        coupon: 'PP1212',
        name: { bn: '১২.১২ ফ্ল্যাশ সেল', en: '12.12 Flash Sale' },
        text: {
            bn: 'বছরের শেষ মেগা ফ্ল্যাশ সেল — শুধু একদিন',
            en: 'The last mega flash sale of the year, one day only',
        },
        points: [
            { bn: 'সব কোর্সে ৫০% পর্যন্ত ছাড়', en: 'Up to 50% off every course' },
            { bn: '১২টি কোর্সে স্পেশাল বান্ডেল প্রাইস', en: 'Special bundle price on 12 courses' },
            { bn: 'প্রতি ঘণ্টায় লাকি ড্র', en: 'Lucky draw every hour' },
        ],
    },
];
