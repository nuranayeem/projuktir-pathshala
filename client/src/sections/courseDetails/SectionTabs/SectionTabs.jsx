import { useLanguage } from '../../../context/LanguageContext';
import { sectionTabs } from '../../../content/courseDetails/pageText';
import { useActiveId } from '../../../hooks/useActiveId';
import { scrollToId } from '../../../utils/scrollToId';
import './SectionTabs.css';

/* Tabs that stay on top. The tab of the block on the screen is blue. */
export default function SectionTabs() {
    const { t } = useLanguage();
    const activeId = useActiveId(
        sectionTabs.map((tab) => tab.id),
        180
    );

    return (
        <nav className="section-tabs">
            {sectionTabs.map((tab) => (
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
