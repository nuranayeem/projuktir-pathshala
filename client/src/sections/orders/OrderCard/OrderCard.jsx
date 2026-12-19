import { useLanguage } from '../../../context/LanguageContext';
import { cartPage, checkoutPage, ordersPage } from '../../../content/sections';
import { findMode } from '../../../utils/courses';
import { getDateText } from '../../../utils/dates';
import SmartLink from '../../../components/SmartLink/SmartLink';
import './OrderCard.css';

/* One order of the student */
export default function OrderCard({ order }) {
    const { t, formatNumber } = useLanguage();
    const { number, items, coupon, discount, total, payment, status, createdAt } = order;
    const method = checkoutPage.paymentMethods.find(({ id }) => id === payment?.method);
    const showPrice = (price) => (price === 0 ? t(cartPage.free) : `৳${formatNumber(price)}`);

    return (
        <article className="order-card">
            <header>
                <div>
                    <h3>
                        {t(ordersPage.order)} {number}
                    </h3>
                    <small>{t(getDateText(createdAt))}</small>
                </div>
                <span className={`order-status ${status}`}>{t(ordersPage[status])}</span>
            </header>

            <ul>
                {items.map(({ courseId, title, mode, price }) => (
                    <li key={courseId}>
                        <div>
                            <SmartLink link={`/courses/${courseId}`}>{title}</SmartLink>
                            <small>{t(findMode(mode).name)}</small>
                        </div>
                        <b>{showPrice(price)}</b>
                    </li>
                ))}
                {discount > 0 && (
                    <li className="order-card-coupon">
                        <span>
                            {t(cartPage.coupon)} {coupon}
                        </span>
                        <b>−৳{formatNumber(discount)}</b>
                    </li>
                )}
            </ul>

            <footer>
                {payment && (
                    <span>
                        {method ? t(method.name) : payment.method} · TrxID {payment.transactionId}
                    </span>
                )}
                <span>
                    {t(cartPage.total)} <b>{showPrice(total)}</b>
                </span>
            </footer>
            {status === 'cancelled' && <p className="order-card-note">{t(ordersPage.cancelledText)}</p>}
        </article>
    );
}
