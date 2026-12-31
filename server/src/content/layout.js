import { catalog } from './catalog.js';

/* The website as the dashboard shows it: the header, every page from top to bottom, the footer.

   path      the address of the page
   title     the section and field with the title for Google. Without it the page has no SEO form
   canHide   the page can be hidden or deleted. The others are needed to buy a course and to sign in
   parts     a section, "*" behind it: it can be hidden or deleted too
             "list:reviews" is a list with its own forms (docs/dashboard-api.md) */
const NAMES = new Map(catalog.flatMap(({ sections }) => sections.map(({ id, name }) => [id, name])));

function group(id, icon, bn, en, { parts, ...more }) {
    return {
        id,
        icon: `fa-solid fa-${icon}`,
        name: { bn, en },
        ...more,
        parts: parts
            .trim()
            .split(/\s+/)
            .map((text) => {
                if (text.startsWith('list:')) return { list: text.slice(5) };
                const partId = text.replace('*', '');
                return { id: partId, name: NAMES.get(partId), canHide: text.endsWith('*') };
            }),
    };
}

export const layout = [
    group('header', 'window-maximize', 'হেডার', 'Header', {
        parts: 'tickerItems* logo menuItems headerPhones* headerText languages*',
    }),
    group('home', 'house', 'হোম পেজ', 'Home page', {
        path: '/',
        title: 'siteTitle',
        parts: `hero* aboutUs* numbers* winterOffer* courseFeatures* categories* seminars* newCourses*
            successStories* learningApp* reviews* mentors* approvals* whoCanJoin* careerPaths* partners*
            newSkills* liveClass* faq* callToAction* sisterConcerns* paymentMethods* latestBlog*`,
    }),
    group('courses', 'graduation-cap', 'সকল কোর্স', 'All courses', {
        path: '/courses',
        title: 'coursesPage.pageTitle',
        parts: `list:course list:course-category coursesPage courseCategories courseTypes partners*
            sisterConcerns* paymentMethods*`,
    }),
    group('courseDetails', 'book-open', 'কোর্সের বিস্তারিত', 'Course details', {
        path: '/courses/…',
        parts: `pageText sectionTabs* overview* curriculum* batches* requirements* courseMentor* career*
            courseReviews* courseFaq* enrollCard seminarText* studentVideos* categoryDetails
            sampleSeminarTitle toolLogos partners* sisterConcerns* paymentMethods*`,
    }),
    group('batches', 'calendar-check', 'আপকামিং ব্যাচ', 'Upcoming batches', {
        path: '/batches',
        title: 'batchesPage.pageTitle',
        canHide: true,
        parts: 'list:batches batchesPage batches',
    }),
    group('offers', 'tags', 'অফার', 'Offers', {
        path: '/offers',
        title: 'offersPage.pageTitle',
        canHide: true,
        parts: 'list:offers offersPage partners* sisterConcerns* paymentMethods*',
    }),
    group('seminar', 'chalkboard-user', 'আপকামিং সেমিনার', 'Upcoming seminars', {
        path: '/seminars',
        title: 'seminarsPage.pageTitle',
        canHide: true,
        parts: 'list:seminars seminarsPage seminarPage seminarForm',
    }),
    group('about', 'building-columns', 'আমাদের সম্পর্কে', 'About us', {
        path: '/about',
        title: 'aboutPage.pageTitle',
        canHide: true,
        parts: `aboutPage aboutUs* mission* numbers* whyUs* howWeTeach* approvalList* freeCounselling*
            partners* sisterConcerns*`,
    }),
    group('contact', 'envelope', 'যোগাযোগ', 'Contact', {
        path: '/contact',
        title: 'contactPage.pageTitle',
        canHide: true,
        parts: `contactPage contactForm* quickContact* supportPhoto* officeHours* socialMediaTitle* campusMap*
            partners* sisterConcerns* paymentMethods*`,
    }),
    group('blog', 'newspaper', 'ব্লগ', 'Blog', {
        path: '/blog',
        title: 'blogPage.pageTitle',
        canHide: true,
        parts: `list:post list:blog-category blogPage postPage blogCategories blogSidebar popularPosts* coursePromo*
            counselling* followUs* commentText* newsletter* partners* sisterConcerns* paymentMethods*`,
    }),
    group('mentors', 'user-tie', 'মেন্টর', 'Mentors', {
        path: '/mentors',
        title: 'mentorsPage.pageTitle',
        canHide: true,
        parts: 'list:mentor mentorsPage mentorProfile joinAsMentor*',
    }),
    group('reviews', 'star', 'রিভিউ', 'Reviews', {
        path: '/reviews',
        title: 'reviewsPage.pageTitle',
        canHide: true,
        parts: 'list:reviews reviewsPage',
    }),
    group('stories', 'trophy', 'সফলতার গল্প', 'Success stories', {
        path: '/success-stories',
        title: 'storiesPage.pageTitle',
        canHide: true,
        parts: 'list:stories storiesPage storyText',
    }),
    group('cart', 'cart-shopping', 'কার্ট ও চেকআউট', 'Cart and checkout', {
        path: '/cart',
        parts: 'cartPage checkoutPage ordersPage',
    }),
    group('signIn', 'right-to-bracket', 'সাইন ইন', 'Sign in', {
        path: '/sign-in',
        title: 'signInPage.pageTitle',
        parts: 'signInPage loginForm signUpForm forgotPasswordForm resetPasswordForm signedIn welcomePanel dashboardPage',
    }),
    group('legal', 'scale-balanced', 'পলিসি', 'Policies', {
        path: '/legal/…',
        parts: 'legalPages legalText',
    }),
    group('texts', 'font', 'ছোট লেখা', 'Small texts', {
        parts: 'searchText courseCardText formText homeLinkText notFoundPage',
    }),
    group('footer', 'window-maximize fa-flip-vertical', 'ফুটার', 'Footer', {
        parts: 'footer* socialLinks*',
    }),
];

/* What the SEO form of the home page changes, so these two have no row of their own */
export const seoSections = ['siteTitle', 'siteDescription'];

/* "home", "home.hero" … : everything that can be hidden or deleted */
export const hideablePlaces = layout.flatMap(({ id, canHide, parts }) => [
    ...(canHide ? [id] : []),
    ...parts.filter((part) => part.canHide).map((part) => `${id}.${part.id}`),
]);
