import SmartLink from '../SmartLink/SmartLink';
import './Button.css';

/* <Button link="/courses" color="red" icon="fa-solid fa-arrow-right">See courses</Button>
   <Button onClick={showMore}>Show more</Button>

   link       where it goes
   onClick    what it does, for a button that is not a link
   state      goes with the link, see SeminarButton (optional)
   type       "submit" sends the form it is in (optional)
   color      "primary", "red", "outline", "white" or "soft"
   size       "small" (optional)
   icon       icon after the text (optional)
   iconFirst  icon before the text (optional) */
export default function Button({
    link,
    state,
    onClick,
    type = 'button',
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
            <button type={type} className={buttonClass} onClick={onClick}>
                {content}
            </button>
        );
    }

    return (
        <SmartLink link={link} state={state} className={buttonClass} onClick={onClick}>
            {content}
        </SmartLink>
    );
}
