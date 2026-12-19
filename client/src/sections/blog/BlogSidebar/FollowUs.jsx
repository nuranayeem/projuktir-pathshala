import { useLanguage } from '../../../context/LanguageContext';
import { followUs } from '../../../content/blog/pageText';
import SmartLink from '../../../components/SmartLink/SmartLink';
import SidebarBox from './SidebarBox';
import './FollowUs.css';

export default function FollowUs() {
    const { t } = useLanguage();

    return (
        <SidebarBox icon="fa-solid fa-heart" title={t(followUs.title)} className="follow-us">
            <p>{t(followUs.text)}</p>
            <div className="follow-links">
                {followUs.links.map((social) => (
                    <SmartLink key={social.name} link={social.link} className={social.name.toLowerCase()}>
                        <i className={social.icon}></i>
                        {social.name}
                    </SmartLink>
                ))}
            </div>
        </SidebarBox>
    );
}
