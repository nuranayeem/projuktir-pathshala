import { useLanguage } from '../../context/LanguageContext';
import { storyText } from '../../content/sections';
import { courseLink, findCategory, findCourse } from '../../utils/courses';
import Button from '../Button/Button';
import VideoModal from '../VideoModal/VideoModal';

/* Popup that plays the video of one story */
export default function StoryVideo({ story, onClose }) {
    const { t } = useLanguage();
    const course = findCourse(story.courseId);
    const category = findCategory(course.category);

    return (
        <VideoModal
            video={story.video || storyText.sampleVideo}
            poster={story.image}
            closeText={t(storyText.close)}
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
                {t(storyText.viewCourse)}
            </Button>
        </VideoModal>
    );
}
