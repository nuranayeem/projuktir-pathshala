import { Router } from 'express';
import { getRobots, getSitemap } from '../controllers/seoController.js';

export const seoRoutes = Router();

seoRoutes.get('/robots.txt', getRobots);
seoRoutes.get('/sitemap.xml', getSitemap);
