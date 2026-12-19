import { useLanguage } from '../../../context/LanguageContext';
import { offersPage } from '../../../content/offersPage';
import { coursesPage } from '../../../content/coursesPage';
import { getPopularCourses } from '../../../utils/courses';
import Section from '../../../components/Section/Section';
import Container from '../../../components/Container/Container';
import SectionTitle from '../../../components/SectionTitle/SectionTitle';
import CourseCard from '../../../components/CourseCard/CourseCard';
import Button from '../../../components/Button/Button';
import ButtonRow from '../../../components/Button/ButtonRow';
import './OfferCourses.css';

const NUMBER_OF_COURSES = 8;

export default function OfferCourses({ showToast }) {
    const { t } = useLanguage();

    function showWishlistMessage(isSaved) {
        showToast(t(isSaved ? coursesPage.addedToWishlist : coursesPage.removedFromWishlist));
    }

    return (
        <Section>
            <Container>
                <SectionTitle title={t(offersPage.coursesTitle)} text={t(offersPage.coursesText)} />

                <div className="offer-courses">
                    {getPopularCourses(NUMBER_OF_COURSES).map((course, index) => (
                        <CourseCard
                            key={course.id}
                            course={course}
                            order={index}
                            onWishlistChange={showWishlistMessage}
                        />
                    ))}
                </div>

                <ButtonRow>
                    <Button link={offersPage.allCoursesButton.link} icon="fa-solid fa-arrow-right">
                        {t(offersPage.allCoursesButton.text)}
                    </Button>
                </ButtonRow>
            </Container>
        </Section>
    );
}
