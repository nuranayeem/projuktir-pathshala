import { useLayoutEffect, useRef, useState } from 'react';
import { useLanguage } from '../../../context/LanguageContext';
import { searchText } from '../../../content/searchText';
import SmartLink from '../../../blocks/SmartLink/SmartLink';
import SearchItem from './SearchItem';
import './SearchDropdown.css';

const PHONE_WIDTH = 720;
const SPACE_UNDER_FORM = 10;

/* Course suggestions under the search field.
   "search" is the answer of searchCourses() in utils/courseSearch.js */
export default function SearchDropdown({ dropdownRef, formRef, query, search, activeIndex }) {
    const { t, toDigits } = useLanguage();
    const listRef = useRef(null);
    const [place, setPlace] = useState({});
    const [listHeight, setListHeight] = useState();
    const [hasMore, setHasMore] = useState(false); // more courses below, reached by scrolling

    // Stand exactly under the search field, with the same width
    useLayoutEffect(() => {
        function findPlace() {
            const form = formRef.current.getBoundingClientRect();
            setPlace({
                left: form.left + window.scrollX,
                top: form.bottom + window.scrollY + SPACE_UNDER_FORM,
                width: form.width,
            });
        }

        findPlace();
        window.addEventListener('resize', findPlace);
        return () => window.removeEventListener('resize', findPlace);
    }, []);

    // Show 5 courses (3 on phones), the others by scrolling
    useLayoutEffect(() => {
        const list = listRef.current;
        const visibleCount = window.innerWidth <= PHONE_WIDTH ? 3 : 5;

        if (list.children.length > visibleCount) {
            const lastVisible = list.children[visibleCount - 1];
            setListHeight(lastVisible.offsetTop + lastVisible.offsetHeight - list.offsetTop + 8);
            setHasMore(true);
        } else {
            setListHeight(undefined);
            setHasMore(false);
        }
        list.scrollTop = 0;
    }, [query, place.width]);

    // Keep the course chosen with the arrow keys on the screen
    useLayoutEffect(() => {
        listRef.current.children[activeIndex]?.scrollIntoView({ block: 'nearest' });
    }, [activeIndex]);

    function handleScroll() {
        const list = listRef.current;
        setHasMore(list.scrollHeight - list.scrollTop - list.clientHeight > 4);
    }

    const heading = search.result === 'nothing' ? searchText.popular : searchText[search.result];

    return (
        <div
            ref={dropdownRef}
            className="search-dropdown"
            style={place}
            onMouseDown={(event) => event.preventDefault()} // the typing cursor stays in the field
        >
            {search.result === 'nothing' && (
                <p className="search-note">
                    <i className="fa-regular fa-lightbulb"></i>
                    {t(searchText.nothing).replace('{query}', () => query)}
                </p>
            )}

            {search.categories.length > 0 && (
                <div className="search-categories">
                    <span>{t(searchText.categories)}:</span>
                    {search.categories.map((category) => (
                        <SmartLink key={category.id} link={`courses.html?cat=${category.id}`}>
                            <i className={category.icon}></i>
                            {t(category.name)}
                        </SmartLink>
                    ))}
                </div>
            )}

            <div className="search-heading">
                {t(heading).replace('{number}', toDigits(search.courses.length))}
            </div>

            <div
                ref={listRef}
                className={hasMore ? 'search-list has-more' : 'search-list'}
                style={{ maxHeight: listHeight }}
                onScroll={handleScroll}
            >
                {search.courses.map((course, index) => (
                    <SearchItem
                        key={course.id}
                        course={course}
                        query={query}
                        isActive={index === activeIndex}
                    />
                ))}
            </div>

            <div className="search-footer">
                <span>{t(searchText.keyboardHint)}</span>
                {query && (
                    <SmartLink
                        link={`courses.html?q=${encodeURIComponent(query)}`}
                        className="search-all-link"
                    >
                        {t(searchText.allResults)}
                        <i className="fa-solid fa-arrow-right"></i>
                    </SmartLink>
                )}
            </div>
        </div>
    );
}
