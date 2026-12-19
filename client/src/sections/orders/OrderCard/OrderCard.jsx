import { useLanguage } from '../../../context/LanguageContext';
import { cartPage, checkoutPage, ordersPage } from '../../../content/sections';
import { getDateText } from '../../../utils/dates';
import OrderItem from './OrderItem';
import './OrderCard.css';

const statusIcons = {
    pending: 'fa-solid fa-clock',
    confirmed: 'fa-solid fa-circle-check',
    cancelled: 'fa-solid fa-circle-xmark',
};

/* One order of the student */
export default function OrderCard({ order }) {
    const { t, formatNumber } = useLanguage();
    const { number, items, coupon, discount, total, payment, status, createdAt } = order;
    const method = checkoutPage.paymentMethods.find(({ id }) => id === payment?.method);

    return (
        <article className="order-card">
            <header>
                <div>
                    <h3>
                        {t(ordersPage.order)} {number}
                    </h3>
                    <small>{t(getDateText(createdAt))}</small>
                </div>
                <span className={`order-status ${status}`}>
                    <i className={statusIcons[status]}></i> {t(ordersPage[status])}
                </span>
            </header>

            <ul>
                {items.map((item) => (
                    <OrderItem key={item.courseId} item={item} />
                ))}
            </ul>

            {discount > 0 && (
                <p className="order-card-coupon">
                    <span>
                        <i className="fa-solid fa-tag"></i> {t(cartPage.coupon)} {coupon}
                    </span>
                    <b>−৳{formatNumber(discount)}</b>
                </p>
            )}

            <footer>
                {payment && (
                    <div className="order-payment">
                        {method?.logo && <img src={method.logo} alt="" />}
                        <div>
                            <b>{method ? t(method.name) : payment.method}</b>
                            <small>TrxID: {payment.transactionId}</small>
                        </div>
                    </div>
                )}
                <p className="order-total">
                    {t(cartPage.total)} <b>{total === 0 ? t(cartPage.free) : `৳${formatNumber(total)}`}</b>
                </p>
            </footer>
            {status === 'cancelled' && <p className="order-card-note">{t(ordersPage.cancelledText)}</p>}
        </article>
    );
}
