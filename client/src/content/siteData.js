import { callApi } from '../utils/api';

/* The lists that come from the database. main.jsx fills them once, before the website opens,
   so every page can use them like a normal list:

   import { courses } from '../content/siteData';

   What a course, a post … has in it: server/src/models */
export const courses = [];
export const blogPosts = [];
export const mentors = [];
export const studentReviews = [];
export const studentStories = [];
export const seasonalOffers = [];

export async function loadSiteData() {
    const data = await callApi('GET', '/content');

    courses.push(...data.courses);
    blogPosts.push(...data.posts);
    mentors.push(...data.mentors);
    studentReviews.push(...data.reviews);
    studentStories.push(...data.stories);
    seasonalOffers.push(...data.offers);
}
