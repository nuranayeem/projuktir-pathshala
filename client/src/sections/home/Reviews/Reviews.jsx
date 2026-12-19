import { useState } from 'react';
import { useLanguage } from '../../../context/LanguageContext';
import { reviews } from '../../../content/home/reviews';
import { ALL_COURSES, getReviews } from '../../../utils/reviews';
import Section from '../../../components/Section/Section';
import Container from '../../../components/Container/Container';
import SectionTitle from '../../../components/SectionTitle/SectionTitle';
import Reveal from '../../../components/Reveal/Reveal';
import Carousel from '../../../components/Carousel/Carousel';
import Button from '../../../components/Button/Button';
import ButtonRow from '../../../components/Button/ButtonRow';
import ReviewCard from '../../../components/ReviewCard/ReviewCard';
import ReviewTabs from '../../../components/ReviewTabs/ReviewTabs';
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
