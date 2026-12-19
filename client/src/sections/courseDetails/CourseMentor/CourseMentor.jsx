import { useLanguage } from '../../../context/LanguageContext';
import { courseMentor } from '../../../content/courseDetails/pageText';
import { findCategory } from '../../../utils/courses';
import ContentBlock from '../../../components/ContentBlock/ContentBlock';
import './CourseMentor.css';

export default function CourseMentor({ course }) {
    const { t, formatNumber } = useLanguage();
    const name = t(course.mentor);

    return (
        <ContentBlock id="mentor" icon="fa-solid fa-chalkboard-user" title={t(courseMentor.title)}>
            <div className="course-teacher">
                <div className="course-teacher-letter">{name.charAt(0)}</div>
                <div>
                    <h3>{name}</h3>
                    <span className="course-teacher-role">{t(findCategory(course.category).name)}</span>
                    <p>{t(courseMentor.about)}</p>

                    <div className="course-teacher-info">
                        <span>
                            <i className="fa-solid fa-star"></i>
                            {course.rating.toFixed(1)} {t(courseMentor.rating)}
                        </span>
                        <span>
                            <i className="fa-solid fa-user-graduate" style={{ color: 'var(--blue)' }}></i>
                            {formatNumber(course.students * 2)}+ {t(courseMentor.taught)}
                        </span>
                        <span>
                            <i className="fa-solid fa-award" style={{ color: 'var(--red)' }}></i>
                            {t(courseMentor.experience)}
                        </span>
                    </div>
                </div>
            </div>
        </ContentBlock>
    );
}
