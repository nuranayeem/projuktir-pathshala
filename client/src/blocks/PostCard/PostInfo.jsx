import { useLanguage } from '../../context/LanguageContext';
import { blogPage } from '../../content/blog/pageText';
import { getDateText } from '../../utils/dates';

/* Date of a post and how long it takes to read */
export default function PostInfo({ post }) {
    const { t, toDigits } = useLanguage();

    return (
        <div className="post-info">
            <span>
                <i className="fa-regular fa-calendar"></i> {t(getDateText(post.date))}
            </span>
            <span>
                <i className="fa-regular fa-clock"></i> {toDigits(post.minutes)} {t(blogPage.minutes)}
            </span>
        </div>
    );
}
