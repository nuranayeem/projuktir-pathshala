import { readFile } from 'node:fs/promises';
import { config } from '../config/env.js';
import { getSection } from '../content/sections.js';
import { Course } from '../models/Course.js';
import { Mentor } from '../models/Mentor.js';
import { Post } from '../models/Post.js';
import { Seminar } from '../models/Seminar.js';
import { addPageInfo } from '../utils/pageInfo.js';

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

function readIndexHtml() {
    return readFile(`${config.clientFolder}/index.html`, 'utf8');
}

async function getSiteName() {
    const { siteName } = await getSection('legalText');
    return siteName.bn;
}

async function getLogo() {
    const { image } = await getSection('logo');
    return new URL(image, config.siteUrl).href;
}

/* GET / on the real website: the title and the text from the dashboard */
export async function showHomePage(request, response) {
    const [html, title, description, siteName, image] = await Promise.all([
        readIndexHtml(),
        getSection('siteTitle'),
        getSection('siteDescription'),
        getSiteName(),
        getLogo(),
    ]);
    const link = `${config.siteUrl}/`;

    response.send(
        addPageInfo(html, {
            title: title.bn,
            description: description.bn,
            link,
            image,
            data: {
                '@context': 'https://schema.org',
                '@type': 'EducationalOrganization',
                name: siteName,
                description: description.bn,
                url: link,
                logo: image,
            },
        })
    );
}

/* GET /legal/:id on the real website: index.html with the title and the text of the policy in it */
export async function showLegalPage(request, response) {
    const html = await readIndexHtml();
    const legalPages = await getSection('legalPages');
    const page = legalPages.find(({ id }) => id === request.params.id);
    if (!page) return response.status(404).send(html);

    const siteName = await getSiteName();
    const title = page.name.bn;
    const description = page.googleText.bn;
    const link = `${config.siteUrl}/legal/${page.id}`;

    response.send(
        addPageInfo(html, {
            title: `${title} | ${siteName}`,
            description,
            link,
            image: await getLogo(),
            data: {
                '@context': 'https://schema.org',
                '@type': 'WebPage',
                name: title,
                description,
                url: link,
                inLanguage: 'bn',
                publisher: { '@type': 'Organization', name: siteName, url: config.siteUrl },
            },
        })
    );
}

/* GET /seminars/:id on the real website: index.html with the title, the text and the date of the
   seminar in it, so Google and Facebook can read them without running the website */
export async function showSeminarPage(request, response) {
    const html = await readIndexHtml();
    const seminar = await Seminar.findById(request.params.id).lean();
    if (!seminar) return response.status(404).send(html);

    const course = await Course.findById(seminar.courseId).lean();
    const link = `${config.siteUrl}/seminars/${seminar._id}`;
    const image = course ? new URL(course.image, config.siteUrl).href : await getLogo();
    const siteName = await getSiteName();
    const campus = await getSection('campusMap');
    const isOnline = seminar.venue === 'online';

    response.send(
        addPageInfo(html, {
            title: `${seminar.title.bn} | ফ্রি সেমিনার | ${siteName}`,
            description: seminar.about.bn,
            link,
            image,
            data: {
                '@context': 'https://schema.org',
                '@type': 'Event',
                name: seminar.title.bn,
                description: seminar.about.bn,
                startDate: seminar.date.toISOString(),
                eventStatus: 'https://schema.org/EventScheduled',
                eventAttendanceMode: `https://schema.org/${isOnline ? 'Online' : 'Offline'}EventAttendanceMode`,
                location: isOnline
                    ? { '@type': 'VirtualLocation', url: link }
                    : { '@type': 'Place', name: siteName, address: campus.address.bn },
                image,
                isAccessibleForFree: true,
                organizer: { '@type': 'Organization', name: siteName, url: config.siteUrl },
            },
        })
    );
}
