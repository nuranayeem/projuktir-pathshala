import { sampleComments } from '../content/blog/comments';
import { findAuthor } from './blog';

/* There is no server yet: the comments of a visitor and the likes
   are saved only in the visitor's own browser. */
const COMMENTS_KEY = 'pp-comments'; // { postId: [{ id, name, text, time }] }
const LIKES_KEY = 'pp-cmt-likes'; // ['postId:commentId']

const ONE_HOUR = 60 * 60 * 1000;
const ONE_DAY = 24 * ONE_HOUR;

function read(key, emptyValue) {
    try {
        return JSON.parse(localStorage.getItem(key)) || emptyValue;
    } catch {
        return emptyValue;
    }
}

export function readOwnComments(postId) {
    return read(COMMENTS_KEY, {})[postId] || [];
}

export function saveOwnComments(postId, comments) {
    const all = read(COMMENTS_KEY, {});
    localStorage.setItem(COMMENTS_KEY, JSON.stringify({ ...all, [postId]: comments }));
}

/* Own comments, sample comments and the replies to them */
export function countComments(ownComments) {
    const replies = sampleComments.filter((comment) => comment.reply);
    return ownComments.length + sampleComments.length + replies.length;
}

export function readLikes() {
    return read(LIKES_KEY, []);
}

export function saveLikes(likes) {
    localStorage.setItem(LIKES_KEY, JSON.stringify(likes));
}

/* A number made from a text: the same text always gives the same number */
function textToNumber(text, multiplier) {
    return [...text].reduce((sum, letter) => (sum * multiplier + letter.codePointAt(0)) >>> 0, 0);
}

/* Likes of a sample comment: 2 to 15 */
function getSampleLikes(postId, commentId) {
    return 2 + (textToNumber(postId + commentId, 17) % 14);
}

/* Everybody keeps the same colour behind the first letter of the name */
export function getNameColor(name) {
    const colors = ['#0f5fb4', '#e3242b', '#22a861', '#f57c00', '#7b5cff', '#1ba3e0', '#c2185b'];
    return colors[textToNumber(name, 31) % colors.length];
}

/* The sample comments of one post. The author of the post wrote the replies. */
export function getSampleComments(post) {
    const author = findAuthor(post);
    const publishTime = new Date(`${post.date}T10:00:00`).getTime();

    return sampleComments.map((comment) => ({
        id: comment.id,
        name: comment.name,
        text: comment.text,
        time: publishTime + comment.daysLater * ONE_DAY,
        likes: getSampleLikes(post.id, comment.id),
        reply: comment.reply && {
            id: `${comment.id}r`,
            name: author.name,
            image: author.image,
            text: comment.reply.text,
            time: publishTime + comment.reply.daysLater * ONE_DAY + 3 * ONE_HOUR,
            likes: getSampleLikes(post.id, `${comment.id}r`),
        },
    }));
}
