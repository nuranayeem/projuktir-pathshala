import { useLanguage } from '../../../context/LanguageContext';
import { successStories } from '../../../content/home/successStories';
import { courseLink, findCategory, findCourse } from '../../../utils/courses';
import VideoModal from '../../../blocks/VideoModal/VideoModal';
import Button from '../../../blocks/Button/Button';

/* Popup that plays the video of one story */
export default function StoryVideo({ story, onClose }) {
    const { t } = useLanguage();
    const course = findCourse(story.courseId);
    const category = findCategory(course.category);

    return (
        <VideoModal
            video={successStories.sampleVideo}
            poster={story.image}
            closeText={t(successStories.closeText)}
            onClose={onClose}
        >
            <div>
                <span className="course-category">
                    <i className={category.icon}></i>
                    {t(category.name)}
                </span>
                <h3>{t(story.title)}</h3>
                <p>{course.title}</p>
            </div>
            <Button link={courseLink(course)} icon="fa-solid fa-arrow-right">
                {t(successStories.viewCourseText)}
            </Button>
        </VideoModal>
    );
}
