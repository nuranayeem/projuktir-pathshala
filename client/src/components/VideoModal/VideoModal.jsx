import { usePopup } from '../../hooks/usePopup';
import Video from '../Video/Video';
import './VideoModal.css';

/* Popup video player. Anything between the tags is shown under the video.
   Closes with the X button, a click outside, or the Esc key. */
export default function VideoModal({ video, poster, closeText, onClose, children }) {
    usePopup(onClose);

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
                    <Video video={video} poster={poster} autoPlay />
                </div>

                <div className="video-modal-info">{children}</div>
            </div>
        </div>
    );
}
