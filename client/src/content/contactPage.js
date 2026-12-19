/* Contact page */

export const contactPage = {
    pageTitle: {
        bn: 'যোগাযোগ | প্রযুক্তির পাঠশালা ইনস্টিটিউট',
        en: 'Contact Us | Projuktir Pathshala Institute',
    },
    title: { bn: 'আমাদের সাথে', en: 'Get in' },
    titleHighlight: { bn: 'কথা বলুন', en: 'touch' },
};

export const contactForm = {
    label: { bn: 'মেসেজ পাঠান', en: 'Send a message' },
    title: { bn: 'আপনার প্রশ্নটি লিখে পাঠান', en: 'Write to us with your question' },
    text: {
        bn: 'নিচের ফর্মটি পূরণ করুন, আমাদের একজন কাউন্সেলর শীঘ্রই আপনাকে কল করবেন।',
        en: 'Fill in the form below and one of our counsellors will call you soon.',
    },
    name: { bn: 'আপনার নাম', en: 'Your name' },
    namePlaceholder: { bn: 'পূর্ণ নাম লিখুন', en: 'Enter your full name' },
    phone: { bn: 'মোবাইল নম্বর', en: 'Mobile number' },
    phonePlaceholder: { bn: '০১XXXXXXXXX', en: '01XXXXXXXXX' },
    email: { bn: 'ইমেইল', en: 'Email' },
    subject: { bn: 'বিষয়', en: 'Subject' },
    chooseSubject: { bn: 'বিষয় বেছে নিন', en: 'Choose a subject' },
    subjects: [
        { bn: 'কোর্স সম্পর্কে জানতে চাই', en: 'About a course' },
        { bn: 'ভর্তি ও পেমেন্ট', en: 'Admission & payment' },
        { bn: 'ফ্রি সেমিনার', en: 'Free seminar' },
        { bn: 'কর্পোরেট ট্রেনিং', en: 'Corporate training' },
        { bn: 'অন্যান্য', en: 'Other' },
    ],
    message: { bn: 'আপনার মেসেজ', en: 'Your message' },
    messagePlaceholder: {
        bn: 'কোন কোর্স বা বিষয়ে জানতে চান, লিখুন...',
        en: 'Tell us which course or topic you want to know about...',
    },
    button: { bn: 'মেসেজ পাঠান', en: 'Send a message' },
    note: { bn: 'আপনার তথ্য সম্পূর্ণ গোপন রাখা হবে।', en: 'Your information is kept completely private.' },
    errors: {
        empty: { bn: 'এই ঘরটি পূরণ করুন', en: 'Please fill in this field' },
        phone: { bn: 'সঠিক মোবাইল নম্বর লিখুন', en: 'Enter a valid mobile number' },
        email: { bn: 'সঠিক ইমেইল লিখুন', en: 'Enter a valid email' },
    },
    sentMessage: {
        bn: 'ধন্যবাদ! আপনার বার্তা পেয়েছি, শীঘ্রই যোগাযোগ করা হবে।',
        en: 'Thank you! We got your message and will contact you soon.',
    },
    wrongMessage: { bn: 'লাল চিহ্নিত ঘরগুলো ঠিক করুন', en: 'Please fix the fields marked in red' },
};

export const quickContact = {
    label: { bn: 'সরাসরি যোগাযোগ', en: 'Direct contact' },
    title: {
        bn: 'ফর্ম পূরণ করতে চান না? সরাসরি কথা বলুন',
        en: 'Rather not fill in a form? Talk to us directly',
    },
    callText: { bn: 'কল করুন', en: 'Call us' },
    callLink: 'tel:+8801733662435',
    items: [
        {
            color: 'blue',
            icon: 'fa-solid fa-square-phone',
            title: { bn: 'কল করুন', en: 'Call us' },
            value: { bn: '০১৭৩৩-৬৬২৪৩৫', en: '01733-662435' },
            link: 'tel:+8801733662435',
            morePhones: [
                { number: { bn: '০১৭৬৮-৫২৭৫০৬', en: '01768-527506' }, link: 'tel:+8801768527506' },
                { number: { bn: '০১৮৪১-৫১৬৩৫৩', en: '01841-516353' }, link: 'tel:+8801841516353' },
            ],
        },
        {
            color: 'green',
            icon: 'fa-brands fa-square-whatsapp',
            title: { bn: 'হোয়াটসঅ্যাপ', en: 'WhatsApp' },
            value: { bn: '০১৮০০-০০০০০০', en: '01800-000000' },
            link: 'https://wa.me/8801800000000',
            text: { bn: 'মেসেজ দিন, দ্রুত উত্তর পাবেন', en: 'Message us for a quick reply' },
        },
        {
            color: 'red',
            icon: 'fa-solid fa-envelope-open-text',
            title: { bn: 'ইমেইল করুন', en: 'Email us' },
            value: 'enroll@projuktirpathshalabd.com',
            isLong: true,
            link: 'mailto:enroll@projuktirpathshalabd.com',
            text: { bn: '২৪ ঘণ্টার মধ্যে উত্তর দেওয়া হয়', en: 'We reply within 24 hours' },
        },
        {
            color: 'orange',
            icon: 'fa-solid fa-map-location-dot',
            title: { bn: 'ক্যাম্পাসে আসুন', en: 'Visit our campus' },
            value: { bn: 'উত্তরা, ঢাকা', en: 'Uttara, Dhaka' },
            link: '/contact#map',
            text: {
                bn: 'ফ্ল্যাট ৬/এ, লেভেল ৭, বাড়ি ১০, রোড ০২, সেক্টর ০৬, উত্তরা, ঢাকা ১২৩০',
                en: 'Flat 6/A, Level 7, House 10, Road 02, Sector 06, Uttara, Dhaka 1230',
            },
        },
    ],
};

export const supportPhoto = {
    image: '/images/contact/support.jpg',
    imageText: { bn: 'প্রযুক্তির পাঠশালার সাপোর্ট টিম', en: 'Projuktir Pathshala support team' },
    title: { bn: 'সাপোর্ট টিম', en: 'Support team' },
    text: { bn: 'সবসময় আপনার পাশে', en: 'Always by your side' },
};

/* openHour and closeHour (24 hours) and closedDay (0 = Sunday, 5 = Friday) decide "Open now" or "Closed now" */
export const officeHours = {
    title: { bn: 'অফিস সময়', en: 'Office hours' },
    openHour: 10,
    closeHour: 20,
    closedDay: 5,
    open: { bn: 'এখন খোলা আছে', en: 'Open now' },
    closed: { bn: 'এখন বন্ধ', en: 'Closed now' },
    opensAt: { bn: 'খুলবে সকাল ১০টায়', en: 'Opens at 10 AM' },
    rows: [
        {
            days: { bn: 'শনিবার – বৃহস্পতিবার', en: 'Saturday – Thursday' },
            time: { bn: 'সকাল ১০টা – রাত ৮টা', en: '10 AM – 8 PM' },
        },
        { days: { bn: 'শুক্রবার', en: 'Friday' }, time: { bn: 'বন্ধ', en: 'Closed' }, isClosed: true },
        { days: { bn: 'অনলাইন সাপোর্ট', en: 'Online support' }, time: { bn: 'প্রতিদিন', en: 'Every day' } },
    ],
};

export const socialMediaTitle = { bn: 'সোশ্যাল মিডিয়ায় আমরা', en: 'Find us on social media' };

export const campusMap = {
    title: { bn: 'আমাদের ক্যাম্পাস', en: 'Our campus' },
    text: {
        bn: 'উত্তরা সেক্টর ০৬-এ আমাদের আধুনিক ক্লাসরুম ও কম্পিউটার ল্যাব। আসার আগে কল করে নিলে কাউন্সেলর আপনার জন্য অপেক্ষা করবেন।',
        en: 'Our modern classrooms and computer lab are in Uttara Sector 06. Call before you come and a counsellor will be waiting for you.',
    },
    map: 'https://maps.google.com/maps?q=Sector%206%2C%20Uttara%2C%20Dhaka%201230&z=15&output=embed',
    name: { bn: 'প্রযুক্তির পাঠশালা ইনস্টিটিউট', en: 'Projuktir Pathshala Institute' },
    address: {
        bn: 'ফ্ল্যাট ৬/এ, লেভেল ৭, বাড়ি ১০, রোড ০২, সেক্টর ০৬, উত্তরা, ঢাকা ১২৩০',
        en: 'Flat 6/A, Level 7, House 10, Road 02, Sector 06, Uttara, Dhaka 1230',
    },
    button: {
        text: { bn: 'দিকনির্দেশনা নিন', en: 'Get directions' },
        link: 'https://www.google.com/maps/dir/?api=1&destination=Sector%206%2C%20Uttara%2C%20Dhaka%201230',
    },
};
