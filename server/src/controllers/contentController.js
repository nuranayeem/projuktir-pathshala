import { getSiteContent } from '../utils/siteContent.js';

/* GET /api/content: everything the pages show, in one request */
export async function getContent(request, response) {
    response.json(await getSiteContent());
}
