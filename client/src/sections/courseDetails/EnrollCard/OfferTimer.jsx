import { useLanguage } from '../../../context/LanguageContext';
import { enrollCard } from '../../../content/courseDetails/pageText';
import { useCountdown } from '../../../hooks/useCountdown';
import { twoDigits } from '../../../utils/dates';

/* Time left until the offer ends */
export default function OfferTimer() {
    const { language, t, toDigits } = useLanguage();
    const timeLeft = useCountdown(enrollCard.offerEnd);

    return (
        <div className="enroll-timer">
            <i className="fa-solid fa-stopwatch"></i>
            {t(enrollCard.offerEndsText)}
            <div className="enroll-timer-numbers">
                {Object.entries(enrollCard.timeNames).map(([unit, name]) => (
                    <span key={unit} title={t(name)}>
                        {toDigits(twoDigits(timeLeft[unit]))}
                        {language === 'en' && t(name)}
                    </span>
                ))}
            </div>
        </div>
    );
}
