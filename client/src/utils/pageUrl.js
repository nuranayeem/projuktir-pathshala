const OLD_SITE = 'https://projuktir-pathshala.vercel.app/';

/* Turns a link from the content files into a real address.
   Pages that are not made in React yet open on the old website.
   When a new page is ready, add it here, like index.html. */
export function pageUrl(link) {
    if (link === 'index.html') {
        return '/';
    }

    // #section, phone number, e-mail or a full address: nothing to change
    if (/^(#|tel:|mailto:|https?:)/.test(link)) {
        return link;
    }

    return OLD_SITE + link;
}
