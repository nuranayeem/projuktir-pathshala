import { useLanguage } from '../../../context/LanguageContext';
import { pageText } from '../../../content/courseDetails/pageText';
import { categoryDetails } from '../../../content/courseDetails/categoryDetails';
import { findCategory, findType } from '../../../utils/courses';
import Container from '../../../components/Container/Container';
import Breadcrumb from '../../../components/Breadcrumb/Breadcrumb';
import Stars from '../../../components/Stars/Stars';
import './CourseHero.css';

export default function CourseHero({ course }) {
    const { t, formatNumber } = useLanguage();
    const category = findCategory(course.category);
    const type = findType(course.type);
    const mentorName = t(course.mentor);

    return (
        <section className="course-hero">
            <Container>
                <div className="course-hero-text">
                    <Breadcrumb
                        links={[{ text: t(pageText.allCourses), link: '/courses' }]}
                        pageName={t(category.name)}
                    />

                    <div className="course-hero-tags">
                        <span className={`course-type ${course.type}`}>
                            {course.type !== 'live' && <i className={type.icon}></i>}
                            {t(type.name)}
                        </span>
                        {course.label === 'best' && <span className="course-flag">★ {t(pageText.best)}</span>}
                        {course.label === 'new' && (
                            <span className="course-flag new">✦ {t(pageText.new)}</span>
                        )}
                        <span>
                            <i className={category.icon}></i> {t(category.name)}
                        </span>
                    </div>

                    <h1>{course.title}</h1>
                    <p className="course-hero-about">{t(categoryDetails[course.category].description)}</p>

                    <div className="course-hero-info">
                        <span>
                            <b>{course.rating.toFixed(1)}</b>
                            <Stars rating={course.rating} />({formatNumber(course.reviews)}{' '}
                            {t(pageText.reviews)})
                        </span>
                        <span>
                            <i className="fa-solid fa-user-group"></i>
                            {formatNumber(course.students)} {t(pageText.students)}
                        </span>
                        <span>
                            <i className="fa-solid fa-video"></i>
                            {formatNumber(course.classes) + t(pageText.classes)}
                        </span>
                        <span>
                            <i className="fa-regular fa-calendar"></i>
                            {formatNumber(course.months)} {t(pageText.months)}
                        </span>
                        <span>
                            <i className="fa-solid fa-language"></i>
                            {t(pageText.language)}
                        </span>
                        <span>
                            <i className="fa-solid fa-rotate"></i>
                            {t(pageText.updated)}
                        </span>
                    </div>

                    <div className="course-hero-mentor">
                        <span className="letter">{mentorName.charAt(0)}</span>
                        <div>
                            <small>{t(pageText.mentor)}</small>
                            <b>{mentorName}</b>
                        </div>
                    </div>
                </div>
            </Container>
        </section>
    );
}
