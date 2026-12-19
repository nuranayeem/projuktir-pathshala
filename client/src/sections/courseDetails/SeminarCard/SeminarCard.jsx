import { useNow } from '../../../context/BrowserContext';
import { useLanguage } from '../../../context/LanguageContext';
import { dayNames } from '../../../content/dates';
import { seminarText } from '../../../content/sections';
import { useCountdown } from '../../../hooks/useCountdown';
import { findCategory } from '../../../utils/courses';
import { getClock, getShortMonth, twoDigits } from '../../../utils/dates';
import { getCourseSeminar } from '../../../utils/seminars';
import Button from '../../../components/Button/Button';
import SeminarButton from '../../../components/SeminarButton/SeminarButton';
import './SeminarCard.css';

const TIMER_UNITS = ['days', 'hours', 'minutes'];

export default function SeminarCard({ course }) {
    const { t, toDigits, formatNumber } = useLanguage();
    const text = seminarText;

    const seminar = getCourseSeminar(course, useNow());
    const date = new Date(seminar.date);
    const timeLeft = useCountdown(seminar.date);
    const category = findCategory(course.category);
    const mentorName = t(course.mentor);
    const takenSeats = Math.round((1 - seminar.seatsLeft / seminar.seats) * 100); // percent
    const venueIcon = seminar.venue === 'online' ? 'fa-solid fa-circle' : 'fa-solid fa-location-dot';

    return (
        <article className="seminar-card">
            <div className="seminar-photo">
                <img src={course.image} alt="" loading="lazy" />
                <span className="seminar-free">{t(text.free)}</span>
                <span className={`seminar-venue ${seminar.venue}`}>
                    <i className={venueIcon}></i> {t(text.venues[seminar.venue])}
                </span>
                <span className="seminar-date">
                    <b>{toDigits(date.getDate())}</b>
                    <small>{t(getShortMonth(date))}</small>
                </span>
            </div>

            <div className="seminar-body">
                <span className="course-category">
                    <i className={category.icon}></i> {t(category.name)}
                </span>
                <h3>{t(seminar.title)}</h3>

                <div className="seminar-info">
                    <span>
                        <i className="fa-regular fa-calendar"></i>
                        {t(dayNames[date.getDay()])}
                    </span>
                    <span>
                        <i className="fa-regular fa-clock"></i>
                        {t(getClock(date))}
                    </span>
                </div>

                <div className="seminar-mentor">
                    <span className="letter">{mentorName.charAt(0)}</span>
                    <span>
                        {mentorName}
                        <small>{t(text.mentor)}</small>
                    </span>
                </div>

                <div className="seminar-countdown">
                    <span>
                        <i className="fa-solid fa-stopwatch"></i>
                        {t(text.startsIn)}
                    </span>
                    <div className="seminar-timer">
                        {timeLeft.isOver && <span className="seminar-started">{t(text.started)}</span>}
                        {!timeLeft.isOver &&
                            TIMER_UNITS.map((unit) => (
                                <span key={unit}>
                                    <b>{toDigits(twoDigits(timeLeft[unit]))}</b>
                                    <small>{t(text[unit])}</small>
                                </span>
                            ))}
                    </div>
                </div>

                <div className="seminar-seats">
                    <div className="seminar-seats-text">
                        <b>{t(text.seatsLeft).replace('{seats}', formatNumber(seminar.seatsLeft))}</b>
                        <span>{t(text.seatsTotal).replace('{seats}', formatNumber(seminar.seats))}</span>
                    </div>
                    <div className="seminar-seats-bar">
                        <span style={{ width: `${takenSeats}%` }}></span>
                    </div>
                </div>

                {seminar.id ? (
                    <SeminarButton seminar={seminar} color="red" icon="fa-solid fa-arrow-right">
                        {t(text.register)}
                    </SeminarButton>
                ) : (
                    <Button link="#" color="red" icon="fa-solid fa-arrow-right">
                        {t(text.register)}
                    </Button>
                )}
            </div>
        </article>
    );
}
