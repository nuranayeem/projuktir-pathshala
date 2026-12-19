import { socialLinks } from '../../content/sections';
import SmartLink from '../../components/SmartLink/SmartLink';
import './FloatingSocial.css';

export default function FloatingSocial() {
    return (
        <nav className="floating-social" aria-label="Social media">
            {socialLinks.map((social) => (
                <SmartLink
                    key={social.name}
                    link={social.link}
                    className={social.name.toLowerCase()}
                    aria-label={social.name}
                >
                    <i className={social.icon}></i>
                </SmartLink>
            ))}
        </nav>
    );
}
