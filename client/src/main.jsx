import { StrictMode } from 'react';
import { createRoot } from 'react-dom/client';

import './styles/fonts.css';
import './styles/variables.css';
import './styles/base.css';
import { loadSiteData } from './content/siteData';
import { loadUser } from './utils/account';
import ServerError from './layout/ServerError/ServerError';

const root = createRoot(document.getElementById('root'));

/* First the content and the signed in user come from the server, then the website opens */
async function openWebsite() {
    let user;

    try {
        [user] = await Promise.all([loadUser(), loadSiteData()]);
    } catch {
        root.render(<ServerError />);
        return;
    }

    const { default: App } = await import('./App'); // now, because the pages need the content
    root.render(
        <StrictMode>
            <App user={user} />
        </StrictMode>
    );
}

openWebsite();
