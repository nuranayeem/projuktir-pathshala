import { json, Router } from 'express';
import * as inbox from '../controllers/admin/inboxController.js';
import * as layout from '../controllers/admin/layoutController.js';
import * as lists from '../controllers/admin/listController.js';
import { addBlobMedia, addMedia, deleteMedia, getUploadToken } from '../controllers/admin/mediaController.js';
import * as sections from '../controllers/admin/sectionController.js';
import { checkId } from '../middleware/checkId.js';
import { requireAdmin } from '../middleware/requireAdmin.js';
import { uploadFile } from '../middleware/upload.js';

/* The API of the dashboard. Everything here is only for an admin. See docs/dashboard-api.md */
export const adminRoutes = Router();

adminRoutes.use(requireAdmin);
adminRoutes.use(json({ limit: '1mb' })); // a section can be long

adminRoutes.get('/summary', inbox.getSummary);

/* Texts, links, pictures and videos of every section */
adminRoutes.get('/sections', sections.getSectionList);
adminRoutes
    .route('/sections/:id')
    .all(sections.checkSection)
    .get(sections.getOneSection)
    .put(sections.saveSection)
    .delete(sections.resetSection);

/* The pages with their sections: hide, delete, bring back, and the texts for Google */
adminRoutes.get('/layout', layout.getLayout);
adminRoutes.put('/layout/:id', layout.saveStatus);
adminRoutes.route('/seo/:id').get(layout.getSeo).put(layout.saveSeo);

/* Uploaded pictures and videos */
adminRoutes.get('/media', inbox.getMedia);
adminRoutes.post('/media', uploadFile, addMedia);
adminRoutes.post('/media/upload-token', getUploadToken); // only on Vercel: big files, see the docs
adminRoutes.post('/media/blob', addBlobMedia); // only on Vercel
adminRoutes.delete('/media/:id', checkId, deleteMedia);

/* Courses that students bought */
adminRoutes.get('/orders', inbox.getOrders);
adminRoutes.put('/orders/:id', checkId, inbox.changeOrder);

/* What visitors send */
adminRoutes.get('/messages', inbox.getMessages);
adminRoutes.put('/messages/:id', checkId, inbox.changeMessage);
adminRoutes.delete('/messages/:id', checkId, inbox.deleteMessage);
adminRoutes.get('/registrations', inbox.getRegistrations);
adminRoutes.delete('/registrations/:id', checkId, inbox.deleteRegistration);
adminRoutes.get('/subscribers', inbox.getSubscribers);
adminRoutes.delete('/subscribers/:id', checkId, inbox.deleteSubscriber);
adminRoutes.get('/comments', inbox.getComments);
adminRoutes.post('/comments/:id/reply', checkId, inbox.replyToComment);
adminRoutes.delete('/comments/:id', checkId, inbox.deleteComment);
adminRoutes.get('/users', inbox.getUsers);
adminRoutes.put('/users/:id', checkId, inbox.changeTeacher);

/* Courses, posts, mentors, reviews, stories, offers and seminars */
adminRoutes.route('/:list').all(lists.findList).get(lists.getItems).post(lists.addItem);
adminRoutes.post('/:list/order', lists.findList, lists.orderItems);
adminRoutes
    .route('/:list/:id')
    .all(lists.findList, lists.findItem)
    .get(lists.getItem)
    .put(lists.changeItem)
    .delete(lists.deleteItem);
