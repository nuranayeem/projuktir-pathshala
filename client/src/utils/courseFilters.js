import { courses } from '../content/siteData';
import { matchesSearch } from './courseSearch';

/* The courses that fit all chosen filters (see hooks/useCourseFilters.js) */
export function filterCourses({ query, categories, types, price, rating }) {
    return courses.filter((course) => {
        const isFree = course.price === 0;

        if (categories.length > 0 && !categories.includes(course.category)) return false;
        if (types.length > 0 && !types.includes(course.type)) return false;
        if (price === 'free' && !isFree) return false;
        if (price === 'paid' && isFree) return false;
        if (course.rating < rating) return false;

        return matchesSearch(course, query);
    });
}

const SORT_RULES = {
    popular: (a, b) => b.students - a.students,
    rating: (a, b) => b.rating - a.rating || b.reviews - a.reviews,
    newest: (a, b) => b.addedOrder - a.addedOrder,
    low: (a, b) => a.price - b.price,
    high: (a, b) => b.price - a.price,
};

export function sortCourses(list, sort) {
    return [...list].sort(SORT_RULES[sort]);
}
