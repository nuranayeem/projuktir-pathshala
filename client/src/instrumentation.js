/* Runs once when the Next.js server starts.

   The website draws a page first on the server, then in the browser of the visitor. Dates such as
   "the next seminar" must be the same in both: our visitors are in Bangladesh. Vercel does not let a
   project set TZ in its settings, so it is set here. */
export function register() {
    process.env.TZ = 'Asia/Dhaka';
}
