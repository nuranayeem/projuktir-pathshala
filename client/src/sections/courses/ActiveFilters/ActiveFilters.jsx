import { useLanguage } from '../../../context/LanguageContext';
import { coursesPage } from '../../../content/coursesPage';
import { findCategory, findType } from '../../../utils/courses';
import './ActiveFilters.css';

/* The chosen filters as small labels. The cross removes one of them. */
export default function ActiveFilters({ browser }) {
    const { t } = useLanguage();
    const { filters, changeFilters, toggleInFilter, resetFilters } = browser;
    const text = coursesPage.active;
    const labels = [];

    if (filters.query) {
        labels.push({
            text: `${t(text.search)}: “${filters.query}”`,
            remove: () => changeFilters({ query: '' }),
        });
    }

    filters.categories.forEach((id) => {
        labels.push({
            text: t(findCategory(id)?.name),
            remove: () => toggleInFilter('categories', id),
        });
    });

    filters.types.forEach((id) => {
        labels.push({
            text: t(findType(id)?.name),
            remove: () => toggleInFilter('types', id),
        });
    });

    if (filters.price !== 'all') {
        labels.push({
            text: t(text[filters.price]),
            remove: () => changeFilters({ price: 'all' }),
        });
    }

    if (filters.rating > 0) {
        labels.push({
            text: `${filters.rating}+ ${t(text.rating)}`,
            remove: () => changeFilters({ rating: 0 }),
        });
    }

    if (labels.length === 0) {
        return null;
    }

    return (
        <div className="active-filters">
            {labels.map((label) => (
                <span key={label.text} className="active-filter">
                    {label.text}
                    <button type="button" aria-label="remove" onClick={label.remove}>
                        ✕
                    </button>
                </span>
            ))}

            {labels.length > 1 && (
                <button type="button" className="clear-filters" onClick={resetFilters}>
                    {t(text.clearAll)}
                </button>
            )}
        </div>
    );
}
