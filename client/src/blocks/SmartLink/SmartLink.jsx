import { Link } from 'react-router-dom';
import { pageUrl } from '../../utils/pageUrl';

/* Use this for every link.
   "#"                 the page does not exist yet: nothing happens
   pages of this site  open without loading the whole website again
   other websites      open in a new tab */
export default function SmartLink({ link, children, onClick, ...rest }) {
    const url = pageUrl(link);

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

    if (url.startsWith('/')) {
        return (
            <Link to={url} onClick={onClick} {...rest}>
                {children}
            </Link>
        );
    }

    const isOtherWebsite = link.startsWith('http');

    return (
        <a
            href={url}
            target={isOtherWebsite ? '_blank' : undefined}
            rel={isOtherWebsite ? 'noopener' : undefined}
            onClick={onClick}
            {...rest}
        >
            {children}
        </a>
    );
}
