import { notFound } from 'next/navigation';
import { isHidden } from './pageInfo';
import { loadContent } from './website';

/* <ShownPage page="blog">…</ShownPage>: a page that is hidden or deleted in the dashboard is not found (404) */
export default async function ShownPage({ page, children }) {
    // When the server does not answer, the website says so itself (app/layout.jsx)
    const content = await loadContent().catch(() => null);
    if (content && isHidden(content, page)) notFound();

    return children;
}
