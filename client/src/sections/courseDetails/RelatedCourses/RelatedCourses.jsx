import { useLanguage } from '../../../context/LanguageContext';
import { pageText } from '../../../content/courseDetails/pageText';
import { getRelatedCourses } from '../../../utils/courses';
import Container from '../../../components/Container/Container';
import CourseCard from '../../../components/CourseCard/CourseCard';
import './RelatedCourses.css';

export default function RelatedCourses({ course, showToast }) {
    const { t } = useLanguage();

    function showWishlistMessage(isSaved) {
        showToast(t(isSaved ? pageText.wishlistAdded : pageText.wishlistRemoved));
    }

    return (
        <section className="related-courses">
            <Container>
                <h2>{t(pageText.relatedTitle)}</h2>
                <div className="related-grid">
                    {getRelatedCourses(course).map((item, index) => (
                        <CourseCard
                            key={item.id}
                            course={item}
                            order={index}
                            onWishlistChange={showWishlistMessage}
                        />
                    ))}
                </div>
            </Container>
        </section>
    );
}
