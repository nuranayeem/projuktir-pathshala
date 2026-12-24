import { places } from '../content/siteData';

/* What the dashboard hides: pages and sections of pages (server/src/content/layout.js) */

/* isShown('home.hero') is a section of a page, isShown('blog') a page */
export function isShown(place) {
    return !places.hidden.includes(place);
}

/* false for a link to a hidden page, also with ?filters or to a page under it: /blog/ai-future */
export function isLinkShown(link) {
    if (places.hiddenLinks.includes(link)) return false;
    const path = link.split(/[?#]/)[0];
    return !places.hiddenLinks.some((hidden) => path === hidden || path.startsWith(`${hidden}/`));
}

/* The text for Google of a page, or undefined */
export function getDescription(page) {
    return places.seo[page]?.description;
}
