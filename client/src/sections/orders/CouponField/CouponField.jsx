import { useState } from 'react';
import { useLanguage } from '../../../context/LanguageContext';
import { checkoutPage } from '../../../content/sections';
import { callApi } from '../../../services/api';
import './CouponField.css';

/* coupon    { code, discount }, or null
   onChange  gets the new coupon */
export default function CouponField({ cart, coupon, onChange }) {
    const { t } = useLanguage();
    const [code, setCode] = useState('');
    const [error, setError] = useState(null);

    async function applyCoupon() {
        if (!code.trim()) return;
        try {
            onChange(await callApi('POST', '/orders/coupon', { code, items: cart }));
            setCode('');
            setError(null);
        } catch (error) {
            setError(error.text);
        }
    }

    // Enter uses the coupon, it does not send the order
    function handleKeyDown(event) {
        if (event.key !== 'Enter') return;
        event.preventDefault();
        applyCoupon();
    }

    if (coupon) {
        return (
            <p className="coupon-used">
                <i className="fa-solid fa-tag"></i> {coupon.code}
                <button type="button" onClick={() => onChange(null)}>
                    {t(checkoutPage.couponRemove)}
                </button>
            </p>
        );
    }

    return (
        <div className="coupon-field">
            <div>
                <input
                    value={code}
                    placeholder={t(checkoutPage.couponPlaceholder)}
                    aria-label={t(checkoutPage.couponPlaceholder)}
                    autoComplete="off"
                    onChange={(event) => setCode(event.target.value)}
                    onKeyDown={handleKeyDown}
                />
                <button type="button" onClick={applyCoupon}>
                    {t(checkoutPage.couponButton)}
                </button>
            </div>
            {error && <small className="form-error">{t(error)}</small>}
        </div>
    );
}
