import { useLanguage } from '../../../context/LanguageContext';
import { useCart } from '../../../context/CartContext';
import { cartPage } from '../../../content/sections';
import { courseLink, isSelfPaced } from '../../../utils/courses';
import ModeChoice from '../../../components/ModeChoice/ModeChoice';
import SmartLink from '../../../components/SmartLink/SmartLink';
import './CartItem.css';

/* One course in the cart */
export default function CartItem({ item }) {
    const { t, formatNumber } = useLanguage();
    const { putInCart, removeFromCart } = useCart();
    const { course, mode, price, oldPrice } = item;

    return (
        <li className="cart-item">
            <SmartLink link={courseLink(course)} className="cart-item-photo">
                <img src={course.image} alt="" />
            </SmartLink>

            <div className="cart-item-text">
                <h3>
                    <SmartLink link={courseLink(course)}>{course.title}</SmartLink>
                </h3>
                {!isSelfPaced(course) && (
                    <ModeChoice
                        course={course}
                        mode={mode}
                        onChange={(newMode) => putInCart(course.id, newMode)}
                        isSmall
                    />
                )}
            </div>

            <div className="cart-item-price">
                <b>{price === 0 ? t(cartPage.free) : `৳${formatNumber(price)}`}</b>
                {oldPrice > price && <del>৳{formatNumber(oldPrice)}</del>}
            </div>

            <button
                type="button"
                className="cart-item-remove"
                aria-label={t(cartPage.remove)}
                title={t(cartPage.remove)}
                onClick={() => removeFromCart(course.id)}
            >
                <i className="fa-solid fa-trash-can"></i>
            </button>
        </li>
    );
}
