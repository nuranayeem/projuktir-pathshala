import { useLanguage } from '../../../context/LanguageContext';
import { offersPage } from '../../../content/offersPage';

/* Copies the coupon code */
export default function CouponButton({ code, showToast }) {
    const { t } = useLanguage();

    function copyCode() {
        navigator.clipboard?.writeText(code).catch(() => {});
        showToast(t(offersPage.copied).replace('{code}', code));
    }

    return (
        <button type="button" className="coupon-button" title={t(offersPage.copy)} onClick={copyCode}>
            {code} <i className="fa-regular fa-copy"></i>
        </button>
    );
}
