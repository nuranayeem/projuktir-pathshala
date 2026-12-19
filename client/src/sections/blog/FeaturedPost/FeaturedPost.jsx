import { useLanguage } from '../../../context/LanguageContext';
import { blogPage } from '../../../content/blog/pageText';
import { findAuthor, findPostCategory, postLink } from '../../../utils/blog';
import Button from '../../../components/Button/Button';
import PostInfo from '../../../components/PostCard/PostInfo';
import SmartLink from '../../../components/SmartLink/SmartLink';
import './FeaturedPost.css';

export default function FeaturedPost({ post }) {
    const { t } = useLanguage();
    const category = findPostCategory(post.category);
    const author = findAuthor(post);
    const link = postLink(post);

    return (
        <article className="featured-post">
            <SmartLink link={link} className="featured-post-photo">
                <img src={post.image} alt={t(post.title)} />
                <span className="featured-post-badge">
                    <i className="fa-solid fa-star"></i> {t(blogPage.featured)}
                </span>
            </SmartLink>

            <div className="featured-post-body">
                <span className="featured-post-category">
                    <i className={category.icon}></i> {t(category.name)}
                </span>
                <h2>
                    <SmartLink link={link}>{t(post.title)}</SmartLink>
                </h2>
                <p>{t(post.excerpt)}</p>
                <PostInfo post={post} />

                <div className="featured-post-bottom">
                    <span className="post-author">
                        <img src={author.image} alt="" />
                        <span>
                            {t(author.name)}
                            <small>{t(author.role)}</small>
                        </span>
                    </span>
                    <Button link={link} icon="fa-solid fa-arrow-right">
                        {t(blogPage.readMore)}
                    </Button>
                </div>
            </div>
        </article>
    );
}
