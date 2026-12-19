import { useLanguage } from '../../context/LanguageContext';
import { reviewsPage } from '../../content/studentReviews';
import { findCourse } from '../../utils/courses';
import { ALL_COURSES, getReviews, reviewedCourseIds } from '../../utils/reviews';
import './ReviewTabs.css';

/* Buttons to see the reviews of one course */
export default function ReviewTabs({ activeCourse, onChange }) {
    const { t, toDigits } = useLanguage();

    return (
        <div className="review-tabs" role="tablist">
            {[ALL_COURSES, ...reviewedCourseIds].map((courseId) => (
                <button
                    key={courseId}
                    type="button"
                    role="tab"
                    aria-selected={courseId === activeCourse}
                    className={courseId === activeCourse ? 'review-tab active' : 'review-tab'}
                    onClick={() => onChange(courseId)}
                >
                    {courseId === ALL_COURSES ? t(reviewsPage.allCourses) : findCourse(courseId).shortTitle}
                    <span>{toDigits(getReviews(courseId).length)}</span>
                </button>
            ))}
        </div>
    );
}
