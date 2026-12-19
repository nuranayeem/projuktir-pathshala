import { useLanguage } from '../../context/LanguageContext';
import './Chips.css';

/* Small rounded labels with an icon. "onDark" is for dark backgrounds. */
export default function Chips({ items, onDark = false }) {
    const { t } = useLanguage();

    return (
        <div className={onDark ? 'chips chips-on-dark' : 'chips'}>
            {items.map((item, index) => (
                <span key={index}>
                    <i className={item.icon}></i>
                    {t(item.text)}
                </span>
            ))}
        </div>
    );
}
