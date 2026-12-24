/* Cart, checkout and the orders of a student */

export const cartPage = {
    pageTitle: { bn: 'কার্ট | প্রযুক্তির পাঠশালা ইনস্টিটিউট', en: 'Cart | Projuktir Pathshala Institute' },
    title: { bn: 'আপনার', en: 'Your' },
    titleHighlight: { bn: 'কার্ট', en: 'Cart' },
    empty: { bn: 'আপনার কার্ট খালি', en: 'Your cart is empty' },
    emptyText: {
        bn: 'পছন্দের কোর্স খুলে "এখনই ভর্তি হোন" চাপুন, কোর্সটি এখানে চলে আসবে।',
        en: 'Open a course you like and press "Enroll Now" to see it here.',
    },
    coursesButton: { bn: 'কোর্সগুলো দেখুন', en: 'Browse courses' },
    remove: { bn: 'কার্ট থেকে বাদ দিন', en: 'Remove from cart' },
    free: { bn: 'ফ্রি', en: 'FREE' },
    summaryTitle: { bn: 'অর্ডারের হিসাব', en: 'Order summary' },
    regularPrice: { bn: 'রেগুলার ফি', en: 'Regular fee' },
    saving: { bn: 'ছাড়', en: 'Discount' },
    coupon: { bn: 'কুপন', en: 'Coupon' },
    total: { bn: 'মোট', en: 'Total' },
    checkoutButton: { bn: 'চেকআউটে যান', en: 'Go to checkout' },
    moreCourses: { bn: 'আরও কোর্স দেখুন', en: 'Add more courses' },
};

/* The students send money to the numbers of paymentMethods: check every digit */
export const checkoutPage = {
    pageTitle: {
        bn: 'চেকআউট | প্রযুক্তির পাঠশালা ইনস্টিটিউট',
        en: 'Checkout | Projuktir Pathshala Institute',
    },
    title: { bn: 'চেকআউট', en: 'Checkout' },
    studentTitle: { bn: 'শিক্ষার্থীর তথ্য', en: 'Student details' },
    name: { bn: 'পুরো নাম', en: 'Full name' },
    phone: { bn: 'মোবাইল নম্বর', en: 'Mobile number' },
    paymentTitle: { bn: 'পেমেন্ট', en: 'Payment' },
    chooseMethod: { bn: 'কোন মাধ্যমে টাকা পাঠাবেন?', en: 'How will you send the money?' },
    paymentMethods: [
        {
            id: 'bkash',
            name: { bn: 'বিকাশ', en: 'bKash' },
            logo: '/images/payment/bkash.png',
            color: '#e2136e',
            number: '01XXX-XXXXXX',
        },
        {
            id: 'nagad',
            name: { bn: 'নগদ', en: 'Nagad' },
            logo: '/images/payment/nagad.png',
            color: '#e8590c',
            number: '01XXX-XXXXXX',
        },
        {
            id: 'rocket',
            name: { bn: 'রকেট', en: 'Rocket' },
            logo: '/images/payment/rocket.png',
            color: '#8c3494',
            number: '01XXX-XXXXXX',
        },
    ],
    steps: [
        {
            bn: '{method} অ্যাপ থেকে নিচের নম্বরে {total} "Send Money" করুন।',
            en: 'Use "Send Money" in your {method} app to send {total} to the number below.',
        },
        {
            bn: 'টাকা পাঠানোর পর যে Transaction ID (TrxID) পাবেন, সেটি নিচের ঘরে লিখুন।',
            en: 'Then write the Transaction ID (TrxID) you get in the field below.',
        },
    ],
    copy: { bn: 'নম্বর কপি করুন', en: 'Copy the number' },
    copied: { bn: 'নম্বর কপি হয়েছে', en: 'Number copied' },
    sender: { bn: 'যে নম্বর থেকে পাঠিয়েছেন', en: 'The number you sent it from' },
    transactionId: { bn: 'Transaction ID (TrxID)', en: 'Transaction ID (TrxID)' },
    couponPlaceholder: { bn: 'কুপন কোড', en: 'Coupon code' },
    couponButton: { bn: 'ব্যবহার করুন', en: 'Apply' },
    couponRemove: { bn: 'কুপন বাদ দিন', en: 'Remove the coupon' },
    orderButton: { bn: 'অর্ডার সম্পন্ন করুন', en: 'Place order' },
    terms: { bn: 'অর্ডার করলে আপনি এগুলো মেনে নিচ্ছেন:', en: 'By placing the order you agree to:' },
    termsLinks: [
        { text: { bn: 'শর্তাবলি', en: 'Terms & Conditions' }, link: '/legal/terms' },
        { text: { bn: 'রিফান্ড পলিসি', en: 'Refund Policy' }, link: '/legal/refund' },
    ],
    errors: {
        name: { bn: 'আপনার নাম লিখুন', en: 'Write your name' },
        phone: { bn: 'সঠিক মোবাইল নম্বর লিখুন', en: 'Enter a valid mobile number' },
        transactionId: { bn: 'সঠিক TrxID লিখুন', en: 'Enter the correct TrxID' },
    },
};

export const ordersPage = {
    pageTitle: {
        bn: 'আমার কোর্স ও অর্ডার | প্রযুক্তির পাঠশালা ইনস্টিটিউট',
        en: 'My courses and orders | Projuktir Pathshala Institute',
    },
    title: { bn: 'আমার কোর্স ও', en: 'My Courses &' },
    titleHighlight: { bn: 'অর্ডার', en: 'Orders' },
    thanks: { bn: 'ধন্যবাদ! আপনার অর্ডার পেয়েছি', en: 'Thank you! We have your order' },
    thanksPending: {
        bn: 'আমাদের টিম পেমেন্ট মিলিয়ে দেখে ভর্তি নিশ্চিত করবে। এই পেজেই অবস্থা দেখতে পারবেন।',
        en: 'Our team will check the payment and confirm your admission. You can follow it on this page.',
    },
    thanksConfirmed: {
        bn: 'আপনার ভর্তি নিশ্চিত হয়েছে। ক্লাস শুরুর বিস্তারিত আমাদের টিম জানিয়ে দেবে।',
        en: 'Your admission is confirmed. Our team will tell you how the classes start.',
    },
    order: { bn: 'অর্ডার', en: 'Order' },
    pending: { bn: 'পেমেন্ট যাচাই চলছে', en: 'Checking the payment' },
    confirmed: { bn: 'ভর্তি নিশ্চিত', en: 'Confirmed' },
    cancelled: { bn: 'বাতিল', en: 'Cancelled' },
    cancelledText: {
        bn: 'পেমেন্টটি মেলানো যায়নি। সাহায্যের জন্য হটলাইনে কল করুন।',
        en: 'We could not find the payment. Please call our hotline for help.',
    },
    empty: { bn: 'এখনো কোনো কোর্স নেননি', en: 'You have no courses yet' },
    emptyText: { bn: 'আজই একটি কোর্স দিয়ে শুরু করুন।', en: 'Start with a course today.' },
};
