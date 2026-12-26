/* The texts, links, pictures and videos of every section. They come from the server and can be
   changed in the dashboard. What a section has in it: server/src/content

   import { hero } from '../../../content/sections';

   They are filled by fillSiteData() in siteData.js before a page is drawn. */

// Every page
export let tickerItems,
    logo,
    menuItems,
    headerPhones,
    headerText,
    languages,
    socialLinks,
    footer,
    siteTitle,
    siteDescription,
    homeLinkText,
    searchText,
    courseCardText,
    formText;

// Home
export let hero,
    aboutUs,
    numbers,
    winterOffer,
    courseFeatures,
    categories,
    seminars,
    newCourses,
    successStories,
    learningApp,
    reviews,
    mentors,
    approvals,
    whoCanJoin,
    careerPaths,
    partners,
    newSkills,
    liveClass,
    faq,
    callToAction,
    sisterConcerns,
    paymentMethods,
    latestBlog;

// All courses
export let coursesPage, courseCategories, courseTypes;

// Course details
export let pageText,
    categoryDetails,
    sectionTabs,
    overview,
    curriculum,
    batches,
    requirements,
    courseMentor,
    career,
    courseReviews,
    courseFaq,
    enrollCard,
    seminarText,
    sampleSeminarTitle,
    studentVideos,
    toolLogos;

// Seminar
export let seminarPage, seminarForm;

// Offers
export let offersPage;

// About us
export let aboutPage, mission, whyUs, howWeTeach, approvalList, freeCounselling;

// Contact
export let contactPage, quickContact, contactForm, supportPhoto, officeHours, socialMediaTitle, campusMap;

// Blog
export let blogPage,
    postPage,
    blogCategories,
    popularPosts,
    blogSidebar,
    counselling,
    coursePromo,
    followUs,
    newsletter,
    commentText;

// A wrong address (404)
export let notFoundPage;

// Mentors, reviews and stories
export let mentorsPage, mentorProfile, joinAsMentor, reviewsPage, storiesPage, storyText;

// Cart and checkout
export let cartPage, checkoutPage, ordersPage;

// Sign in
export let signInPage, loginForm, signUpForm, forgotPasswordForm, resetPasswordForm, signedIn, welcomePanel, dashboardPage;

// Policies
export let legalPages, legalText;

/* sections: the "sections" of GET /api/content
   One line for each name: the finished website (next build) keeps the names up to date only so,
   not with ({ a, b } = sections) */
export function fillSections(sections) {
    // Every page
    tickerItems = sections.tickerItems;
    logo = sections.logo;
    menuItems = sections.menuItems;
    headerPhones = sections.headerPhones;
    headerText = sections.headerText;
    languages = sections.languages;
    socialLinks = sections.socialLinks;
    footer = sections.footer;
    siteTitle = sections.siteTitle;
    siteDescription = sections.siteDescription;
    homeLinkText = sections.homeLinkText;
    searchText = sections.searchText;
    courseCardText = sections.courseCardText;
    formText = sections.formText;

    // Home
    hero = sections.hero;
    aboutUs = sections.aboutUs;
    numbers = sections.numbers;
    winterOffer = sections.winterOffer;
    courseFeatures = sections.courseFeatures;
    categories = sections.categories;
    seminars = sections.seminars;
    newCourses = sections.newCourses;
    successStories = sections.successStories;
    learningApp = sections.learningApp;
    reviews = sections.reviews;
    mentors = sections.mentors;
    approvals = sections.approvals;
    whoCanJoin = sections.whoCanJoin;
    careerPaths = sections.careerPaths;
    partners = sections.partners;
    newSkills = sections.newSkills;
    liveClass = sections.liveClass;
    faq = sections.faq;
    callToAction = sections.callToAction;
    sisterConcerns = sections.sisterConcerns;
    paymentMethods = sections.paymentMethods;
    latestBlog = sections.latestBlog;

    // All courses
    coursesPage = sections.coursesPage;
    courseCategories = sections.courseCategories;
    courseTypes = sections.courseTypes;

    // Course details
    pageText = sections.pageText;
    categoryDetails = sections.categoryDetails;
    sectionTabs = sections.sectionTabs;
    overview = sections.overview;
    curriculum = sections.curriculum;
    batches = sections.batches;
    requirements = sections.requirements;
    courseMentor = sections.courseMentor;
    career = sections.career;
    courseReviews = sections.courseReviews;
    courseFaq = sections.courseFaq;
    enrollCard = sections.enrollCard;
    seminarText = sections.seminarText;
    sampleSeminarTitle = sections.sampleSeminarTitle;
    studentVideos = sections.studentVideos;
    toolLogos = sections.toolLogos;

    // Seminar
    seminarPage = sections.seminarPage;
    seminarForm = sections.seminarForm;

    // Offers
    offersPage = sections.offersPage;

    // About us
    aboutPage = sections.aboutPage;
    mission = sections.mission;
    whyUs = sections.whyUs;
    howWeTeach = sections.howWeTeach;
    approvalList = sections.approvalList;
    freeCounselling = sections.freeCounselling;

    // Contact
    contactPage = sections.contactPage;
    quickContact = sections.quickContact;
    contactForm = sections.contactForm;
    supportPhoto = sections.supportPhoto;
    officeHours = sections.officeHours;
    socialMediaTitle = sections.socialMediaTitle;
    campusMap = sections.campusMap;

    // Blog
    blogPage = sections.blogPage;
    postPage = sections.postPage;
    blogCategories = sections.blogCategories;
    popularPosts = sections.popularPosts;
    blogSidebar = sections.blogSidebar;
    counselling = sections.counselling;
    coursePromo = sections.coursePromo;
    followUs = sections.followUs;
    newsletter = sections.newsletter;
    commentText = sections.commentText;

    // Mentors, reviews and stories
    mentorsPage = sections.mentorsPage;
    mentorProfile = sections.mentorProfile;
    joinAsMentor = sections.joinAsMentor;
    reviewsPage = sections.reviewsPage;
    storiesPage = sections.storiesPage;
    storyText = sections.storyText;

    // Cart and checkout
    cartPage = sections.cartPage;
    checkoutPage = sections.checkoutPage;
    ordersPage = sections.ordersPage;

    // Sign in
    signInPage = sections.signInPage;
    loginForm = sections.loginForm;
    signUpForm = sections.signUpForm;
    forgotPasswordForm = sections.forgotPasswordForm;
    resetPasswordForm = sections.resetPasswordForm;
    signedIn = sections.signedIn;
    welcomePanel = sections.welcomePanel;
    dashboardPage = sections.dashboardPage;

    notFoundPage = sections.notFoundPage;

    // Policies
    legalPages = sections.legalPages;
    legalText = sections.legalText;
}
