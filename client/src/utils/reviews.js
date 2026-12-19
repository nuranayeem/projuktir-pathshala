import { studentReviews } from '../content/studentReviews';

export const ALL_COURSES = 0;

/* Reviews of one course, or getReviews(ALL_COURSES) */
export function getReviews(courseId) {
    if (courseId === ALL_COURSES) {
        return studentReviews;
    }
    return studentReviews.filter((review) => review.courseId === courseId);
}

/* Ids of the courses that have reviews, the course with the most reviews first */
export const reviewedCourseIds = [...new Set(studentReviews.map((review) => review.courseId))].sort(
    (a, b) => getReviews(b).length - getReviews(a).length
);
