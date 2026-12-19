import SmartLink from '../SmartLink/SmartLink';
import './Button.css';

/* <Button link="courses.html" color="red" icon="fa-solid fa-arrow-right">See courses</Button>
   <Button onClick={showMore}>Show more</Button>

   link       where it goes
   onClick    what it does, for a button that is not a link
   color      "primary", "red", "outline" or "white"
   size       "small" (optional)
   icon       icon after the text (optional)
   iconFirst  icon before the text (optional) */
export default function Button({
    link,
    onClick,
    color = 'primary',
    size,
    icon,
    iconFirst,
    className = '',
    children,
}) {
    const sizeClass = size === 'small' ? 'button-small' : '';
    const buttonClass = `button button-${color} ${sizeClass} ${className}`;

    const content = (
        <>
            {iconFirst && <i className={iconFirst}></i>}
            {children}
            {icon && <i className={icon}></i>}
        </>
    );

    if (!link) {
        return (
            <button type="button" className={buttonClass} onClick={onClick}>
                {content}
            </button>
        );
    }

    return (
        <SmartLink link={link} className={buttonClass} onClick={onClick}>
            {content}
        </SmartLink>
    );
}
