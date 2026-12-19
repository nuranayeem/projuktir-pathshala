import { useLanguage } from '../../../context/LanguageContext';
import { cartPage } from '../../../content/sections';
import { findCategory, findCourse, findMode } from '../../../utils/courses';
import SmartLink from '../../../components/SmartLink/SmartLink';

/* One course of an order, with its photo */
export default function OrderItem({ item }) {
    const { t, formatNumber } = useLanguage();
    const { courseId, title, mode, price } = item;
    const course = findCourse(courseId);
    const link = `/courses/${courseId}`;

    return (
        <li className="order-item">
            <SmartLink link={link} className="order-item-photo">
                {course && <img src={course.image} alt="" loading="lazy" />}
            </SmartLink>

            <div className="order-item-text">
                {course && <small>{t(findCategory(course.category)?.name)}</small>}
                <h4>
                    <SmartLink link={link}>{title}</SmartLink>
                </h4>
                <span className={`order-mode ${mode}`}>{t(findMode(mode).name)}</span>
            </div>

            <b>{price === 0 ? t(cartPage.free) : `৳${formatNumber(price)}`}</b>
        </li>
    );
}
