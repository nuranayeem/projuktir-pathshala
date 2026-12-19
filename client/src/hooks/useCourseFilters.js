import { useState } from 'react';
import { saveItem, useBrowserState } from '../context/BrowserContext';
import { useSearchParams } from '../router/router';
import { filterCourses, sortCourses } from '../utils/courseFilters';

const COURSES_AT_ONCE = 9;
const COURSES_PER_CLICK = 6;

const VIEW_KEY = 'pp-view'; // the visitor's choice stays in the browser

const NO_FILTERS = {
    query: '', // typed text
    categories: [], // ids, for example ['web', 'design']
    types: [], // ids, for example ['live']
    price: 'all', // 'all', 'paid' or 'free'
    rating: 0, // lowest rating
};

/* The address can already hold filters: /courses?q=seo, ?cat=web, ?type=live or ?type=free */
function readAddress(params) {
    const category = params.get('cat');
    const type = params.get('type');

    return {
        ...NO_FILTERS,
        query: params.get('q') || '',
        categories: category ? [category] : [],
        types: type && type !== 'free' ? [type] : [],
        price: type === 'free' ? 'free' : 'all',
    };
}

/* Everything the all courses page needs: the chosen filters and the courses that fit */
export function useCourseFilters() {
    const [params] = useSearchParams();
    const [filters, setFilters] = useState(() => readAddress(params));
    const [sort, setSort] = useState('popular');
    const [view, setView] = useBrowserState((storage) => storage.getItem(VIEW_KEY) || 'grid'); // or 'list'
    const [visibleCount, setVisibleCount] = useState(COURSES_AT_ONCE);

    const foundCourses = sortCourses(filterCourses(filters), sort);

    /* changeFilters({ price: 'free' }) changes one filter, the others stay */
    function changeFilters(changes) {
        setFilters({ ...filters, ...changes });
        setVisibleCount(COURSES_AT_ONCE);
    }

    /* toggleInFilter('categories', 'web') adds "web", or removes it when it is already there */
    function toggleInFilter(name, id) {
        const list = filters[name];
        const newList = list.includes(id) ? list.filter((item) => item !== id) : [...list, id];
        changeFilters({ [name]: newList });
    }

    function changeSort(newSort) {
        setSort(newSort);
        setVisibleCount(COURSES_AT_ONCE);
    }

    function changeView(newView) {
        setView(newView);
        saveItem(VIEW_KEY, newView);
    }

    return {
        filters,
        changeFilters,
        toggleInFilter,
        resetFilters: () => changeFilters(NO_FILTERS),
        sort,
        changeSort,
        view,
        changeView,
        foundCount: foundCourses.length,
        visibleCourses: foundCourses.slice(0, visibleCount),
        hasMore: foundCourses.length > visibleCount,
        showMore: () => setVisibleCount(visibleCount + COURSES_PER_CLICK),
    };
}
