import { readFile } from 'node:fs/promises';
import { config } from '../config/env.js';
import { legalPages } from '../constants/legalPages.js';
import { Course } from '../models/Course.js';
import { Mentor } from '../models/Mentor.js';
import { Post } from '../models/Post.js';
import { Seminar } from '../models/Seminar.js';
import { addPageInfo } from '../utils/pageInfo.js';

const SITE_NAME = 'প্রযুক্তির পাঠশালা ইনস্টিটিউট';
const CAMPUS = 'ফ্ল্যাট ৬/এ, লেভেল ৭, বাড়ি ১০, রোড ০২, সেক্টর ০৬, উত্তরা, ঢাকা ১২৩০';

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
    ...Object.keys(legalPages).map((id) => `/legal/${id}`),
];

/* GET /robots.txt: tells Google where the list of pages is */
export function getRobots(request, response) {
    response.type('text/plain').send(`User-agent: *\nAllow: /\n\nSitemap: ${config.siteUrl}/sitemap.xml\n`);
}

/* GET /sitemap.xml: all pages of the website, for Google */
export async function getSitemap(request, response) {
    const [seminars, courses, posts, mentors] = await Promise.all(
        [Seminar, Course, Post, Mentor].map((model) => model.distinct('_id'))
    );
    const paths = [
        ...PAGES,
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

/* GET /legal/:id on the real website: index.html with the title and the text of the policy in it */
export async function showLegalPage(request, response) {
    const html = await readIndexHtml();
    const { id } = request.params;
    if (!Object.hasOwn(legalPages, id)) return response.status(404).send(html);

    const { title, description } = legalPages[id];
    const link = `${config.siteUrl}/legal/${id}`;

    response.send(
        addPageInfo(html, {
            title: `${title} | ${SITE_NAME}`,
            description,
            link,
            image: `${config.siteUrl}/images/logo.png`,
            data: {
                '@context': 'https://schema.org',
                '@type': 'WebPage',
                name: title,
                description,
                url: link,
                inLanguage: 'bn',
                publisher: { '@type': 'Organization', name: SITE_NAME, url: config.siteUrl },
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
    const image = new URL(course?.image || '/images/logo.png', config.siteUrl).href;
    const isOnline = seminar.venue === 'online';

    response.send(
        addPageInfo(html, {
            title: `${seminar.title.bn} | ফ্রি সেমিনার | ${SITE_NAME}`,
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
                    : { '@type': 'Place', name: SITE_NAME, address: CAMPUS },
                image,
                isAccessibleForFree: true,
                organizer: { '@type': 'Organization', name: SITE_NAME, url: config.siteUrl },
            },
        })
    );
}
