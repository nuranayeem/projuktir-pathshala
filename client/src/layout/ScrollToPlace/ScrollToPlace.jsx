import { useEffect } from 'react';
import { useLocation, useNavigationType } from '../../router/router';

/* A new page starts at the top, a link such as /#seminar goes to that section.
   With the back button (POP) the browser itself returns to the old place,
   and a filter that only changes the address (REPLACE) does not move the page. */
export default function ScrollToPlace() {
    const location = useLocation();
    const navigationType = useNavigationType();

    useEffect(() => {
        if (location.state?.pageBehind) return; // a popup: the page behind it stays where it is

        if (location.hash) {
            document.getElementById(location.hash.slice(1))?.scrollIntoView();
        } else if (navigationType === 'PUSH') {
            window.scrollTo({ top: 0, behavior: 'instant' });
        }
    }, [location.key]);

    return null;
}
