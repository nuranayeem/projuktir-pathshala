import { useEffect, useRef } from 'react';
import { usePopup } from '../../hooks/usePopup';
import './Popup.css';

/* White box over the page. Closes with the X button, a click outside, or the Esc key.

   label      what is in the box, for screen readers
   closeText  name of the X button */
export default function Popup({ label, closeText, onClose, children }) {
    const boxRef = useRef(null);
    usePopup(onClose);

    // The keyboard goes into the box, and back to the old place when it closes
    useEffect(() => {
        const oldPlace = document.activeElement;
        boxRef.current.focus({ preventScroll: true });
        return () => oldPlace?.focus({ preventScroll: true });
    }, []);

    function closeFromOutside(event) {
        if (event.target === event.currentTarget) onClose();
    }

    return (
        <div className="popup" onMouseDown={closeFromOutside}>
            <div
                ref={boxRef}
                className="popup-box"
                role="dialog"
                aria-modal="true"
                aria-label={label}
                tabIndex={-1}
            >
                <button type="button" className="popup-close" aria-label={closeText} onClick={onClose}>
                    <i className="fa-solid fa-xmark"></i>
                </button>
                <div className="popup-content">{children}</div>
            </div>
        </div>
    );
}
