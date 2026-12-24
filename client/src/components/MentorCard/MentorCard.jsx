import { isLinkShown } from '../../utils/places';
import SmartLink from '../SmartLink/SmartLink';
import './MentorCard.css';

/* color  colour behind the photo: "blue", "red", "dark" or "dark-red" */
export default function MentorCard({ name, role, subject, image, color, link, linkText }) {
    return (
        <div className="mentor-card">
            <SmartLink link={link} className={`mentor-photo ${color}`}>
                <img src={image} alt={name} loading="lazy" />
            </SmartLink>
            <h3>
                <SmartLink link={link}>{name}</SmartLink>
            </h3>
            <span className="mentor-role">{role}</span>
            <p>{subject}</p>
            {isLinkShown(link) && (
                <SmartLink link={link} className="mentor-link">
                    {linkText}
                    <i className="fa-solid fa-arrow-right"></i>
                </SmartLink>
            )}
        </div>
    );
}
