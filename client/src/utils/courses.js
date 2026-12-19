import { categoryDetails, courseCategories, courseTypes } from '../content/sections';
import { courses } from '../content/siteData';

export function findCourse(id) {
    return courses.find((course) => course.id === id);
}

export function findCategory(id) {
    return courseCategories.find((category) => category.id === id);
}

export function findType(id) {
    return courseTypes.find((type) => type.id === id);
}

/* What the course teaches: { description, learn, tools, modules, jobs }.
   What the course does not have itself comes from its category. */
export function getCourseDetails(course) {
    const details = categoryDetails.find((item) => item.id === course.category);
    return { ...details, ...course.details };
}

export function courseLink(course) {
    return `/courses/${course.id}`;
}

/* countCourses('category', 'web') or countCourses('type', 'live') */
export function countCourses(field, id) {
    return courses.filter((course) => course[field] === id).length;
}

/* Discount in percent, 0 when there is none */
export function getDiscount(course) {
    if (course.price === 0 || course.oldPrice <= course.price) {
        return 0;
    }
    return Math.round((1 - course.price / course.oldPrice) * 100);
}

/* Recorded and free courses have no batches: they start at any time */
export function isSelfPaced(course) {
    return course.type === 'video' || course.type === 'free';
}

/* Three more courses: first from the same category, then the most popular ones */
export function getRelatedCourses(course) {
    const others = courses.filter((item) => item.id !== course.id);
    const sameCategory = others.filter((item) => item.category === course.category);
    const popular = others
        .filter((item) => item.category !== course.category)
        .sort((a, b) => b.students - a.students);

    return [...sameCategory, ...popular].slice(0, 3);
}

/* The paid courses with the most students */
export function getPopularCourses(count) {
    return courses
        .filter((course) => course.price > 0)
        .sort((a, b) => b.students - a.students)
        .slice(0, count);
}

/* How many percent gave five, four, three, two and one star.
   Calculated from the average until there are real reviews. */
export function getRatingShares(course) {
    const five = Math.min(95, Math.round((course.rating - 4) * 85));
    return [five, Math.max(0, 94 - five), 4, 1, 1];
}
