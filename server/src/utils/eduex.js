import { config } from '../config/env.js';
import { messages } from '../constants/messages.js';
import { ApiError } from './ApiError.js';

/* The content from EduEx, the Laravel dashboard: docs/eduex-dashboard.md
   { courseCategories, blogCategories, courses, mentors, posts } */

const KEEP_FOR = 5 * 1000; // a change in EduEx is on the website after 5 seconds at most
const WAIT_FOR = 10 * 1000;

let content = null;
let loadedAt = 0;
let loading = null;

/* Many visitors at the same time are one request to EduEx */
export async function getEduexContent() {
    if (content && Date.now() - loadedAt < KEEP_FOR) return content;

    loading ??= loadContent().finally(() => (loading = null));
    try {
        await loading;
    } catch (error) {
        console.error('EduEx does not answer:', error.message);
        // The visitors keep seeing the last content
        if (!content) throw new ApiError(503, messages.serviceUnavailable);
    }
    return content;
}

async function loadContent() {
    const response = await fetch(`${config.eduexUrl}/api/site-content`, {
        headers: { Accept: 'application/json' },
        signal: AbortSignal.timeout(WAIT_FOR),
    });
    if (!response.ok) throw new Error(`GET /api/site-content: ${response.status}`);

    const answer = await response.json();
    if (!answer.courses?.length || !answer.mentors?.length || !answer.posts?.length) {
        throw new Error('the pages need at least one course, one mentor and one blog post');
    }
    content = answer;
    loadedAt = Date.now();
}
