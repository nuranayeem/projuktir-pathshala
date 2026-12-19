/* The wishlist is kept in the visitor's browser: a list of course ids */
import { saveItem } from '../context/BrowserContext';

const KEY = 'pp-wish';

function readWishlist(storage = localStorage) {
    return JSON.parse(storage.getItem(KEY) || '[]');
}

/* storage: where the list is read, see context/BrowserContext.jsx */
export function isInWishlist(courseId, storage) {
    return readWishlist(storage).includes(courseId);
}

export function toggleWishlist(courseId) {
    const wishlist = readWishlist();
    const newWishlist = wishlist.includes(courseId)
        ? wishlist.filter((id) => id !== courseId)
        : [...wishlist, courseId];

    saveItem(KEY, JSON.stringify(newWishlist));
}
