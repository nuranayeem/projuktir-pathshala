import { useLanguage } from '../../../context/LanguageContext';
import { blogCategories } from '../../../content/blog/posts';
import { blogSidebar } from '../../../content/blog/pageText';
import { categoryLink, countPosts } from '../../../utils/blog';
import SmartLink from '../../../components/SmartLink/SmartLink';
import SidebarBox from './SidebarBox';

/* A click on the active category shows all posts again */
export default function CategoryList({ activeId }) {
    const { t, toDigits } = useLanguage();

    return (
        <SidebarBox icon="fa-solid fa-layer-group" title={t(blogSidebar.categories)}>
            <ul className="sidebar-categories">
                {blogCategories.map((category) => {
                    const isActive = category.id === activeId;

                    return (
                        <li key={category.id}>
                            <SmartLink
                                link={isActive ? '/blog' : categoryLink(category.id)}
                                className={isActive ? 'active' : ''}
                            >
                                <i className={category.icon}></i>
                                {t(category.name)}
                                <span>{toDigits(countPosts(category.id))}</span>
                            </SmartLink>
                        </li>
                    );
                })}
            </ul>
        </SidebarBox>
    );
}
