import { useLanguage } from '../../../context/LanguageContext';
import { coursesPage } from '../../../content/coursesPage';
import Button from '../../../components/Button/Button';
import './CourseToolbar.css';

/* Bar above the courses: how many were found, the order, grid or list */
export default function CourseToolbar({ browser, onOpenFilters }) {
    const { t, formatNumber } = useLanguage();

    return (
        <div className="course-toolbar">
            <Button
                color="outline"
                size="small"
                iconFirst="fa-solid fa-sliders"
                className="open-filters-button"
                onClick={onOpenFilters}
            >
                {t(coursesPage.filters.title)}
            </Button>

            <p className="found-count">
                <b>{formatNumber(browser.foundCount)}</b>
                {t(coursesPage.found)}
            </p>

            <div className="course-toolbar-right">
                <label className="sort-box">
                    <i className="fa-solid fa-arrow-down-wide-short"></i>
                    <select value={browser.sort} onChange={(event) => browser.changeSort(event.target.value)}>
                        {coursesPage.sortOptions.map((option) => (
                            <option key={option.id} value={option.id}>
                                {t(option.text)}
                            </option>
                        ))}
                    </select>
                </label>

                <div className="view-buttons">
                    <button
                        type="button"
                        className={browser.view === 'grid' ? 'active' : ''}
                        aria-label={t(coursesPage.gridView)}
                        onClick={() => browser.changeView('grid')}
                    >
                        <i className="fa-solid fa-grip"></i>
                    </button>
                    <button
                        type="button"
                        className={browser.view === 'list' ? 'active' : ''}
                        aria-label={t(coursesPage.listView)}
                        onClick={() => browser.changeView('list')}
                    >
                        <i className="fa-solid fa-list"></i>
                    </button>
                </div>
            </div>
        </div>
    );
}
