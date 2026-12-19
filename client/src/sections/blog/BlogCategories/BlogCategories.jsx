import { useLanguage } from '../../../context/LanguageContext';
import { blogCategories } from '../../../content/blog/posts';
import { blogPosts } from '../../../content/siteData';
import { blogPage } from '../../../content/blog/pageText';
import { countPosts } from '../../../utils/blog';
import './BlogCategories.css';

/* Buttons under the title. activeId is '' for all posts, and null when no button is blue. */
export default function BlogCategories({ activeId, onChange }) {
    const { t, toDigits } = useLanguage();

    const buttons = [
        { id: '', icon: 'fa-solid fa-layer-group', name: blogPage.allPosts, count: blogPosts.length },
        ...blogCategories.map((category) => ({ ...category, count: countPosts(category.id) })),
    ];

    return (
        <div className="blog-categories">
            {buttons.map((button) => (
                <button
                    key={button.id}
                    type="button"
                    className={button.id === activeId ? 'blog-category active' : 'blog-category'}
                    onClick={() => onChange(button.id)}
                >
                    <i className={button.icon}></i>
                    <span className="blog-category-name">{t(button.name)}</span>
                    <span className="blog-category-count">{toDigits(button.count)}</span>
                </button>
            ))}
        </div>
    );
}
