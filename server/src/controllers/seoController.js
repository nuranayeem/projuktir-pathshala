import { config } from '../config/env.js';
import { getSiteContent } from '../utils/siteContent.js';

/* robots.txt and sitemap.xml. The title and the text of every page for Google
   come from the website itself: client/src/server/pageInfo.js */

/* Pages that are not in the content */
const PAGES = [
    '/',
    '/courses',
    '/batches',
    '/seminars',
    '/offers',
    '/about',
    '/contact',
    '/blog',
    '/mentors',
    '/reviews',
    '/success-stories',
];

/* GET /robots.txt: tells Google where the list of pages is */
export function getRobots(request, response) {
    response.type('text/plain').send(`User-agent: *\nAllow: /\n\nSitemap: ${config.siteUrl}/sitemap.xml\n`);
}

/* GET /sitemap.xml: all pages of the website, for Google */
export async function getSitemap(request, response) {
    const { sections, places, seminars, courses, posts, mentors } = await getSiteContent();
    const paths = [
        ...PAGES,
        ...sections.legalPages.map(({ id }) => `/legal/${id}`),
        ...seminars.map(({ id }) => `/seminars/${id}`),
        ...courses.map(({ id }) => `/courses/${id}`),
        ...posts.map(({ id }) => `/blog/${id}`),
        ...mentors.map(({ id }) => `/mentors/${id}`),
    ];
    // Not the hidden pages, and not what is under them: /blog and /blog/ai-future
    const isShown = (path) => !places.hiddenLinks.some((link) => path === link || path.startsWith(`${link}/`));
    const lines = paths.filter(isShown).map((path) => `    <url><loc>${encodeURI(config.siteUrl + path)}</loc></url>`);

    response
        .type('application/xml')
        .send(
            `<?xml version="1.0" encoding="UTF-8"?>\n<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n${lines.join('\n')}\n</urlset>\n`
        );
}
