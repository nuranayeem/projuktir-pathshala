import { Link } from '../../router/router';

/* Use this for every link.
   "/courses"      a page of this site, opens without loading the whole website again
   "/#seminar"     a section of a page
   "https://..."   another website, opens in a new tab
   "tel:..."       a phone number or e-mail address
   "#"             the page does not exist yet: nothing happens */
export default function SmartLink({ link, state, children, onClick, ...rest }) {
    if (link === '#') {
        function handleClick(event) {
            event.preventDefault();
            onClick?.(event);
        }

        return (
            <a href="#" onClick={handleClick} {...rest}>
                {children}
            </a>
        );
    }

    if (link.startsWith('/')) {
        return (
            <Link to={link} state={state} onClick={onClick} {...rest}>
                {children}
            </Link>
        );
    }

    const isOtherWebsite = link.startsWith('http');

    return (
        <a
            href={link}
            target={isOtherWebsite ? '_blank' : undefined}
            rel={isOtherWebsite ? 'noopener' : undefined}
            onClick={onClick}
            {...rest}
        >
            {children}
        </a>
    );
}
