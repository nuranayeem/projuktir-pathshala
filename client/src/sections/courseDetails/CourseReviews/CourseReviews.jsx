import { useLanguage } from '../../../context/LanguageContext';
import { courseReviews } from '../../../content/courseDetails/pageText';
import { getRatingShares } from '../../../utils/courses';
import ContentBlock from '../../../components/ContentBlock/ContentBlock';
import Stars from '../../../components/Stars/Stars';
import './CourseReviews.css';

export default function CourseReviews({ course }) {
    const { t, toDigits, formatNumber } = useLanguage();

    return (
        <ContentBlock id="reviews" icon="fa-solid fa-star" title={t(courseReviews.title)}>
            <div className="rating-summary">
                <div className="rating-score">
                    <b>{course.rating.toFixed(1)}</b>
                    <Stars rating={course.rating} />
                    <small>{formatNumber(course.reviews) + t(courseReviews.basedOn)}</small>
                </div>

                {/* Five stars, four stars, ... one star */}
                <ul className="rating-bars">
                    {getRatingShares(course).map((share, index) => (
                        <li key={index}>
                            <span>
                                {toDigits(5 - index)} <i className="fa-solid fa-star"></i>
                            </span>
                            <span className="rating-bar">
                                <span style={{ width: `${share}%` }}></span>
                            </span>
                            <span>{toDigits(share)}%</span>
                        </li>
                    ))}
                </ul>
            </div>

            <div className="course-reviews">
                {courseReviews.list.map((review, index) => (
                    <div key={index} className="course-review">
                        <div className="course-review-person">
                            <span className={`letter ${review.color}`}>{t(review.name).charAt(0)}</span>
                            <div>
                                <b>{t(review.name)}</b>
                                <small>{t(review.date)}</small>
                            </div>
                        </div>
                        <Stars rating={5} />
                        <p>{t(review.text)}</p>
                    </div>
                ))}
            </div>
        </ContentBlock>
    );
}
