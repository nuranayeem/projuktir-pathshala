import '../styles/fonts.css';
import '../styles/variables.css';
import '../styles/base.css';
import { loadContent, loadLanguage, loadSaved, loadUser } from '../server/website';
import { serverErrorPage } from '../content/errorPages';
import ServerError from '../layout/ServerError/ServerError';
import Website from '../layout/Website/Website';

/* Every page. A page can change the title and the text for Google, see src/server/pageInfo.js */
const metadata = {
    title: 'Projuktir Pathshala Institute | Freelancing & IT Training',
    description: 'Projuktir Pathshala Institute: freelancing and IT training, online and offline.',
    icons: { icon: '/images/logo.png' },
};

/* When the server does not answer, the 503 page has its own title, and Google does not keep it */
export async function generateMetadata() {
    try {
        await loadContent();
        return metadata;
    } catch {
        const language = await loadLanguage();
        return {
            ...metadata,
            title: serverErrorPage.pageTitle[language] || serverErrorPage.pageTitle.en,
            robots: { index: false },
        };
    }
}

/* children  the page of the address
   popup     a seminar that opens over the page (app/@popup) */
export default async function RootLayout({ children, popup }) {
    const now = Date.now();
    const saved = await loadSaved();
    const language = await loadLanguage();

    // First the content and the signed in user come from the server, then the website opens
    let data;
    let user;
    try {
        [data, user] = await Promise.all([loadContent(), loadUser()]);
    } catch {
        data = null;
    }

    return (
        <html lang={language}>
            <head>
                {/* Fonts: Noto Serif Bengali and Google Sans. The heading font is in src/styles/fonts.css */}
                <link rel="preconnect" href="https://fonts.googleapis.com" />
                <link rel="preconnect" href="https://fonts.gstatic.com" crossOrigin="" />
                <link
                    rel="stylesheet"
                    href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400..700&family=Noto+Serif+Bengali:wght@400..700&display=swap"
                />

                {/* Icons: Font Awesome */}
                <link
                    rel="stylesheet"
                    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
                />
            </head>
            <body>
                {data ? (
                    <Website data={data} user={user} saved={saved} now={now} popup={popup}>
                        {children}
                    </Website>
                ) : (
                    <ServerError language={language} />
                )}
            </body>
        </html>
    );
}
