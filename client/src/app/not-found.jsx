import { loadLanguage } from '../server/website';
import { notFoundPage } from '../content/errorPages';
import NotFoundPage from '../views/NotFoundPage';

/* 404: Next.js shows it for every address that is not a page, with the status 404 */
export async function generateMetadata() {
    const language = await loadLanguage();
    return { title: notFoundPage.pageTitle[language] || notFoundPage.pageTitle.bn, robots: { index: false } };
}

export default function NotFound() {
    return <NotFoundPage />;
}
