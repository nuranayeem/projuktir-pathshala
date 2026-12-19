import { useRef, useState } from 'react';
import { useLanguage } from '../../../context/LanguageContext';
import { coursesPage } from '../../../content/coursesPage';
import CourseCard from '../../../blocks/CourseCard/CourseCard';
import Button from '../../../blocks/Button/Button';
import Toast from '../../../blocks/Toast/Toast';
import './CourseResults.css';

export default function CourseResults({ browser }) {
    const { t } = useLanguage();
    const [message, setMessage] = useState('');
    const [isMessageVisible, setIsMessageVisible] = useState(false);
    const timer = useRef(null);

    function showWishlistMessage(isSaved) {
        setMessage(t(isSaved ? coursesPage.addedToWishlist : coursesPage.removedFromWishlist));
        setIsMessageVisible(true);
        clearTimeout(timer.current);
        timer.current = setTimeout(() => setIsMessageVisible(false), 2000);
    }

    return (
        <>
            <div className={`course-results ${browser.view}`}>
                {browser.visibleCourses.map((course, index) => (
                    <CourseCard
                        key={course.id}
                        course={course}
                        order={index}
                        onWishlistChange={showWishlistMessage}
                    />
                ))}
            </div>

            {browser.foundCount === 0 && (
                <div className="nothing-found">
                    <div className="nothing-found-icon">
                        <i className="fa-solid fa-magnifying-glass"></i>
                    </div>
                    <h3>{t(coursesPage.nothingFound.title)}</h3>
                    <p>{t(coursesPage.nothingFound.text)}</p>
                    <Button onClick={browser.resetFilters}>{t(coursesPage.nothingFound.button)}</Button>
                </div>
            )}

            {browser.hasMore && (
                <div className="show-more">
                    <Button color="outline" iconFirst="fa-solid fa-plus" onClick={browser.showMore}>
                        {t(coursesPage.showMore)}
                    </Button>
                </div>
            )}

            <Toast message={message} isVisible={isMessageVisible} />
        </>
    );
}
