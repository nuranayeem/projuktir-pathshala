import { pauseOtherVideos } from '../../utils/pauseOtherVideos';
import { getYouTubeId } from '../../utils/youTube';
import './Video.css';

/* A video file (/uploads/… or https://….mp4) or a YouTube link.

   poster    the photo before it starts. YouTube shows its own
   title     for screen readers
   autoPlay  starts at once, after a click of the visitor (optional) */
export default function Video({ video, poster, title, autoPlay = false }) {
    const youTubeId = getYouTubeId(video);

    if (youTubeId) {
        const play = autoPlay ? '&autoplay=1' : '';

        return (
            <iframe
                className="video"
                src={`https://www.youtube-nocookie.com/embed/${youTubeId}?rel=0${play}`}
                title={title}
                allow="autoplay; encrypted-media; picture-in-picture"
                allowFullScreen
                loading="lazy"
            ></iframe>
        );
    }

    return (
        <video
            className="video"
            src={video}
            poster={poster}
            controls
            autoPlay={autoPlay}
            playsInline
            preload="none"
            onPlay={(event) => pauseOtherVideos(event.target)}
        ></video>
    );
}
