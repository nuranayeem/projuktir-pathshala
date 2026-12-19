import { useLanguage } from '../../../context/LanguageContext';
import { blogSidebar } from '../../../content/blog/pageText';
import { courseLink, getPopularCourses } from '../../../utils/courses';
import SmartLink from '../../../components/SmartLink/SmartLink';
import SidebarBox from './SidebarBox';

export default function PopularCourses() {
    const { t, toDigits, formatNumber } = useLanguage();

    return (
        <SidebarBox icon="fa-solid fa-graduation-cap" title={t(blogSidebar.popularCourses)}>
            <ul className="sidebar-courses">
                {getPopularCourses(3).map((course) => (
                    <li key={course.id}>
                        <SmartLink link={courseLink(course)}>
                            <img src={course.image} alt="" loading="lazy" />
                            <span>
                                <b>{course.title}</b>
                                <small>
                                    <i className="fa-solid fa-star"></i> {toDigits(course.rating)} <em>·</em>{' '}
                                    {formatNumber(course.students)} {t(blogSidebar.students)}
                                </small>
                                <strong>
                                    ৳{formatNumber(course.price)}{' '}
                                    {course.oldPrice > course.price && (
                                        <del>৳{formatNumber(course.oldPrice)}</del>
                                    )}
                                </strong>
                            </span>
                        </SmartLink>
                    </li>
                ))}
            </ul>
            <SmartLink link="/courses" className="sidebar-more">
                {t(blogSidebar.allCourses)} <i className="fa-solid fa-arrow-right"></i>
            </SmartLink>
        </SidebarBox>
    );
}
