/* The id of a YouTube video, or null for another address:
   youtube.com/watch?v=ID, youtu.be/ID, youtube.com/shorts/ID, /embed/ID, /live/ID */
export function getYouTubeId(link) {
    const pattern =
        /^https?:\/\/(?:www\.|m\.)?(?:youtu\.be\/|youtube(?:-nocookie)?\.com\/(?:watch\?(?:.*&)?v=|shorts\/|embed\/|live\/))([\w-]{11})/;
    return link?.match(pattern)?.[1] || null;
}
