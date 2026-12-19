import { createContext, useContext, useEffect } from 'react';
import { saveItem, useBrowserState } from './BrowserContext';
import { findCourse, getModes, getPrices } from '../utils/courses';

const CartContext = createContext();
const KEY = 'pp-cart';

/* The cart is kept in the visitor's browser: [{ courseId: 3, mode: 'online' }] */
function readCart(storage = localStorage) {
    try {
        const saved = JSON.parse(storage.getItem(KEY)) || [];
        // A course can be deleted or changed since the last visit
        return saved.filter(({ courseId, mode }) => {
            const course = findCourse(courseId);
            return course && getModes(course).some(({ id }) => id === mode);
        });
    } catch {
        return [];
    }
}

/* Keeps the cart for the whole website */
export function CartProvider({ children }) {
    const [cart, setCart] = useBrowserState(readCart);

    // Another tab of the website changed the cart
    useEffect(() => {
        const handleStorage = (event) => event.key === KEY && setCart(readCart());
        window.addEventListener('storage', handleStorage);
        return () => window.removeEventListener('storage', handleStorage);
    }, []);

    function saveCart(newCart) {
        saveItem(KEY, JSON.stringify(newCart));
        setCart(newCart);
    }

    /* Adds a course, or changes its mode when it is already in the cart */
    function putInCart(courseId, mode) {
        const isInCart = cart.some((item) => item.courseId === courseId);
        saveCart(
            isInCart
                ? cart.map((item) => (item.courseId === courseId ? { courseId, mode } : item))
                : [...cart, { courseId, mode }]
        );
    }

    function removeFromCart(courseId) {
        saveCart(cart.filter((item) => item.courseId !== courseId));
    }

    function emptyCart() {
        saveCart([]);
    }

    // The cart with everything the pages show
    const items = cart.map(({ courseId, mode }) => {
        const course = findCourse(courseId);
        return { course, mode, ...getPrices(course, mode) };
    });

    return (
        <CartContext.Provider value={{ cart, items, putInCart, removeFromCart, emptyCart }}>
            {children}
        </CartContext.Provider>
    );
}

export function useCart() {
    return useContext(CartContext);
}
