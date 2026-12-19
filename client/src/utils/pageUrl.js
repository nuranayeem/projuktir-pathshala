const OLD_SITE = 'https://projuktir-pathshala.vercel.app/';

/* Pages that are ready in React. When a new page is ready, add it here. */
const READY_PAGES = {
    'index.html': '/',
    'courses.html': '/courses',
};

/* Turns a link from the content files into a real address:
   courses.html?cat=web  becomes  /courses?cat=web
   Pages that are not made in React yet open on the old website. */
export function pageUrl(link) {
    // #section, phone number, e-mail or a full address: nothing to change
    if (/^(#|tel:|mailto:|https?:)/.test(link)) {
        return link;
    }

    const page = link.split(/[?#]/)[0]; // courses.html
    const ending = link.slice(page.length); // ?cat=web

    if (READY_PAGES[page]) {
        return READY_PAGES[page] + ending;
    }
    return OLD_SITE + link;
}
