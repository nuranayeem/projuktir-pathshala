/* Only one video plays at a time. Without a video it pauses all of them. */
export function pauseOtherVideos(playingVideo) {
    document.querySelectorAll('video').forEach((video) => {
        if (video !== playingVideo) {
            video.pause();
        }
    });
}
