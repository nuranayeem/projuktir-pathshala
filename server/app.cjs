/* Only for cPanel ("Setup Node.js App"): it starts this file, and it can not read the .env file or
   start an ES module by itself. Everywhere else "npm start" does the same. See docs/deploy-cpanel.md */
process.loadEnvFile(`${__dirname}/.env`);

import('./src/index.js').catch((error) => {
    console.error(error);
    process.exit(1);
});
