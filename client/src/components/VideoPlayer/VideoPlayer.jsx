import { useRef, useState } from 'react';
import { pauseOtherVideos } from '../../utils/pauseOtherVideos';
import './VideoPlayer.css';

/* Video with a photo and a play button over it.

   title     for screen readers
   tag       small label in the corner (optional)
   children  anything more on the photo, such as the title (optional) */
export default function VideoPlayer({ video, photo, title, tag, className = '', children }) {
    const videoRef = useRef(null);
    const [isStarted, setIsStarted] = useState(false);

    function handlePlay() {
        setIsStarted(true);
        pauseOtherVideos(videoRef.current);
    }

    return (
        <div className={`video-player ${isStarted ? 'playing' : ''} ${className}`}>
            <video
                ref={videoRef}
                src={video}
                poster={photo}
                controls
                playsInline
                preload="none"
                onPlay={handlePlay}
            ></video>

            <button
                type="button"
                className="video-cover"
                aria-label={title}
                onClick={() => videoRef.current.play()}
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
