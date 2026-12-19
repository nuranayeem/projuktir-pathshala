import { useLanguage } from '../../../context/LanguageContext';
import { blogPage } from '../../../content/blog/pageText';
import Button from '../../../components/Button/Button';
import PostCard from '../../../components/PostCard/PostCard';
import './PostList.css';

/* count      how many posts were found, together with the featured one
   onShowAll  for the button that is shown when nothing is found */
export default function PostList({ posts, count, onShowAll }) {
    const { t, toDigits } = useLanguage();

    return (
        <div>
            <div className="blog-count">
                <span>
                    <b>{toDigits(count)}</b>
                    {t(blogPage.found)}
                </span>
            </div>

            <div className="post-grid">
                {posts.map((post, index) => (
                    <PostCard key={post.id} post={post} order={index} />
                ))}
            </div>

            {count === 0 && (
                <div className="blog-empty">
                    <i className="fa-regular fa-face-frown"></i>
                    <p>{t(blogPage.empty)}</p>
                    <Button onClick={onShowAll}>{t(blogPage.showAllPosts)}</Button>
                </div>
            )}
        </div>
    );
}
