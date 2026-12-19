import { fileURLToPath } from 'node:url';

/* All settings of the server. They come from the .env file */

function readRequired(name) {
    const value = process.env[name];
    if (!value) {
        throw new Error(`${name} is missing. Copy server/.env.example to server/.env and fill it in.`);
    }
    return value;
}

export const config = {
    port: Number(process.env.PORT) || 5000,
    mongoUri: readRequired('MONGODB_URI'),
    jwtSecret: readRequired('JWT_SECRET'),
    siteUrl: (process.env.SITE_URL || 'https://www.projuktirpathshalabd.com').replace(/\/+$/, ''), // for Google
    clientFolder: fileURLToPath(new URL('../../../client/dist', import.meta.url)), // after "npm run build"
    isOnline: process.env.NODE_ENV === 'production', // true on the real website
};
