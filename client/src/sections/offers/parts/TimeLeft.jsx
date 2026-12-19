import { useEffect } from 'react';
import { useLanguage } from '../../../context/LanguageContext';
import { offersPage } from '../../../content/offersPage';
import { useCountdown } from '../../../hooks/useCountdown';
import { twoDigits } from '../../../utils/dates';

const UNITS = ['days', 'hours', 'minutes', 'seconds'];

/* Days, hours, minutes and seconds until the date. onTimeOver runs when the time is over. */
export default function TimeLeft({ date, onTimeOver }) {
    const { t, toDigits } = useLanguage();
    const timeLeft = useCountdown(date);

    useEffect(() => {
        if (timeLeft.isOver) onTimeOver();
    }, [timeLeft.isOver]);

    return UNITS.map((unit) => (
        <span key={unit}>
            <b>{toDigits(twoDigits(timeLeft[unit]))}</b>
            <small>{t(offersPage.timeNames[unit])}</small>
        </span>
    ));
}
