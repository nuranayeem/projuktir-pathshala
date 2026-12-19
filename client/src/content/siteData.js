import { callApi } from '../services/api';

/* The content that comes from the server. main.jsx fills it once, before the website opens,
   so every page can use it like a normal list:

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

export async function loadSiteData() {
    const data = await callApi('GET', '/content');

    Object.assign(sections, data.sections);
    courses.push(...data.courses);
    blogPosts.push(...data.posts);
    mentors.push(...data.mentors);
    studentReviews.push(...data.reviews);
    studentStories.push(...data.stories);
    seasonalOffers.push(...data.offers);
    seminars.push(...data.seminars);
}
