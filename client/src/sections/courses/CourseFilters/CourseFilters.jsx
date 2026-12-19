import { useLanguage } from '../../../context/LanguageContext';
import { courseCategories, courseTypes } from '../../../content/courses';
import { coursesPage } from '../../../content/coursesPage';
import { countCourses } from '../../../utils/courses';
import SmartLink from '../../../components/SmartLink/SmartLink';
import CheckOption from './CheckOption';
import './CourseFilters.css';

/* Desktop: a box on the left. Tablets and phones: a side panel (isOpen). */
export default function CourseFilters({ browser, isOpen, onClose }) {
    const { t, formatNumber } = useLanguage();
    const { filters, changeFilters, toggleInFilter, resetFilters } = browser;
    const text = coursesPage.filters;

    // Free courses are chosen with the price, not with the type
    const types = courseTypes.filter((type) => type.id !== 'free');

    return (
        <>
            <aside className={isOpen ? 'filters open' : 'filters'}>
                <div className="filters-heading">
                    <h3>
                        <i className="fa-solid fa-sliders"></i> {t(text.title)}
                    </h3>
                    <button type="button" className="filters-reset" onClick={resetFilters}>
                        <i className="fa-solid fa-rotate-left"></i> {t(text.reset)}
                    </button>
                    <button
                        type="button"
                        className="filters-close"
                        aria-label={t(text.close)}
                        onClick={onClose}
                    >
                        <i className="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div className="filter-group">
                    <h4>{t(text.type)}</h4>
                    <div className="filter-options">
                        {types.map((type) => (
                            <CheckOption
                                key={type.id}
                                text={t(type.name)}
                                dotColor={type.color}
                                count={formatNumber(countCourses('type', type.id))}
                                isChecked={filters.types.includes(type.id)}
                                onChange={() => toggleInFilter('types', type.id)}
                            />
                        ))}
                    </div>
                </div>

                <div className="filter-group">
                    <h4>{t(text.price)}</h4>
                    <div className="price-buttons">
                        {text.prices.map((price) => (
                            <button
                                key={price.id}
                                type="button"
                                className={filters.price === price.id ? 'active' : ''}
                                onClick={() => changeFilters({ price: price.id })}
                            >
                                {t(price.text)}
                            </button>
                        ))}
                    </div>
                </div>

                <div className="filter-group">
                    <h4>{t(text.rating)}</h4>
                    <div className="filter-options">
                        {text.ratings.map((rating) => (
                            <label key={rating.lowest} className="filter-option">
                                <input
                                    type="radio"
                                    name="rating"
                                    checked={filters.rating === rating.lowest}
                                    onChange={() => changeFilters({ rating: rating.lowest })}
                                />
                                <span className="filter-circle"></span>
                                {rating.lowest > 0 && <i className="fa-solid fa-star"></i>}
                                {t(rating.text)}
                            </label>
                        ))}
                    </div>
                </div>

                <div className="filter-group">
                    <h4>{t(text.category)}</h4>
                    <div className="filter-options scrolling">
                        {courseCategories.map((category) => (
                            <CheckOption
                                key={category.id}
                                text={t(category.name)}
                                count={formatNumber(countCourses('category', category.id))}
                                isChecked={filters.categories.includes(category.id)}
                                onChange={() => toggleInFilter('categories', category.id)}
                            />
                        ))}
                    </div>
                </div>

                <div className="filters-help">
                    <i className="fa-solid fa-headset"></i>
                    <div>
                        <b>{t(text.help.title)}</b>
                        <SmartLink link={text.help.link}>{t(text.help.phone)}</SmartLink>
                    </div>
                </div>
            </aside>

            {/* Dark cover behind the side panel */}
            <div className={isOpen ? 'filters-cover visible' : 'filters-cover'} onClick={onClose}></div>
        </>
    );
}
