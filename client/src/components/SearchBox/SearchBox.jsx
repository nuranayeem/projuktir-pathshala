import { useEffect, useRef, useState } from 'react';
import { createPortal } from 'react-dom';
import { useNavigate } from '../../router/router';
import { courseLink } from '../../utils/courses';
import { searchCourses } from '../../utils/courseSearch';
import SearchDropdown from './SearchDropdown';
import './SearchBox.css';

/* Search field. Course suggestions open under it while typing.
   Keyboard: up and down arrows choose a course, Enter opens it, Esc closes.

   query          typed text
   onQueryChange  gets the new text while typing
   onSearch       runs when the visitor wants to see all results */
export default function SearchBox({ placeholder, buttonText, query, onQueryChange, onSearch }) {
    const navigate = useNavigate();
    const formRef = useRef(null);
    const dropdownRef = useRef(null);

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
        onQueryChange(event.target.value);
        open();
    }

    function showAllResults(event) {
        event.preventDefault();
        close();
        onSearch();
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
            navigate(courseLink(search.courses[activeIndex]));
        }
    }

    return (
        <>
            <form ref={formRef} className="search-box" onSubmit={showAllResults}>
                <i className="fa-solid fa-magnifying-glass"></i>
                <input
                    type="text"
                    autoComplete="off"
                    role="combobox"
                    aria-expanded={isOpen}
                    placeholder={placeholder}
                    value={query}
                    onChange={handleChange}
                    onFocus={open}
                    onKeyDown={handleKeyDown}
                />
                <button type="submit" className="button button-red">
                    {buttonText}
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
                        onShowAll={showAllResults}
                    />,
                    document.body
                )}
        </>
    );
}
