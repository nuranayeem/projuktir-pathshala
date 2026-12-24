import { notFound } from 'next/navigation';
import { FIRST_LANGUAGE } from '../utils/firstLanguage';
import { loadContent, loadLanguage, SITE_URL } from './website';

/* The title and the text Google shows for every page. They are the same texts the page itself
   shows in the browser tab (hooks/usePageTitle.js), in the language of the visitor.

   A few pages also tell Google and Facebook more (seo): the one right address of the page,
   a photo for a shared link and details from schema.org. */

function translate(text, language) {
    if (text && typeof text === 'object') return text[language] ?? text[FIRST_LANGUAGE];
    return text;
}

/* For the generateMetadata() of a page.
   getInfo(content, params) gives { title, description, seo, isUnknown }, the texts as { bn, en }
   page  its name in server/src/content/layout.js: the dashboard has its description and picture,
         and a hidden page is not found */
export function pageInfo(getInfo, page) {
    return async function generateMetadata({ params }) {
        let content;
        let language;
        try {
            [content, language] = await Promise.all([loadContent(), loadLanguage()]);
        } catch {
            return {}; // the server does not answer: the website says so (app/layout.jsx)
        }

        if (isHidden(content, page)) notFound();

        const values = await readParams(params);
        const ownInfo = getInfo(content, values);
        const info = values.id ? ownInfo : addSaved(ownInfo, content, page); // a post has its own texts
        if (!info) return {};

        const metadata = { title: translate(info.title, language) };
        if (info.description) metadata.description = translate(info.description, language);
        if (info.isUnknown) metadata.robots = { index: false }; // the address is wrong: not for Google

        if (info.seo) {
            const { title, description, link, image } = info.seo;
            metadata.alternates = { canonical: link };
            metadata.openGraph = { type: 'website', title, description, url: link, images: [image] };
        }
        return metadata;
    };
}

/* Hidden or deleted in the dashboard */
export function isHidden({ places }, page) {
    return Boolean(page && places?.hidden.includes(page));
}

/* The description and the picture of the dashboard, for a page that has them */
function addSaved(info, { places, sections }, page) {
    const saved = places?.seo[page];
    if (!info || !saved) return info;

    const image = saved.image ? new URL(saved.image, SITE_URL).href : (info.seo?.image ?? getLogo(sections));
    if (info.seo) return { ...info, seo: { ...info.seo, image } };

    const description = saved.description ?? info.description;
    const link = SITE_URL + PATHS[page];
    return {
        ...info,
        description,
        seo: { title: info.title[FIRST_LANGUAGE], description: description?.[FIRST_LANGUAGE], link, image },
    };
}

const PATHS = {
    courses: '/courses',
    offers: '/offers',
    about: '/about',
    contact: '/contact',
    blog: '/blog',
    mentors: '/mentors',
    reviews: '/reviews',
    stories: '/success-stories',
    signIn: '/sign-in',
};

/* { id: 'ai-future' } of the address, written normally */
export async function readParams(params) {
    const values = { ...(await params) };
    for (const [name, value] of Object.entries(values)) {
        try {
            values[name] = decodeURIComponent(value);
        } catch {
            // already normal
        }
    }
    return values;
}

function getSiteName(sections) {
    return sections.legalText.siteName[FIRST_LANGUAGE];
}

function getLogo(sections) {
    return new URL(sections.logo.image, SITE_URL).href;
}

/* ---------- The pages ---------- */

/* The page only takes its title from one section: sectionTitle('coursesPage') */
export function sectionTitle(name) {
    return ({ sections }) => ({ title: sections[name].pageTitle });
}

export function homeInfo({ sections }) {
    const link = `${SITE_URL}/`;
    const image = getLogo(sections);

    return {
        title: sections.siteTitle,
        description: sections.siteDescription,
        seo: {
            title: sections.siteTitle[FIRST_LANGUAGE],
            description: sections.siteDescription[FIRST_LANGUAGE],
            link,
            image,
            data: {
                '@context': 'https://schema.org',
                '@type': 'EducationalOrganization',
                name: getSiteName(sections),
                description: sections.siteDescription[FIRST_LANGUAGE],
                url: link,
                logo: image,
            },
        },
    };
}

export function courseInfo({ sections, courses }, { id }) {
    const { pageText } = sections;
    const course = courses.find((item) => item.id === Number(id));
    if (!course) return { title: pageText.notFound };

    return {
        title: {
            bn: `${course.title} | ${pageText.siteName.bn}`,
            en: `${course.title} | ${pageText.siteName.en}`,
        },
    };
}

export function postInfo({ sections, posts }, { id }) {
    const { postPage } = sections;
    const newestPost = [...posts].sort((a, b) => b.date.localeCompare(a.date))[0];
    const post = posts.find((item) => item.id === id) || newestPost;
    if (!post) return null;

    return {
        title: {
            bn: `${post.title.bn} | ${postPage.siteName.bn}`,
            en: `${post.title.en} | ${postPage.siteName.en}`,
        },
    };
}

export function mentorInfo({ sections, mentors }, { id }) {
    const { mentorProfile } = sections;
    const mentor = mentors.find((item) => item.id === id);
    if (!mentor) return null; // the page goes to all mentors

    return {
        title: {
            bn: `${mentor.name.bn} | ${mentorProfile.siteName.bn}`,
            en: `${mentor.name.en} | ${mentorProfile.siteName.en}`,
        },
    };
}

/* An unknown address shows the first policy, like the page */
export function legalInfo({ sections }, { id }) {
    const { legalPages, legalText } = sections;
    const page = legalPages.find((item) => item.id === id);
    const shownPage = page || legalPages[0];
    const info = {
        title: {
            bn: `${shownPage.name.bn} | ${legalText.siteName.bn}`,
            en: `${shownPage.name.en} | ${legalText.siteName.en}`,
        },
        description: shownPage.googleText,
    };
    if (!page) return { ...info, isUnknown: true };

    const siteName = getSiteName(sections);
    const title = `${page.name[FIRST_LANGUAGE]} | ${siteName}`;
    const description = page.googleText[FIRST_LANGUAGE];
    const link = `${SITE_URL}/legal/${page.id}`;

    info.seo = {
        title,
        description,
        link,
        image: getLogo(sections),
        data: {
            '@context': 'https://schema.org',
            '@type': 'WebPage',
            name: page.name[FIRST_LANGUAGE],
            description,
            url: link,
            inLanguage: FIRST_LANGUAGE,
            publisher: { '@type': 'Organization', name: siteName, url: SITE_URL },
        },
    };
    return info;
}

export function seminarInfo({ sections, seminars, courses }, { id }) {
    const { seminarPage, campusMap } = sections;
    const seminar = seminars.find((item) => item.id === id);
    if (!seminar) return null; // the page goes to the list of seminars

    const course = courses.find((item) => item.id === seminar.courseId);
    const siteName = getSiteName(sections);
    const link = `${SITE_URL}/seminars/${seminar.id}`;
    const image = course ? new URL(course.image, SITE_URL).href : getLogo(sections);
    const isOnline = seminar.venue === 'online';

    return {
        title: {
            bn: `${seminar.title.bn} | ${seminarPage.siteName.bn}`,
            en: `${seminar.title.en} | ${seminarPage.siteName.en}`,
        },
        description: seminar.about,
        seo: {
            title: `${seminar.title[FIRST_LANGUAGE]} | Free Seminar | ${siteName}`,
            description: seminar.about[FIRST_LANGUAGE],
            link,
            image,
            data: {
                '@context': 'https://schema.org',
                '@type': 'Event',
                name: seminar.title[FIRST_LANGUAGE],
                description: seminar.about[FIRST_LANGUAGE],
                startDate: new Date(seminar.date).toISOString(),
                eventStatus: 'https://schema.org/EventScheduled',
                eventAttendanceMode: `https://schema.org/${isOnline ? 'Online' : 'Offline'}EventAttendanceMode`,
                location: isOnline
                    ? { '@type': 'VirtualLocation', url: link }
                    : { '@type': 'Place', name: siteName, address: campusMap.address[FIRST_LANGUAGE] },
                image,
                isAccessibleForFree: true,
                organizer: { '@type': 'Organization', name: siteName, url: SITE_URL },
            },
        },
    };
}

/* The details for Google (schema.org) of a page, or nothing */
export async function loadPageData(getInfo, params) {
    try {
        const info = getInfo(await loadContent(), await readParams(params));
        return info?.seo?.data || null;
    } catch {
        return null;
    }
}
