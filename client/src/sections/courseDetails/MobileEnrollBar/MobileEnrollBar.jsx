import { useLanguage } from '../../../context/LanguageContext';
import { pageText } from '../../../content/courseDetails/pageText';
import { getDiscount } from '../../../utils/courses';
import Button from '../../../components/Button/Button';
import './MobileEnrollBar.css';

/* Price and button at the bottom of the screen on tablets and phones */
export default function MobileEnrollBar({ prices, onEnroll }) {
    const { t, formatNumber } = useLanguage();
    const isFree = prices.price === 0;

    return (
        <div className="mobile-enroll">
            <div className="course-price">
                {getDiscount(prices) > 0 && <del>৳{formatNumber(prices.oldPrice)}</del>}
                {isFree ? (
                    <b className="course-price-free">{t(pageText.free)}</b>
                ) : (
                    <b>৳{formatNumber(prices.price)}</b>
                )}
            </div>
            <Button color="red" onClick={onEnroll}>
                {t(isFree ? pageText.enrollFree : pageText.enroll)}
            </Button>
        </div>
    );
}
