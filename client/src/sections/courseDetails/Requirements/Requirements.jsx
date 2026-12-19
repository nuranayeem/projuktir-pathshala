import { useLanguage } from '../../../context/LanguageContext';
import { requirements } from '../../../content/courseDetails/pageText';
import ContentBlock from '../../../components/ContentBlock/ContentBlock';
import './Requirements.css';

/* Who the course is for, and what you need to start */
export default function Requirements() {
    const { t } = useLanguage();

    return (
        <ContentBlock>
            <div className="requirements">
                {requirements.map((list) => (
                    <div key={list.icon}>
                        <h3>
                            <i className={list.icon} style={{ color: `var(--${list.color})` }}></i>{' '}
                            {t(list.title)}
                        </h3>
                        <ul className="dot-list">
                            {list.items.map((item, index) => (
                                <li key={index}>{t(item)}</li>
                            ))}
                        </ul>
                    </div>
                ))}
            </div>
        </ContentBlock>
    );
}
