import { useState } from 'react';
import Video from '../Video/Video';
import './VideoPlayer.css';

/* Video with a photo and a play button over it.

   title     for screen readers
   tag       small label in the corner (optional)
   children  anything more on the photo, such as the title (optional) */
export default function VideoPlayer({ video, photo, title, tag, className = '', children }) {
    const [isStarted, setIsStarted] = useState(false);

    return (
        <div className={`video-player ${isStarted ? 'playing' : ''} ${className}`}>
            {isStarted && <Video video={video} poster={photo} title={title} autoPlay />}

            <button
                type="button"
                className="video-cover"
                aria-label={title}
                onClick={() => setIsStarted(true)}
            >
                <img src={photo} alt="" loading="lazy" />
                {tag && (
                    <span className="video-tag">
                        <i className="fa-solid fa-circle-play"></i> {tag}
                    </span>
                )}
                <span className="video-play">
                    <i className="fa-solid fa-play"></i>
                </span>
                {children}
            </button>
        </div>
    );
}
