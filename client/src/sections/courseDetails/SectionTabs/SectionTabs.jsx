import { useLanguage } from '../../../context/LanguageContext';
import { sectionTabs } from '../../../content/sections';
import { useActiveId } from '../../../hooks/useActiveId';
import { isShown } from '../../../utils/places';
import { scrollToId } from '../../../utils/scrollToId';
import './SectionTabs.css';

/* The section of every tab (server/src/content/layout.js) */
const SECTIONS = { mentor: 'courseMentor', reviews: 'courseReviews', faq: 'courseFaq' };

/* Tabs that stay on top. The tab of the block on the screen is blue. */
export default function SectionTabs() {
    const { t } = useLanguage();
    const tabs = sectionTabs.filter(({ id }) => isShown(`courseDetails.${SECTIONS[id] || id}`));
    const activeId = useActiveId(
        tabs.map((tab) => tab.id),
        180
    );

    return (
        <nav className="section-tabs">
            {tabs.map((tab) => (
                <a
                    key={tab.id}
                    href={`#${tab.id}`}
                    className={tab.id === activeId ? 'active' : ''}
                    onClick={scrollToId}
                >
                    {t(tab.text)}
                </a>
            ))}
        </nav>
    );
}
