import { useLanguage } from '../../../context/LanguageContext';
import { seminarPage as text } from '../../../content/seminarPage';
import { courseLink, findCourse } from '../../../utils/courses';
import { getClock, getDateText, getDayName } from '../../../utils/dates';
import SmartLink from '../../../components/SmartLink/SmartLink';
import TickList from '../../../components/TickList/TickList';
import SeminarForm from '../SeminarForm/SeminarForm';
import './SeminarDetails.css';

/* Everything about one seminar. The same in the popup and on the page */
export default function SeminarDetails({ seminar }) {
    const { t } = useLanguage();
    const course = findCourse(seminar.courseId);
    const date = new Date(seminar.date);

    const facts = [
        {
            icon: 'fa-regular fa-calendar',
            name: text.date,
            value: `${t(getDayName(date))}, ${t(getDateText(date))}`,
        },
        { icon: 'fa-regular fa-clock', name: text.time, value: t(getClock(date)) },
        {
            icon: seminar.venue === 'online' ? 'fa-solid fa-video' : 'fa-solid fa-location-dot',
            name: text.venue,
            value: t(text.venues[seminar.venue]),
        },
    ];
    if (course) {
        facts.push({ icon: 'fa-solid fa-chalkboard-user', name: text.mentor, value: t(course.mentor) });
    }

    return (
        <article className="seminar-details">
            <div className="seminar-details-main">
                {course && <img className="seminar-details-photo" src={course.image} alt="" />}

                <span className="seminar-details-label">{t(text.label)}</span>
                <h1>{t(seminar.title)}</h1>
                <p>{t(seminar.about)}</p>

                <dl className="seminar-facts">
                    {facts.map((fact) => (
                        <div key={fact.icon}>
                            <i className={fact.icon}></i>
                            <dt>{t(fact.name)}</dt>
                            <dd>{fact.value}</dd>
                        </div>
                    ))}
                </dl>

                <h2>{t(text.pointsTitle)}</h2>
                <TickList color="blue">
                    {seminar.points.map((point) => (
                        <li key={point.en}>{t(point)}</li>
                    ))}
                </TickList>

                {course && (
                    <SmartLink link={courseLink(course)} className="seminar-details-course">
                        {t(text.courseLink)} <i className="fa-solid fa-arrow-right"></i>
                    </SmartLink>
                )}
            </div>

            <div className="seminar-details-side">
                <SeminarForm seminar={seminar} />
            </div>
        </article>
    );
}
