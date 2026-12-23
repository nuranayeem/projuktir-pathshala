import { useLanguage } from '../../../context/LanguageContext';
import { postPage } from '../../../content/sections';
import { useActiveId } from '../../../hooks/useActiveId';
import { scrollToId } from '../../../utils/scrollToId';
import SidebarBox from '../../blog/BlogSidebar/SidebarBox';
import './PostContents.css';

/* The part on the screen is blue in the list */
export default function PostContents({ post }) {
    const { t } = useLanguage();
    const ids = post.parts.map((part, index) => `part-${index + 1}`);
    const activeId = useActiveId(ids, 160);

    if (post.parts.length === 0) return null;

    return (
        <SidebarBox icon="fa-solid fa-list-ul" title={t(postPage.contents)} className="post-contents">
            <ol>
                {post.parts.map((part, index) => (
                    <li key={index}>
                        <a
                            href={`#${ids[index]}`}
                            className={ids[index] === activeId ? 'active' : ''}
                            onClick={scrollToId}
                        >
                            {t(part.title)}
                        </a>
                    </li>
                ))}
            </ol>
        </SidebarBox>
    );
}
