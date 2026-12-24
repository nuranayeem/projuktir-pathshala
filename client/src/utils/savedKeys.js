/* What the browser keeps for the visitor (localStorage, with a copy in a cookie for the server):
   the language, the cart, the view of the course list, the wishlist and the offer reminders */
export const LANGUAGE_KEY = 'pp-language';
export const SAVED_KEYS = [LANGUAGE_KEY, 'pp-cart', 'pp-view', 'pp-wish', 'pp-remind'];
