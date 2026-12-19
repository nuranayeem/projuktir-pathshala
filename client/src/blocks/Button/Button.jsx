import SmartLink from '../SmartLink/SmartLink';
import './Button.css';

/* <Button link="courses.html" color="red" icon="fa-solid fa-arrow-right">See courses</Button>

   link       where it goes
   color      "primary", "red", "outline" or "white"
   size       "small" (optional)
   icon       icon after the text (optional)
   iconFirst  icon before the text (optional) */
export default function Button({ link, color = 'primary', size, icon, iconFirst, className = '', children }) {
    const sizeClass = size === 'small' ? 'button-small' : '';

    return (
        <SmartLink link={link} className={`button button-${color} ${sizeClass} ${className}`}>
            {iconFirst && <i className={iconFirst}></i>}
            {children}
            {icon && <i className={icon}></i>}
        </SmartLink>
    );
}
