import { useEffect, useRef, useState } from 'react';

/* Tells when an element has been scrolled into view (only the first time).
   Use: const [ref, isInView] = useInView();  <div ref={ref}> */
export function useInView(options) {
    const ref = useRef(null);
    const [isInView, setIsInView] = useState(false);

    useEffect(() => {
        const observer = new IntersectionObserver(([entry]) => {
            if (entry.isIntersecting) {
                setIsInView(true);
                observer.disconnect();
            }
        }, options);

        observer.observe(ref.current);
        return () => observer.disconnect();
    }, []);

    return [ref, isInView];
}
