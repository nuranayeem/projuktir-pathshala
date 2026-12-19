/* The wishlist is kept in the visitor's browser: a list of course ids */
const KEY = 'pp-wish';

function readWishlist() {
    return JSON.parse(localStorage.getItem(KEY) || '[]');
}

export function isInWishlist(courseId) {
    return readWishlist().includes(courseId);
}

export function toggleWishlist(courseId) {
    const wishlist = readWishlist();
    const newWishlist = wishlist.includes(courseId)
        ? wishlist.filter((id) => id !== courseId)
        : [...wishlist, courseId];

    localStorage.setItem(KEY, JSON.stringify(newWishlist));
}
