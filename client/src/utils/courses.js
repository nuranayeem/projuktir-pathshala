import { courses, courseCategories, courseTypes } from '../content/courses';

export function findCourse(id) {
    return courses.find((course) => course.id === id);
}

export function findCategory(id) {
    return courseCategories.find((category) => category.id === id);
}

export function findType(id) {
    return courseTypes.find((type) => type.id === id);
}

export function courseLink(course) {
    return `course.html?id=${course.id}`;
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
