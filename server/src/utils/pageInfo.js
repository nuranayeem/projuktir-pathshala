function escapeHtml(text) {
    return String(text)
        .replaceAll('&', '&amp;')
        .replaceAll('"', '&quot;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;');
}

/* Puts what Google and Facebook read into the <head> of index.html.

   title, description  shown in the search results
   link                the one right address of the page
   image               photo when the link is shared
   data                details for Google, see schema.org */
export function addPageInfo(html, { title, description, link, image, data }) {
    const tags = [
        `<title>${escapeHtml(title)}</title>`,
        `<meta name="description" content="${escapeHtml(description)}" />`,
        `<link rel="canonical" href="${escapeHtml(link)}" />`,
        `<meta property="og:type" content="website" />`,
        `<meta property="og:title" content="${escapeHtml(title)}" />`,
        `<meta property="og:description" content="${escapeHtml(description)}" />`,
        `<meta property="og:url" content="${escapeHtml(link)}" />`,
        `<meta property="og:image" content="${escapeHtml(image)}" />`,
        `<script type="application/ld+json">${JSON.stringify(data).replaceAll('<', '\\u003c')}</script>`,
    ];

    return html
        .replace(/<title>[^<]*<\/title>/, '')
        .replace(/<meta\s+name="description"[^>]*>/, '')
        .replace('</head>', () => `${tags.join('\n')}\n</head>`);
}
