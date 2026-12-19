import { fillSections } from './sections';

/* The content that comes from the server. The website fills it before a page is drawn
   (layout/Website), so every page can use it like a normal list:

   import { courses } from './siteData';

   What a course, a post … has in it: server/src/models
   The texts of the sections: sections.js */
export const sections = {};
export const courses = [];
export const blogPosts = [];
export const mentors = [];
export const studentReviews = [];
export const studentStories = [];
export const seasonalOffers = [];
export const seminars = [];

let filledWith = null;
const updates = []; // see whenFilled()

/* data: the answer of GET /api/content */
export function fillSiteData(data) {
    if (data === filledWith) return;
    filledWith = data;

    for (const key of Object.keys(sections)) delete sections[key];
    Object.assign(sections, data.sections);
    fillSections(sections);

    replaceAll(courses, data.courses);
    replaceAll(blogPosts, data.posts);
    replaceAll(mentors, data.mentors);
    replaceAll(studentReviews, data.reviews);
    replaceAll(studentStories, data.stories);
    replaceAll(seasonalOffers, data.offers);
    replaceAll(seminars, data.seminars);

    updates.forEach((update) => update());
}

/* For a value made from the content once, outside a component. It runs again when new content comes.
   let errors;
   whenFilled(() => (errors = signInPage.errors)); */
export function whenFilled(update) {
    updates.push(update);
    if (filledWith) update();
}

function replaceAll(list, items) {
    list.splice(0, list.length, ...items);
}
