import { existsSync } from 'node:fs';
import { createRequire } from 'node:module';
import { config } from './config/env.js';

/* Online this server also shows the website: the Next.js app in the client folder,
   after "npm run build". Everything that is not the API, /uploads, robots.txt or sitemap.xml
   goes to it (app.js).

   Next.js asks this same server for the content (client/src/server/website.js). */
export async function startWebsite() {
    if (!existsSync(`${config.clientFolder}/.next/BUILD_ID`)) {
        console.warn('The website is not built yet: run "npm run build" first. Only the API works now.');
        return null;
    }

    process.env.API_URL ||= `http://127.0.0.1:${config.port}`;

    // The website draws a page first here, then in the browser of the visitor. Dates such as
    // "the next seminar" must be the same in both: our visitors are in Bangladesh.
    process.env.TZ ||= 'Asia/Dhaka';

    // Next.js and React are packages of the client, not of the server
    const require = createRequire(`${config.clientFolder}/package.json`);
    const next = require('next');

    const website = next({ dev: false, dir: config.clientFolder });
    await website.prepare();
    return website.getRequestHandler();
}
