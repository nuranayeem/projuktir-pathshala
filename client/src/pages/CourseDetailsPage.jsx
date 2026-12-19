import { useState } from 'react';
import { useParams } from 'react-router-dom';
import { useLanguage } from '../context/LanguageContext';
import { batches, pageText, studentVideos } from '../content/courseDetails/pageText';
import { seminarText } from '../content/courseDetails/courseSeminars';
import { usePageTitle } from '../hooks/usePageTitle';
import { useToast } from '../hooks/useToast';
import { findCourse } from '../utils/courses';
import Button from '../components/Button/Button';
import Container from '../components/Container/Container';
import EmptyMessage from '../components/EmptyMessage/EmptyMessage';
import Section from '../components/Section/Section';
import CourseHero from '../sections/courseDetails/CourseHero/CourseHero';
import SectionTabs from '../sections/courseDetails/SectionTabs/SectionTabs';
import Overview from '../sections/courseDetails/Overview/Overview';
import Curriculum from '../sections/courseDetails/Curriculum/Curriculum';
import Batches from '../sections/courseDetails/Batches/Batches';
import Requirements from '../sections/courseDetails/Requirements/Requirements';
import CourseMentor from '../sections/courseDetails/CourseMentor/CourseMentor';
import Career from '../sections/courseDetails/Career/Career';
import CourseReviews from '../sections/courseDetails/CourseReviews/CourseReviews';
import CourseFaq from '../sections/courseDetails/CourseFaq/CourseFaq';
import EnrollCard from '../sections/courseDetails/EnrollCard/EnrollCard';
import SeminarCard from '../sections/courseDetails/SeminarCard/SeminarCard';
import StudentVideos from '../sections/courseDetails/StudentVideos/StudentVideos';
import RelatedCourses from '../sections/courseDetails/RelatedCourses/RelatedCourses';
import MobileEnrollBar from '../sections/courseDetails/MobileEnrollBar/MobileEnrollBar';
import Partners from '../sections/shared/Partners/Partners';
import SisterConcerns from '../sections/shared/SisterConcerns/SisterConcerns';
import PaymentMethods from '../sections/shared/PaymentMethods/PaymentMethods';
import './CourseDetailsPage.css';

/* /courses/3 shows the course with id 3 */
export default function CourseDetailsPage() {
    const { id } = useParams();
    const course = findCourse(Number(id));

    return (
        <>
            {/* The key starts the page again when another course is opened */}
            {course ? <CourseDetails key={course.id} course={course} /> : <CourseNotFound />}

            <Partners background="white" />
            <SisterConcerns background="light" />
            <PaymentMethods background="white" />
        </>
    );
}

function CourseDetails({ course }) {
    const { t } = useLanguage();
    const [batch, setBatch] = useState(batches.list[0]);
    const [toast, showToast] = useToast();

    usePageTitle({
        bn: `${course.title} | ${pageText.siteName.bn}`,
        en: `${course.title} | ${pageText.siteName.en}`,
    });

    const prices = {
        price: course.price + batch.extraPrice,
        oldPrice: course.oldPrice + batch.extraPrice,
    };

    function enroll() {
        showToast(t(pageText.enrollMessage));
    }

    function bookSeat(newBatch) {
        setBatch(newBatch);
        enroll();
    }

    return (
        <>
            <CourseHero course={course} />

            <Container className="course-details">
                {/* Left: everything about the course */}
                <div className="course-details-main">
                    <SectionTabs />
                    <Overview course={course} />
                    <Curriculum course={course} onEnroll={enroll} />
                    <Batches course={course} onBook={bookSeat} onEnroll={enroll} />
                    <Requirements />
                    <CourseMentor course={course} />
                    <Career course={course} />
                    <CourseReviews course={course} />
                    <CourseFaq course={course} />
                </div>

                {/* Right: price card, free seminar and videos */}
                <aside className="course-details-side">
                    <div className="course-details-enroll">
                        <EnrollCard
                            course={course}
                            prices={prices}
                            batch={batch}
                            onBatchChange={setBatch}
                            onEnroll={enroll}
                            showToast={showToast}
                        />
                    </div>

                    <div className="course-details-extra">
                        <p className="side-title">
                            <i className="fa-solid fa-chalkboard-user"></i>
                            {t(seminarText.title)}
                        </p>
                        <SeminarCard course={course} />

                        <p className="side-title">
                            <i className="fa-solid fa-user-graduate"></i>
                            {t(studentVideos.title)}
                        </p>
                        <StudentVideos />
                    </div>
                </aside>
            </Container>

            <RelatedCourses course={course} showToast={showToast} />
            <MobileEnrollBar prices={prices} onEnroll={enroll} />
            {toast}
        </>
    );
}

function CourseNotFound() {
    const { t } = useLanguage();
    usePageTitle(pageText.notFound);

    return (
        <Section>
            <Container>
                <EmptyMessage icon="fa-solid fa-circle-question" title={t(pageText.notFound)}>
                    <Button link="/courses">{t(pageText.backToCourses)}</Button>
                </EmptyMessage>
            </Container>
        </Section>
    );
}
