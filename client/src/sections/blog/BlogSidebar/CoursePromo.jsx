import { useLanguage } from '../../../context/LanguageContext';
import { coursePromo } from '../../../content/blog/pageText';
import Button from '../../../components/Button/Button';

export default function CoursePromo() {
    const { t } = useLanguage();

    return (
        <div className="course-promo">
            <span className="course-promo-label">
                <i className="fa-solid fa-chalkboard-user"></i> {t(coursePromo.label)}
            </span>
            <h4>{t(coursePromo.title)}</h4>
            <p>{t(coursePromo.text)}</p>
            <Button link={coursePromo.button.link} color="red" icon="fa-solid fa-arrow-right">
                {t(coursePromo.button.text)}
            </Button>
        </div>
    );
}
