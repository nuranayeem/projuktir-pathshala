import { useLanguage } from '../../../context/LanguageContext';
import { searchText } from '../../../content/searchText';
import { courseLink, findCategory, findType } from '../../../utils/courses';
import { splitWords } from '../../../utils/courseSearch';
import SmartLink from '../../../blocks/SmartLink/SmartLink';

/* One course in the search suggestions */
export default function SearchItem({ course, query, isActive }) {
    const { t, toDigits, formatNumber } = useLanguage();
    const category = findCategory(course.category);
    const type = findType(course.type);
    const smallImage = course.image.replace('w=800', 'w=160');

    return (
        <SmartLink link={courseLink(course)} className={isActive ? 'search-item active' : 'search-item'}>
            <img src={smallImage} alt="" />

            <span className="search-item-text">
                <b>{markWords(course.title, query)}</b>
                <small>
                    <i className={category.icon}></i>
                    {t(category.name)}
                    <em style={{ color: type.color }}>{t(type.name)}</em>
                </small>
            </span>

            <span className="search-item-price">
                {course.price === 0 ? (
                    <span className="free">{t(searchText.free)}</span>
                ) : (
                    <span>৳{formatNumber(course.price)}</span>
                )}
                <small>
                    <i className="fa-solid fa-star"></i> {toDigits(course.rating)}
                </small>
            </span>
        </SmartLink>
    );
}

/* Marks the typed words inside the course title */
function markWords(title, query) {
    const words = splitWords(query).filter((word) => word.length >= 2);

    if (words.length === 0) {
        return title;
    }

    // split() with ( ) also keeps the found words: every second part is a typed word
    const parts = title.split(new RegExp(`(${words.join('|')})`, 'i'));
    return parts.map((part, index) => (index % 2 === 1 ? <mark key={index}>{part}</mark> : part));
}
