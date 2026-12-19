import { config } from '../config/env.js';
import { getSection } from '../content/sections.js';
import { Course } from '../models/Course.js';
import { Mentor } from '../models/Mentor.js';
import { Post } from '../models/Post.js';
import { Seminar } from '../models/Seminar.js';

/* robots.txt and sitemap.xml. The title and the text of every page for Google
   come from the website itself: client/src/server/pageInfo.js */

/* Pages that are not in the database */
const PAGES = [
    '/',
    '/courses',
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
    const [legalPages, seminars, courses, posts, mentors] = await Promise.all([
        getSection('legalPages'),
        ...[Seminar, Course, Post, Mentor].map((model) => model.distinct('_id')),
    ]);
    const paths = [
        ...PAGES,
        ...legalPages.map(({ id }) => `/legal/${id}`),
        ...seminars.map((id) => `/seminars/${id}`),
        ...courses.map((id) => `/courses/${id}`),
        ...posts.map((id) => `/blog/${id}`),
        ...mentors.map((id) => `/mentors/${id}`),
    ];
    const lines = paths.map((path) => `    <url><loc>${encodeURI(config.siteUrl + path)}</loc></url>`);

    response
        .type('application/xml')
        .send(
            `<?xml version="1.0" encoding="UTF-8"?>\n<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n${lines.join('\n')}\n</urlset>\n`
        );
}
