import { useLanguage } from '../../../context/LanguageContext';
import { postPage } from '../../../content/blog/pageText';
import { courseCardText } from '../../../content/courseCardText';
import { courseLink, findCourse } from '../../../utils/courses';
import Button from '../../../components/Button/Button';
import SmartLink from '../../../components/SmartLink/SmartLink';
import SidebarBox from '../../blog/BlogSidebar/SidebarBox';
import './TopicCourse.css';

export default function TopicCourse({ post }) {
    const { t, formatNumber } = useLanguage();
    const course = findCourse(post.courseId);
    const link = courseLink(course);

    return (
        <SidebarBox
            icon="fa-solid fa-graduation-cap"
            title={t(postPage.courseOnTopic)}
            className="topic-course"
        >
            <SmartLink link={link} className="topic-course-link">
                <img src={course.image} alt="" loading="lazy" />
                <b>{course.title}</b>
                <span className="topic-course-price">
                    {course.price === 0 ? t(courseCardText.free) : `৳${formatNumber(course.price)}`}{' '}
                    {course.oldPrice > course.price && <del>৳{formatNumber(course.oldPrice)}</del>}
                </span>
            </SmartLink>
            <Button link={link} icon="fa-solid fa-arrow-right">
                {t(postPage.courseButton)}
            </Button>
        </SidebarBox>
    );
}
