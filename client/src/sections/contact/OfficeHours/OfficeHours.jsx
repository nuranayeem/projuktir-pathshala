import { useNow } from '../../../context/BrowserContext';
import { useLanguage } from '../../../context/LanguageContext';
import { officeHours } from '../../../content/sections';
import { getBangladeshTime } from '../../../utils/dates';
import './OfficeHours.css';

/* Is the office open at this moment? now: Date.now() */
function isOfficeOpen(now) {
    const { weekday, hour } = getBangladeshTime(new Date(now));
    const { openHour, closeHour, closedDay } = officeHours;

    return weekday !== closedDay && hour >= openHour && hour < closeHour;
}

export default function OfficeHours() {
    const { t } = useLanguage();
    const isOpen = isOfficeOpen(useNow());

    return (
        <div className="office-hours">
            <div className="office-hours-top">
                <h4>
                    <i className="fa-regular fa-clock"></i> {t(officeHours.title)}
                </h4>
                <span className={isOpen ? 'office-status open' : 'office-status closed'}>
                    <i className="fa-solid fa-circle"></i>
                    {isOpen ? t(officeHours.open) : `${t(officeHours.closed)} · ${t(officeHours.opensAt)}`}
                </span>
            </div>
            <ul>
                {officeHours.rows.map((row, index) => (
                    <li key={index}>
                        <span>{t(row.days)}</span>
                        <b className={row.isClosed ? 'closed' : ''}>{t(row.time)}</b>
                    </li>
                ))}
            </ul>
        </div>
    );
}
