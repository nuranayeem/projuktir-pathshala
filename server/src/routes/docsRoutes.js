import { Router } from 'express';
import swaggerUi from 'swagger-ui-express';
import { openApi } from '../docs/openapi.js';

/* http://localhost:5000/api/docs: shows the API and tries it. Only on the computer of a developer */
export const docsRoutes = Router();

docsRoutes.get('/openapi.json', (request, response) => response.json(openApi));
docsRoutes.use(
    swaggerUi.serve,
    swaggerUi.setup(openApi, {
        customSiteTitle: 'Projuktir Pathshala API',
        swaggerOptions: {
            docExpansion: 'none',
            filter: true,
            tryItOutEnabled: true,
            displayRequestDuration: true,
        },
    })
);
