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
    isOnline: process.env.NODE_ENV === 'production', // true on the real website
};
