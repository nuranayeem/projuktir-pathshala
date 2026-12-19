import { useEffect, useRef, useState } from 'react';
import { useLanguage } from '../../../context/LanguageContext';
import { courseCategories } from '../../../content/courses';
import { courses } from '../../../content/siteData';
import { coursesPage } from '../../../content/coursesPage';
import { countCourses } from '../../../utils/courses';
import Container from '../../../components/Container/Container';
import './CategoryStrip.css';

const SMALLEST_BUTTON = 210;
const GAP = 10;
const WHEEL_PAUSE = 450; // one mouse wheel move = one button

/* Row of category buttons. Arrows and the mouse wheel slide it left and right. */
export default function CategoryStrip({ browser }) {
    const { t, formatNumber } = useLanguage();
    const listRef = useRef(null);
    const [visibleButtons, setVisibleButtons] = useState(6);
    const [canSlide, setCanSlide] = useState({ left: false, right: false });

    const chosen = browser.filters.categories;

    function checkArrows() {
        const list = listRef.current;
        const end = list.scrollWidth - list.clientWidth;
        setCanSlide({ left: list.scrollLeft > 2, right: list.scrollLeft < end - 2 });
    }

    // Only whole buttons are shown: count how many fit in the row
    useEffect(() => {
        const list = listRef.current;

        const observer = new ResizeObserver(() => {
            const count = Math.floor((list.clientWidth + GAP) / (SMALLEST_BUTTON + GAP));
            setVisibleButtons(Math.max(1, count));
        });

        observer.observe(list);
        return () => observer.disconnect();
    }, []);

    useEffect(checkArrows, [visibleButtons]);

    /* Slides by a number of buttons, a minus number goes left */
    function slide(buttonCount) {
        const list = listRef.current;
        const buttonWidth = list.firstElementChild.getBoundingClientRect().width + GAP;
        const current = Math.round(list.scrollLeft / buttonWidth);
        list.scrollTo({ left: (current + buttonCount) * buttonWidth, behavior: 'smooth' });
    }

    // The mouse wheel moves the row and not the page
    useEffect(() => {
        const list = listRef.current;
        let isPaused = false;

        function handleWheel(event) {
            const isSideways = Math.abs(event.deltaX) > Math.abs(event.deltaY);
            const everythingFits = list.scrollWidth <= list.clientWidth;
            if (isSideways || everythingFits) return;

            event.preventDefault();
            if (isPaused) return;

            slide(event.deltaY > 0 ? 1 : -1);
            isPaused = true;
            setTimeout(() => (isPaused = false), WHEEL_PAUSE);
        }

        list.addEventListener('wheel', handleWheel, { passive: false });
        return () => list.removeEventListener('wheel', handleWheel);
    }, []);

    return (
        <section className="category-strip">
            <Container>
                <div className="category-strip-box">
                    <button
                        type="button"
                        className="category-strip-arrow"
                        aria-label="Previous categories"
                        disabled={!canSlide.left}
                        onClick={() => slide(-visibleButtons)}
                    >
                        <i className="fa-solid fa-chevron-left"></i>
                    </button>

                    <div
                        ref={listRef}
                        className="category-strip-list"
                        style={{ '--visible-buttons': visibleButtons }}
                        onScroll={checkArrows}
                    >
                        <CategoryButton
                            icon="fa-solid fa-layer-group"
                            name={t(coursesPage.allCourses)}
                            count={formatNumber(courses.length)}
                            isActive={chosen.length === 0}
                            onClick={() => browser.changeFilters({ categories: [] })}
                        />

                        {courseCategories.map((category) => (
                            <CategoryButton
                                key={category.id}
                                icon={category.icon}
                                name={t(category.name)}
                                count={formatNumber(countCourses('category', category.id))}
                                isActive={chosen.length === 1 && chosen[0] === category.id}
                                onClick={() => browser.changeFilters({ categories: [category.id] })}
                            />
                        ))}
                    </div>

                    <button
                        type="button"
                        className="category-strip-arrow"
                        aria-label="Next categories"
                        disabled={!canSlide.right}
                        onClick={() => slide(visibleButtons)}
                    >
                        <i className="fa-solid fa-chevron-right"></i>
                    </button>
                </div>
            </Container>
        </section>
    );
}

function CategoryButton({ icon, name, count, isActive, onClick }) {
    return (
        <button
            type="button"
            className={isActive ? 'category-button active' : 'category-button'}
            title={name}
            onClick={onClick}
        >
            <i className={icon}></i>
            <span className="category-button-name">{name}</span>
            <span className="category-button-count">{count}</span>
        </button>
    );
}
