import { pageUrl } from '../../utils/pageUrl';

/* A normal link. Links to other websites open in a new tab. */
export default function SmartLink({ link, children, ...rest }) {
    const isOtherWebsite = link.startsWith('http');

    return (
        <a
            href={pageUrl(link)}
            target={isOtherWebsite ? '_blank' : undefined}
            rel={isOtherWebsite ? 'noopener' : undefined}
            {...rest}
        >
            {children}
        </a>
    );
}
