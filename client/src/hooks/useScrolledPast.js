import { useEffect, useState } from 'react';

/* true when the page is scrolled down more than the given pixels */
export function useScrolledPast(pixels) {
    const [isPast, setIsPast] = useState(false); // the server does not know; checked right away

    useEffect(() => {
        function checkScroll() {
            setIsPast(window.scrollY > pixels);
        }

        checkScroll();
        window.addEventListener('scroll', checkScroll, { passive: true });
        return () => window.removeEventListener('scroll', checkScroll);
    }, [pixels]);

    return isPast;
}
