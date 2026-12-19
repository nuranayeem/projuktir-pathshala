import { useLanguage } from '../../context/LanguageContext';
import { getModes } from '../../utils/courses';
import './ModeChoice.css';

/* Online, offline or recorded.

   mode      id of the chosen one
   onChange  gets the id of the new one
   isSmall   only the names, without the start dates */
export default function ModeChoice({ course, mode, onChange, isSmall = false }) {
    const { t } = useLanguage();

    return (
        <div className={isSmall ? 'mode-choice small' : 'mode-choice'}>
            {getModes(course).map((item) => (
                <button
                    key={item.id}
                    type="button"
                    className={item.id === mode ? 'active' : ''}
                    aria-pressed={item.id === mode}
                    onClick={() => onChange(item.id)}
                >
                    <b>{t(item.name)}</b>
                    {!isSmall && <small>{t(item.start)}</small>}
                </button>
            ))}
        </div>
    );
}
