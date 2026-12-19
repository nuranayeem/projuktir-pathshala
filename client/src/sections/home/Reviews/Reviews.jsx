import { useState } from 'react';
import { useLanguage } from '../../../context/LanguageContext';
import { reviews } from '../../../content/home/reviews';
import { ALL_COURSES, getReviews } from '../../../utils/reviews';
import Section from '../../../blocks/Section/Section';
import Container from '../../../blocks/Container/Container';
import SectionTitle from '../../../blocks/SectionTitle/SectionTitle';
import Reveal from '../../../blocks/Reveal/Reveal';
import Carousel from '../../../blocks/Carousel/Carousel';
import Button from '../../../blocks/Button/Button';
import ButtonRow from '../../../blocks/Button/ButtonRow';
import ReviewCard from '../../../blocks/ReviewCard/ReviewCard';
import ReviewTabs from '../../../blocks/ReviewTabs/ReviewTabs';
import './Reviews.css';

export default function Reviews() {
    const { t } = useLanguage();
    const [activeCourse, setActiveCourse] = useState(ALL_COURSES);

    const moreLink = activeCourse === ALL_COURSES ? reviews.button.link : `/reviews?course=${activeCourse}`;

    return (
        <Section background="light" id="reviews">
            <Container>
                <SectionTitle title={t(reviews.title)} text={t(reviews.text)}>
                    <span className="review-label">{t(reviews.label)}</span>
                </SectionTitle>

                <ReviewTabs activeCourse={activeCourse} onChange={setActiveCourse} />

                <Reveal>
                    {/* The key starts the carousel again from the first card when the tab changes */}
                    <Carousel
                        key={activeCourse}
                        className="review-carousel"
                        seconds={5}
                        previousText={t(reviews.previousText)}
                        nextText={t(reviews.nextText)}
                    >
                        {getReviews(activeCourse).map((review, index) => (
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
