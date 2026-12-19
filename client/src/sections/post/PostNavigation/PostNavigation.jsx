import { useLanguage } from '../../../context/LanguageContext';
import { postPage } from '../../../content/blog/pageText';
import { newestPosts, postLink } from '../../../utils/blog';
import SmartLink from '../../../components/SmartLink/SmartLink';
import './PostNavigation.css';

export default function PostNavigation({ post }) {
    const { t } = useLanguage();
    const position = newestPosts.indexOf(post);
    const olderPost = newestPosts[position + 1];
    const newerPost = newestPosts[position - 1];

    return (
        <nav className="post-navigation">
            {/* The empty span keeps the other link in its own column */}
            {olderPost ? (
                <SmartLink link={postLink(olderPost)}>
                    <small>
                        <i className="fa-solid fa-arrow-left"></i> {t(postPage.previousPost)}
                    </small>
                    <b>{t(olderPost.title)}</b>
                </SmartLink>
            ) : (
                <span></span>
            )}

            {newerPost && (
                <SmartLink link={postLink(newerPost)} className="next-post">
                    <small>
                        {t(postPage.nextPost)} <i className="fa-solid fa-arrow-right"></i>
                    </small>
                    <b>{t(newerPost.title)}</b>
                </SmartLink>
            )}
        </nav>
    );
}
