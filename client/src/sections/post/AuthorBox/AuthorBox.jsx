import { useLanguage } from '../../../context/LanguageContext';
import { postPage } from '../../../content/blog/pageText';
import { findAuthor } from '../../../utils/blog';
import './AuthorBox.css';

export default function AuthorBox({ post }) {
    const { t } = useLanguage();
    const author = findAuthor(post);

    return (
        <div className="author-box">
            <img src={author.image} alt={t(author.name)} />
            <div>
                <small>{t(postPage.writtenBy)}</small>
                <h4>{t(author.name)}</h4>
                <span className="author-role">{t(author.role)}</span>
                <p>{t(author.about)}</p>
            </div>
        </div>
    );
}
