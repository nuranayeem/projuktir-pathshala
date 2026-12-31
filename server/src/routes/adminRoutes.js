import { json, Router } from 'express';
import * as accounts from '../controllers/admin/accountController.js';
import * as inbox from '../controllers/admin/inboxController.js';
import * as layout from '../controllers/admin/layoutController.js';
import * as lists from '../controllers/admin/listController.js';
import { addMedia, deleteMedia } from '../controllers/admin/mediaController.js';
import * as inboxOfAll from '../controllers/admin/messagesController.js';
import * as sections from '../controllers/admin/sectionController.js';
import { getWishlist, removeForStudent } from '../controllers/wishlistController.js';
import { checkBkash } from '../controllers/admin/paymentController.js';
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
adminRoutes.delete('/media/:id', checkId, deleteMedia);

/* Courses that students bought */
adminRoutes.get('/orders', inbox.getOrders);
adminRoutes.put('/orders/:id', checkId, inbox.changeOrder);

/* "Save and check the connection" of bKash in the dashboard */
adminRoutes.post('/payments/bkash/check', checkBkash);

/* What visitors send with any form, in one list */
adminRoutes.get('/inbox', inboxOfAll.getInbox);
adminRoutes.get('/inbox/unread', inboxOfAll.getUnread);
adminRoutes
    .route('/inbox/:kind/:id')
    .all(checkId)
    .get(inboxOfAll.getInboxItem)
    .put(inboxOfAll.changeInboxItem)
    .delete(inboxOfAll.deleteInboxItem);

/* The same, each form alone */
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
adminRoutes.route('/users/:id/account').all(checkId).put(accounts.changeAccount).delete(accounts.deleteAccount);
adminRoutes.post('/users/:id/check-password', checkId, accounts.checkOwnPassword);
adminRoutes.put('/users/:id/courses/:courseId', checkId, accounts.changeCourse);
adminRoutes.get('/users/:id/wishlist', checkId, getWishlist);
adminRoutes.delete('/users/:id/wishlist/:courseId', checkId, removeForStudent);

/* Courses, posts, mentors, reviews, stories, offers and seminars */
adminRoutes.route('/:list').all(lists.findList).get(lists.getItems).post(lists.addItem);
adminRoutes.post('/:list/order', lists.findList, lists.orderItems);
adminRoutes
    .route('/:list/:id')
    .all(lists.findList, lists.findItem)
    .get(lists.getItem)
    .put(lists.changeItem)
    .delete(lists.deleteItem);
