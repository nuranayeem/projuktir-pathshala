import { useEffect } from 'react';
import { useLocation, useNavigationType } from 'react-router-dom';

/* A new page starts at the top, a link such as /#seminar goes to that section.
   With the back button (POP) the browser itself returns to the old place. */
export default function ScrollToPlace() {
    const location = useLocation();
    const navigationType = useNavigationType();

    useEffect(() => {
        if (location.hash) {
            document.getElementById(location.hash.slice(1))?.scrollIntoView();
        } else if (navigationType !== 'POP') {
            window.scrollTo({ top: 0, behavior: 'instant' });
        }
    }, [location.key]);

    return null;
}
