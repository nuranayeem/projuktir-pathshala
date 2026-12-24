import { Place } from '../models/Place.js';
import { hideablePlaces, layout } from './layout.js';

/* Sections that make no sense without their page */
const NEEDS_PAGE = { 'home.latestBlog': 'blog' };

/* What the pages need to know:
   hidden        the places that are not shown: ["blog", "home.hero"]
   hiddenLinks   links to them, so no menu leads there: ["/blog", "/#seminar"]
   seo           { about: { description, image } } */
export async function getPlaces() {
    const saved = await Place.find().lean();
    const hidden = saved
        .filter(({ _id, status }) => status !== 'live' && hideablePlaces.includes(_id))
        .map(({ _id }) => _id);
    for (const [place, page] of Object.entries(NEEDS_PAGE)) {
        if (hidden.includes(page) && !hidden.includes(place)) hidden.push(place);
    }

    const hiddenLinks = layout.filter(({ id }) => hidden.includes(id)).map(({ path }) => path);
    if (hidden.includes('home.seminars')) hiddenLinks.push('/#seminar');

    const seo = {};
    for (const { _id, description, image } of saved) {
        if (description || image) seo[_id] = { description, image };
    }
    return { hidden, hiddenLinks, seo };
}
