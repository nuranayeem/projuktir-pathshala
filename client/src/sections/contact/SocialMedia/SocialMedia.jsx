import { useLanguage } from '../../../context/LanguageContext';
import { socialLinks } from '../../../content/site';
import { socialMediaTitle } from '../../../content/contactPage';
import SmartLink from '../../../components/SmartLink/SmartLink';
import './SocialMedia.css';

export default function SocialMedia() {
    const { t } = useLanguage();

    return (
        <div className="contact-social">
            <h4>{t(socialMediaTitle)}</h4>
            <div className="contact-social-links">
                {socialLinks.map((social) => (
                    <SmartLink key={social.name} link={social.link} aria-label={social.name}>
                        <i className={social.icon}></i>
                    </SmartLink>
                ))}
            </div>
        </div>
    );
}
