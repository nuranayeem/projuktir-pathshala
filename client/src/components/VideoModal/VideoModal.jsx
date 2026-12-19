import { useEffect } from 'react';
import './VideoModal.css';

/* Popup video player. Anything between the tags is shown under the video.
   Closes with the X button, a click outside, or the Esc key. */
export default function VideoModal({ video, poster, closeText, onClose, children }) {
    useEffect(() => {
        function closeWithEsc(event) {
            if (event.key === 'Escape') onClose();
        }

        document.addEventListener('keydown', closeWithEsc);
        document.body.style.overflow = 'hidden'; // the page behind does not scroll

        return () => {
            document.removeEventListener('keydown', closeWithEsc);
            document.body.style.overflow = '';
        };
    }, []);

    function closeFromOutside(event) {
        if (event.target === event.currentTarget) onClose();
    }

    return (
        <div className="video-modal" onClick={closeFromOutside}>
            <div className="video-modal-box" role="dialog" aria-modal="true">
                <button type="button" className="video-modal-close" aria-label={closeText} onClick={onClose}>
                    <i className="fa-solid fa-xmark"></i>
                </button>

                <div className="video-modal-player">
                    <video src={video} poster={poster} controls autoPlay playsInline></video>
                </div>

                <div className="video-modal-info">{children}</div>
            </div>
        </div>
    );
}
