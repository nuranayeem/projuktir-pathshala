'use client';

import { useSearchParams } from '../router/router';
import { useLanguage } from '../context/LanguageContext';
import { reviewsPage } from '../content/sections';
import { getDescription } from '../utils/places';
import { usePageTitle } from '../hooks/usePageTitle';
import { ALL_COURSES, getReviews, reviewedCourseIds } from '../utils/reviews';
import Section from '../components/Section/Section';
import Container from '../components/Container/Container';
import PageTitle from '../components/PageTitle/PageTitle';
import ReviewCard from '../components/ReviewCard/ReviewCard';
import ReviewTabs from '../components/ReviewTabs/ReviewTabs';
import './ReviewsPage.css';

/* /reviews shows all reviews, /reviews?course=3 the reviews of the course with id 3 */
export default function ReviewsPage() {
    const { t } = useLanguage();
    const [address, setAddress] = useSearchParams();
    usePageTitle(reviewsPage.pageTitle, getDescription('reviews'));

    const courseId = Number(address.get('course'));
    const activeCourse = reviewedCourseIds.includes(courseId) ? courseId : ALL_COURSES;

    function showCourse(id) {
        setAddress(id === ALL_COURSES ? {} : { course: id }, { replace: true });
    }

    return (
        <Section background="light">
            <Container>
                <PageTitle
                    title={t(reviewsPage.title)}
                    highlight={t(reviewsPage.titleHighlight)}
                    text={t(reviewsPage.text)}
                />
                <ReviewTabs activeCourse={activeCourse} onChange={showCourse} />

                {/* The key plays the animation of the cards again when the tab changes */}
                <div key={activeCourse} className="review-grid">
                    {getReviews(activeCourse).map((review, index) => (
                        <ReviewCard key={index} review={review} />
                    ))}
                </div>
            </Container>
        </Section>
    );
}
