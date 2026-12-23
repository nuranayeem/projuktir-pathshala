import { loadContent, loadLanguage } from '../server/website';
import NotFoundPage from '../views/NotFoundPage';

/* 404: Next.js shows it for every address that is not a page, with the status 404 */
export async function generateMetadata() {
    // When the server does not answer, app/layout.jsx shows the 503 page with its own title
    const [language, content] = await Promise.all([loadLanguage(), loadContent().catch(() => null)]);
    return { title: content?.sections.notFoundPage.pageTitle[language], robots: { index: false } };
}

export default function NotFound() {
    return <NotFoundPage />;
}
