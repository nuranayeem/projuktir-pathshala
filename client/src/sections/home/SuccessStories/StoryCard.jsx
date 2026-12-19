import { useLanguage } from '../../../context/LanguageContext';
import { successStories } from '../../../content/home/successStories';
import { findCategory, findCourse } from '../../../utils/courses';

export default function StoryCard({ story, onClick }) {
    const { t } = useLanguage();
    const course = findCourse(story.courseId);
    const category = findCategory(course.category);

    return (
        <button type="button" className="story-card" onClick={onClick}>
            <img className="story-photo" src={story.image} alt="" loading="lazy" />

            <span className="story-badge">
                <i className="fa-solid fa-clapperboard"></i>
                {successStories.badge}
            </span>

            <span className="story-play">
                <i className="fa-solid fa-play"></i>
            </span>

            <span className="story-text">
                <b>{t(story.title)}</b>
                <small>{t(category.name)}</small>
            </span>
        </button>
    );
}
