import { useLanguage } from '../../context/LanguageContext';
import { logo } from '../../content/site';
import SmartLink from '../SmartLink/SmartLink';
import './Logo.css';

export default function Logo({ className = '' }) {
    const { t } = useLanguage();

    return (
        <SmartLink link="index.html" className={`logo ${className}`}>
            <img src={logo.image} alt={t(logo.imageText)} />
            <span className="logo-text">
                <strong>
                    {t(logo.line1)} <em>{t(logo.line2)}</em>
                </strong>
                <small>{t(logo.line3)}</small>
            </span>
        </SmartLink>
    );
}
