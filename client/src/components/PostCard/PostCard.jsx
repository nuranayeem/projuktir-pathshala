import { useLanguage } from '../../context/LanguageContext';
import { blogPage } from '../../content/blog/pageText';
import { findAuthor, findPostCategory, postLink } from '../../utils/blog';
import SmartLink from '../SmartLink/SmartLink';
import PostInfo from './PostInfo';
import './PostCard.css';

/* order  number of the card in the list, the cards appear one after another */
export default function PostCard({ post, order = 0 }) {
    const { t } = useLanguage();
    const category = findPostCategory(post.category);
    const author = findAuthor(post);
    const link = postLink(post);

    return (
        <article className="post-card" style={{ animationDelay: `${(order % 6) * 60}ms` }}>
            <SmartLink link={link} className="post-card-photo">
                <img src={post.image} alt={t(post.title)} loading="lazy" />
                <span className="post-card-category">
                    <i className={category.icon}></i> {t(category.name)}
                </span>
            </SmartLink>

            <div className="post-card-body">
                <PostInfo post={post} />
                <h3>
                    <SmartLink link={link}>{t(post.title)}</SmartLink>
                </h3>
                <p>{t(post.excerpt)}</p>

                <div className="post-card-bottom">
                    <span className="post-author">
                        <img src={author.image} alt="" loading="lazy" />
                        {t(author.name)}
                    </span>
                    <SmartLink link={link} className="post-card-link">
                        {t(blogPage.readMore)} <i className="fa-solid fa-arrow-right"></i>
                    </SmartLink>
                </div>
            </div>
        </article>
    );
}
