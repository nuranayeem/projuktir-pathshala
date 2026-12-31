import { config } from '../config/env.js';
import { getPlaces } from '../content/places.js';
import { getSections } from '../content/sections.js';
import { Offer } from '../models/Offer.js';
import { Review } from '../models/Review.js';
import { Seminar } from '../models/Seminar.js';
import { Story } from '../models/Story.js';
import { getEduexContent } from './eduex.js';
import { getCourses, getList, getMentors, getPosts } from './lists.js';
import { getYouTubePhoto } from './youTube.js';

/* Everything the pages show: the sections and the lists */
export async function getSiteContent() {
    const [sections, places, courses, posts, mentors, reviews, stories, offers, seminars] = await Promise.all([
        getSections(),
        getPlaces(),
        getCourses(),
        getPosts(),
        getMentors(),
        ...[Review, Story, Offer, Seminar].map(getList),
    ]);
    const content = { sections, places, courses, posts, mentors, reviews, stories, offers, seminars };

    return completeStories(config.eduexUrl ? await addEduex(content) : content);
}

/* Every story with its category and picture. One without a category that is there is not shown */
function completeStories(content) {
    const { stories, courses, sections } = content;
    const isThere = (category) => sections.courseCategories.some(({ id }) => id === category);

    const complete = stories.map(({ courseId, ...story }) => {
        const course = courses.find(({ id }) => id === courseId);
        return {
            ...story,
            ...(course && { courseId }),
            category: isThere(story.category) ? story.category : course?.category,
            image: story.image || getYouTubePhoto(story.video),
        };
    });
    return { ...content, stories: complete.filter(({ category, image }) => category && image) };
}

/* The categories of EduEx, and nothing that points to a course that is not there any more */
async function addEduex(content) {
    const { courseCategories, blogCategories } = await getEduexContent();
    const { sections, courses, reviews, seminars } = content;
    const courseIds = new Set(courses.map(({ id }) => id));
    const hasCourse = ({ courseId }) => courseId === undefined || courseIds.has(courseId);

    // A course shows the details of its category for what it does not have itself
    const newCategories = courseCategories.filter(
        ({ id }) => !sections.categoryDetails.some((details) => details.id === id)
    );
    const emptyDetails = newCategories.map(({ id, name }) => ({
        id,
        description: name,
        learn: [],
        tools: [],
        modules: [],
        jobs: [],
    }));

    return {
        ...content,
        sections: {
            ...sections,
            courseCategories,
            blogCategories,
            categoryDetails: [...sections.categoryDetails, ...emptyDetails],
        },
        reviews: reviews.filter(hasCourse),
        seminars: seminars.map(({ courseId, ...seminar }) => ({
            ...seminar,
            ...(courseIds.has(courseId) && { courseId }),
        })),
    };
}
