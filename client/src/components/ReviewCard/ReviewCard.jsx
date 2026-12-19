import { useLanguage } from '../../context/LanguageContext';
import { findCourse } from '../../utils/courses';
import Stars from '../Stars/Stars';
import './ReviewCard.css';

export default function ReviewCard({ review }) {
    const { t } = useLanguage();
    const name = t(review.name);

    return (
        <article className="review-card">
            <div className="review-card-top">
                <span className="review-quote">
                    <i className="fa-solid fa-quote-left"></i>
                </span>
                <Stars rating={5} />
            </div>

            <p className="review-text">{t(review.text)}</p>

            <div className="review-person">
                {review.image ? (
                    <img className="review-photo" src={review.image} alt={name} loading="lazy" />
                ) : (
                    <span className="review-letter">{name.charAt(0)}</span>
                )}
                <div>
                    <b>{name}</b>
                    <span className="review-result">{t(review.result)}</span>
                    <span className="review-course">{findCourse(review.courseId).title}</span>
                </div>
            </div>
        </article>
    );
}
