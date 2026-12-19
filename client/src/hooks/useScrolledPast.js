import { useEffect, useState } from 'react';

/* true when the page is scrolled down more than the given pixels */
export function useScrolledPast(pixels) {
    const [isPast, setIsPast] = useState(window.scrollY > pixels);

    useEffect(() => {
        function checkScroll() {
            setIsPast(window.scrollY > pixels);
        }

        window.addEventListener('scroll', checkScroll, { passive: true });
        return () => window.removeEventListener('scroll', checkScroll);
    }, [pixels]);

    return isPast;
}
