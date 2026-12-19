import { useLanguage } from '../../../context/LanguageContext';
import { mentorProfile } from '../../../content/sections';
import Button from '../../../components/Button/Button';
import SmartLink from '../../../components/SmartLink/SmartLink';
import ToolLogo from '../../../components/ToolLogo/ToolLogo';
import './MentorProfile.css';

export default function MentorProfile({ mentor }) {
    const { t } = useLanguage();

    return (
        <>
            <SmartLink link="/mentors" className="mentor-back">
                <i className="fa-solid fa-arrow-left"></i> {t(mentorProfile.back)}
            </SmartLink>

            <div className="mentor-profile">
                {/* Left: photo and buttons */}
                <aside className="mentor-profile-card">
                    <div className={`mentor-profile-photo mentor-photo ${mentor.color}`}>
                        <img src={mentor.image} alt={t(mentor.name)} />
                    </div>
                    <h1>{t(mentor.name)}</h1>
                    <span className="mentor-role">{t(mentor.role)}</span>
                    <span className="mentor-profile-subject">
                        <i className="fa-solid fa-briefcase"></i> {t(mentor.subject)}
                    </span>

                    <div className="mentor-profile-social">
                        {mentorProfile.socialLinks.map((social) => (
                            <SmartLink key={social.name} link={social.link} aria-label={social.name}>
                                <i className={social.icon}></i>
                            </SmartLink>
                        ))}
                    </div>
                    <Button link={mentorProfile.counselling.link} iconFirst="fa-solid fa-headset">
                        {t(mentorProfile.counselling.text)}
                    </Button>
                </aside>

                {/* Right: about the mentor */}
                <div className="mentor-profile-main">
                    <MentorBox icon="fa-regular fa-user" title={t(mentorProfile.about)}>
                        <p>{t(mentor.about)}</p>
                    </MentorBox>

                    <MentorBox icon="fa-solid fa-book-open" title={t(mentorProfile.topics)}>
                        <ul className="mentor-topics">
                            {mentor.topics.map((topic, index) => (
                                <li key={index}>
                                    <i className="fa-solid fa-circle-check"></i> {t(topic)}
                                </li>
                            ))}
                        </ul>
                    </MentorBox>

                    <MentorBox icon="fa-solid fa-screwdriver-wrench" title={t(mentorProfile.skills)}>
                        <div className="mentor-skills">
                            {mentor.skills.map((skill) => (
                                <span key={skill}>
                                    <ToolLogo name={skill} />
                                    {skill}
                                </span>
                            ))}
                        </div>
                    </MentorBox>
                </div>
            </div>
        </>
    );
}

function MentorBox({ icon, title, children }) {
    return (
        <section className="mentor-box">
            <h2>
                <i className={icon}></i> {title}
            </h2>
            {children}
        </section>
    );
}
