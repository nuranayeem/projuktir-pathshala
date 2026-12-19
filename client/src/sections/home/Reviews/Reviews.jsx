import { useState } from 'react';
import { useLanguage } from '../../../context/LanguageContext';
import { reviews } from '../../../content/home/reviews';
import { findCourse } from '../../../utils/courses';
import Section from '../../../blocks/Section/Section';
import Container from '../../../blocks/Container/Container';
import SectionTitle from '../../../blocks/SectionTitle/SectionTitle';
import Reveal from '../../../blocks/Reveal/Reveal';
import Carousel from '../../../blocks/Carousel/Carousel';
import Button from '../../../blocks/Button/Button';
import ButtonRow from '../../../blocks/Button/ButtonRow';
import ReviewCard from './ReviewCard';
import './Reviews.css';

const ALL_COURSES = 0;

function getCourseReviews(courseId) {
    if (courseId === ALL_COURSES) {
        return reviews.items;
    }
    return reviews.items.filter((review) => review.courseId === courseId);
}

/* Ids of the courses that have reviews, the course with the most reviews first */
const courseIds = [...new Set(reviews.items.map((review) => review.courseId))].sort(
    (a, b) => getCourseReviews(b).length - getCourseReviews(a).length
);

export default function Reviews() {
    const { t, toDigits } = useLanguage();
    const [activeCourse, setActiveCourse] = useState(ALL_COURSES);

    const moreLink =
        activeCourse === ALL_COURSES ? reviews.button.link : `reviews.html?course=${activeCourse}`;

    function getTabName(courseId) {
        return courseId === ALL_COURSES ? t(reviews.allCoursesText) : findCourse(courseId).shortTitle;
    }

    return (
        <Section background="light" id="reviews">
            <Container>
                <SectionTitle title={t(reviews.title)} text={t(reviews.text)}>
                    <span className="review-label">{t(reviews.label)}</span>
                </SectionTitle>

                <div className="review-tabs" role="tablist">
                    {[ALL_COURSES, ...courseIds].map((courseId) => (
                        <button
                            key={courseId}
                            type="button"
                            role="tab"
                            aria-selected={courseId === activeCourse}
                            className={courseId === activeCourse ? 'review-tab active' : 'review-tab'}
                            onClick={() => setActiveCourse(courseId)}
                        >
                            {getTabName(courseId)}
                            <span>{toDigits(getCourseReviews(courseId).length)}</span>
                        </button>
                    ))}
                </div>

                <Reveal>
                    {/* The key starts the carousel again from the first card when the tab changes */}
                    <Carousel
                        key={activeCourse}
                        className="review-carousel"
                        seconds={5}
                        previousText={t(reviews.previousText)}
                        nextText={t(reviews.nextText)}
                    >
                        {getCourseReviews(activeCourse).map((review, index) => (
                            <ReviewCard key={index} review={review} />
                        ))}
                    </Carousel>
                </Reveal>

                <ButtonRow>
                    <Button link={moreLink} color="outline" icon="fa-solid fa-arrow-right">
                        {t(reviews.button.text)}
                    </Button>
                </ButtonRow>
            </Container>
        </Section>
    );
}
