import { useLanguage } from '../../../context/LanguageContext';
import { blogSidebar } from '../../../content/blog/pageText';
import { getPopularPosts, postLink } from '../../../utils/blog';
import { getDateText } from '../../../utils/dates';
import SmartLink from '../../../components/SmartLink/SmartLink';
import SidebarBox from './SidebarBox';

export default function PopularPosts({ openPostId }) {
    const { t } = useLanguage();

    return (
        <SidebarBox icon="fa-solid fa-fire" title={t(blogSidebar.popularPosts)}>
            <ul className="sidebar-posts">
                {getPopularPosts(openPostId).map((post) => (
                    <li key={post.id}>
                        <SmartLink link={postLink(post)}>
                            <img src={post.image} alt="" loading="lazy" />
                            <span>
                                <b>{t(post.title)}</b>
                                <small>
                                    <i className="fa-regular fa-calendar"></i> {t(getDateText(post.date))}
                                </small>
                            </span>
                        </SmartLink>
                    </li>
                ))}
            </ul>
        </SidebarBox>
    );
}
