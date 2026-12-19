import { config } from '../config/env.js';

/* The dashboard has another address than the website. The browser asks here if it may use the API */
export function allowDashboard(request, response, next) {
    const origin = request.get('Origin');
    response.vary('Origin');

    if (config.dashboardUrls.includes(origin)) {
        response.set({
            'Access-Control-Allow-Origin': origin,
            'Access-Control-Allow-Credentials': 'true', // the sign in cookie
            'Access-Control-Allow-Methods': 'GET, POST, PUT, DELETE',
            'Access-Control-Allow-Headers': 'Content-Type',
        });
    }
    if (request.method === 'OPTIONS') return response.sendStatus(204);
    next();
}
