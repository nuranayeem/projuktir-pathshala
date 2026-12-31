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
    summaryTitle: { bn: 'অর্ডারের হিসাব', en: 'Order Summary' },
    regularPrice: { bn: 'রেগুলার ফি', en: 'Regular Fee' },
    saving: { bn: 'ছাড়', en: 'Discount' },
    coupon: { bn: 'কুপন', en: 'Coupon' },
    total: { bn: 'মোট', en: 'Total' },
    checkoutButton: { bn: 'চেকআউটে যান', en: 'Go to checkout' },
    moreCourses: { bn: 'আরও কোর্স দেখুন', en: 'Add more courses' },
};

/* cash and eps: server/src/utils/eps.js. services: what the page of EPS can take, from the picture of EPS */
export const checkoutPage = {
    pageTitle: {
        bn: 'চেকআউট | প্রযুক্তির পাঠশালা ইনস্টিটিউট',
        en: 'Checkout | Projuktir Pathshala Institute',
    },
    title: { bn: 'চেকআউট', en: 'Checkout' },
    studentTitle: { bn: 'শিক্ষার্থীর তথ্য', en: 'Student Details' },
    name: { bn: 'পুরো নাম', en: 'Full Name' },
    phone: { bn: 'মোবাইল নম্বর', en: 'Mobile Number' },
    paymentTitle: { bn: 'পেমেন্ট', en: 'Payment' },
    chooseMethod: { bn: 'কীভাবে পেমেন্ট করবেন?', en: 'How will you pay?' },
    noMethod: {
        bn: 'এখন কোনো পেমেন্ট চালু নেই। একটু পরে আবার চেষ্টা করুন, অথবা হটলাইনে কল করুন।',
        en: 'No payment is open right now. Please try again later, or call our hotline.',
    },
    paymentMethods: [
        {
            id: 'cash',
            name: { bn: 'ক্যাশ পেমেন্ট', en: 'Cash Payment' },
            text: {
                bn: 'ক্যাম্পাসে এসে নগদ টাকা দিন। টাকা পাওয়ার পর আমাদের টিম ভর্তি নিশ্চিত করবে।',
                en: 'Pay in cash at our campus. Our team confirms your admission after that.',
            },
            logo: '/images/payment/cash.png',
            color: '#137a38',
            button: { bn: 'অর্ডার সম্পন্ন করুন', en: 'Place Order' },
        },
        {
            id: 'bkash',
            name: { bn: 'বিকাশ পেমেন্ট', en: 'bKash Payment' },
            text: {
                bn: 'বিকাশের নিরাপদ পেজে আপনার বিকাশ নম্বর থেকে পেমেন্ট করুন। ভর্তি সাথে সাথে নিশ্চিত হবে।',
                en: 'Pay from your bKash number on the secure page of bKash. Your admission is confirmed at once.',
            },
            logo: '/images/payment/bkash.png',
            color: '#e2136e',
            button: { bn: 'বিকাশ দিয়ে পেমেন্ট করুন', en: 'Pay with bKash' },
        },
        {
            id: 'eps',
            name: { bn: 'অনলাইন পেমেন্ট (EPS)', en: 'Online Payment (EPS)' },
            text: {
                bn: 'কার্ড বা মোবাইল ব্যাংকিং দিয়ে EPS এর নিরাপদ পেজে পেমেন্ট করুন। ভর্তি সাথে সাথে নিশ্চিত হবে।',
                en: 'Pay by card or mobile banking on the secure page of EPS. Your admission is confirmed at once.',
            },
            logo: '/images/payment/eps.png',
            color: '#e2202c',
            button: { bn: 'EPS দিয়ে পেমেন্ট করুন', en: 'Pay with EPS' },
            services: [
                { name: 'Visa', image: '/images/payment/visa.png' },
                { name: 'Mastercard', image: '/images/payment/mastercard.png' },
                { name: 'American Express', image: '/images/payment/amex.png' },
                { name: 'DBBL Nexus', image: '/images/payment/dbbl-nexus.png' },
                { name: 'CellFin', image: '/images/payment/cellfin.png' },
                { name: 'Rocket', image: '/images/payment/rocket.png' },
                { name: 'bKash', image: '/images/payment/bkash.png' },
                { name: 'tap', image: '/images/payment/tap-wallet.png' },
                { name: 'Meghna Pay', image: '/images/payment/meghna-pay.png' },
                { name: 'Nagad', image: '/images/payment/nagad.png' },
                { name: 'Islami Bank mCash', image: '/images/payment/mcash.png' },
                { name: 'Upay', image: '/images/payment/upay.png' },
                { name: 'OK Wallet', image: '/images/payment/ok-wallet.png' },
            ],
        },
    ],
    testNote: {
        bn: 'টেস্ট মোড: এখানে আসল টাকা কাটা হবে না।',
        en: 'Test mode: no real money is taken.',
    },
    servicesTitle: { bn: 'EPS এ যেগুলো দিয়ে পেমেন্ট করা যায়', en: 'You can pay on EPS with' },
    paymentFailed: {
        bn: 'পেমেন্টটি সম্পন্ন হয়নি। আবার চেষ্টা করুন, অথবা ক্যাশ পেমেন্ট বেছে নিন।',
        en: 'The payment was not completed. Please try again, or choose cash payment.',
    },
    couponPlaceholder: { bn: 'কুপন কোড', en: 'Coupon Code' },
    couponButton: { bn: 'ব্যবহার করুন', en: 'Apply' },
    couponRemove: { bn: 'কুপন বাদ দিন', en: 'Remove the coupon' },
    orderButton: { bn: 'অর্ডার সম্পন্ন করুন', en: 'Place Order' },
    terms: { bn: 'অর্ডার করলে আপনি এগুলো মেনে নিচ্ছেন:', en: 'By placing the order you agree to:' },
    termsLinks: [
        { text: { bn: 'শর্তাবলি', en: 'Terms & Conditions' }, link: '/legal/terms' },
        { text: { bn: 'রিফান্ড পলিসি', en: 'Refund Policy' }, link: '/legal/refund' },
    ],
    errors: {
        name: { bn: 'আপনার নাম লিখুন', en: 'Write your name' },
        phone: { bn: 'সঠিক মোবাইল নম্বর লিখুন', en: 'Enter a valid mobile number' },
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
    thanksCash: {
        bn: 'ক্যাম্পাসে এসে ক্যাশ পেমেন্ট করুন। টাকা পাওয়ার পর আমাদের টিম ভর্তি নিশ্চিত করবে।',
        en: 'Please pay in cash at our campus. Our team confirms your admission after that.',
    },
    thanksConfirmed: {
        bn: 'আপনার ভর্তি নিশ্চিত হয়েছে। ক্লাস শুরুর বিস্তারিত আমাদের টিম জানিয়ে দেবে।',
        en: 'Your admission is confirmed. Our team will tell you how the classes start.',
    },
    order: { bn: 'অর্ডার', en: 'Order' },
    pending: { bn: 'পেমেন্ট যাচাই চলছে', en: 'Checking the payment' },
    waitsForCash: { bn: 'ক্যাশ পেমেন্ট বাকি', en: 'Waiting for cash payment' },
    confirmed: { bn: 'ভর্তি নিশ্চিত', en: 'Confirmed' },
    cancelled: { bn: 'বাতিল', en: 'Cancelled' },
    cancelledText: {
        bn: 'এই অর্ডারটি বাতিল হয়েছে। সাহায্যের জন্য হটলাইনে কল করুন।',
        en: 'This order was cancelled. Please call our hotline for help.',
    },
    empty: { bn: 'এখনো কোনো কোর্স নেননি', en: 'You have no courses yet' },
    emptyText: { bn: 'আজই একটি কোর্স দিয়ে শুরু করুন।', en: 'Start with a course today.' },
};
