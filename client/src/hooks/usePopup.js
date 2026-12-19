import { useEffect } from 'react';

/* For everything that opens over the page: Esc closes it and the page behind does not scroll */
export function usePopup(onClose) {
    useEffect(() => {
        function closeWithEsc(event) {
            if (event.key === 'Escape') onClose();
        }

        document.addEventListener('keydown', closeWithEsc);
        document.documentElement.style.overflow = 'hidden';

        return () => {
            document.removeEventListener('keydown', closeWithEsc);
            document.documentElement.style.overflow = '';
        };
    }, []);
}
