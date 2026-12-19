import { useEffect, useRef, useState } from 'react';
import { createPortal } from 'react-dom';
import { useLanguage } from '../../../context/LanguageContext';
import { hero } from '../../../content/home/hero';
import { courseLink } from '../../../utils/courses';
import { searchCourses } from '../../../utils/courseSearch';
import { pageUrl } from '../../../utils/pageUrl';
import SearchDropdown from './SearchDropdown';

/* Search field of the hero. Course suggestions open under it while typing.
   Keyboard: up and down arrows choose a course, Enter opens it, Esc closes. */
export default function SearchBox() {
    const { t } = useLanguage();
    const formRef = useRef(null);
    const dropdownRef = useRef(null);

    const [query, setQuery] = useState('');
    const [isOpen, setIsOpen] = useState(false);
    const [activeIndex, setActiveIndex] = useState(-1); // course chosen with the arrow keys, -1 = none

    const search = searchCourses(query);

    // A click outside closes the suggestions
    useEffect(() => {
        function handleClick(event) {
            const isInForm = formRef.current.contains(event.target);
            const isInDropdown = dropdownRef.current?.contains(event.target);
            if (!isInForm && !isInDropdown) close();
        }

        document.addEventListener('click', handleClick);
        return () => document.removeEventListener('click', handleClick);
    }, []);

    function open() {
        setIsOpen(true);
        setActiveIndex(-1);
    }

    function close() {
        setIsOpen(false);
        setActiveIndex(-1);
    }

    function handleChange(event) {
        setQuery(event.target.value);
        open();
    }

    function handleKeyDown(event) {
        const count = search.courses.length;

        if (event.key === 'Escape') {
            close();
        } else if (event.key === 'ArrowDown') {
            event.preventDefault();
            if (isOpen) setActiveIndex((activeIndex + 1) % count);
            else open();
        } else if (event.key === 'ArrowUp' && isOpen) {
            event.preventDefault();
            setActiveIndex(activeIndex <= 0 ? count - 1 : activeIndex - 1);
        } else if (event.key === 'Enter' && isOpen && activeIndex >= 0) {
            event.preventDefault();
            window.location.href = pageUrl(courseLink(search.courses[activeIndex]));
        }
    }

    return (
        <>
            <form ref={formRef} className="hero-search" action={pageUrl('courses.html')} method="get">
                <i className="fa-solid fa-magnifying-glass"></i>
                <input
                    type="text"
                    name="q"
                    autoComplete="off"
                    role="combobox"
                    aria-expanded={isOpen}
                    placeholder={t(hero.search.placeholder)}
                    value={query}
                    onChange={handleChange}
                    onFocus={open}
                    onKeyDown={handleKeyDown}
                />
                <button type="submit" className="button button-red">
                    {t(hero.search.button)}
                </button>
            </form>

            {/* Placed directly in the page body, because the hero cuts off everything outside it */}
            {isOpen &&
                createPortal(
                    <SearchDropdown
                        dropdownRef={dropdownRef}
                        formRef={formRef}
                        query={query.trim()}
                        search={search}
                        activeIndex={activeIndex}
                    />,
                    document.body
                )}
        </>
    );
}
