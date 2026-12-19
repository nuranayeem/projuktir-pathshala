import { useLanguage } from '../../../context/LanguageContext';
import { cartPage } from '../../../content/sections';
import './OrderSummary.css';

/* White card with the total of the cart.

   items     from useCart
   list      above the numbers (optional)
   coupon    { code, discount } (optional)
   children  under the total, such as a button */
export default function OrderSummary({ items, list, coupon, children }) {
    const { t, formatNumber } = useLanguage();
    const regular = items.reduce((sum, { price, oldPrice }) => sum + Math.max(price, oldPrice), 0);
    const price = items.reduce((sum, item) => sum + item.price, 0);
    const total = price - (coupon?.discount || 0);

    return (
        <div className="order-summary">
            <h2>{t(cartPage.summaryTitle)}</h2>
            {list}
            <dl>
                <div>
                    <dt>{t(cartPage.regularPrice)}</dt>
                    <dd>৳{formatNumber(regular)}</dd>
                </div>
                {regular > price && (
                    <div className="order-summary-saving">
                        <dt>{t(cartPage.saving)}</dt>
                        <dd>−৳{formatNumber(regular - price)}</dd>
                    </div>
                )}
                {coupon && (
                    <div className="order-summary-saving">
                        <dt>
                            {t(cartPage.coupon)} {coupon.code}
                        </dt>
                        <dd>−৳{formatNumber(coupon.discount)}</dd>
                    </div>
                )}
                <div className="order-summary-total">
                    <dt>{t(cartPage.total)}</dt>
                    <dd>{total === 0 ? t(cartPage.free) : `৳${formatNumber(total)}`}</dd>
                </div>
            </dl>
            {children}
        </div>
    );
}
