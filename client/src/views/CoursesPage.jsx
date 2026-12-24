'use client';

import { useState } from 'react';
import { useLocation } from '../router/router';
import { coursesPage } from '../content/sections';
import { useCourseFilters } from '../hooks/useCourseFilters';
import { getDescription, isShown } from '../utils/places';
import { usePageTitle } from '../hooks/usePageTitle';
import Section from '../components/Section/Section';
import Container from '../components/Container/Container';
import CoursesHero from '../sections/courses/CoursesHero/CoursesHero';
import CategoryStrip from '../sections/courses/CategoryStrip/CategoryStrip';
import CourseFilters from '../sections/courses/CourseFilters/CourseFilters';
import CourseToolbar from '../sections/courses/CourseToolbar/CourseToolbar';
import ActiveFilters from '../sections/courses/ActiveFilters/ActiveFilters';
import CourseResults from '../sections/courses/CourseResults/CourseResults';
import Partners from '../sections/shared/Partners/Partners';
import SisterConcerns from '../sections/shared/SisterConcerns/SisterConcerns';
import PaymentMethods from '../sections/shared/PaymentMethods/PaymentMethods';
import './CoursesPage.css';

export default function CoursesPage() {
    const location = useLocation();
    usePageTitle(coursesPage.pageTitle, getDescription('courses'));

    return (
        <>
            {/* The key starts the search again with fresh filters
                when a link such as /courses?type=live is opened */}
            <CourseBrowser key={location.key} />

            {isShown('courses.partners') && <Partners background="light" />}
            {isShown('courses.sisterConcerns') && <SisterConcerns background="white" />}
            {isShown('courses.paymentMethods') && <PaymentMethods background="light" />}
        </>
    );
}

/* The search, the filters and the list work together,
   so they share the same "browser" (see hooks/useCourseFilters.js). */
function CourseBrowser() {
    const browser = useCourseFilters();
    const [isPanelOpen, setIsPanelOpen] = useState(false); // filters on tablets and phones

    return (
        <>
            <CoursesHero browser={browser} />
            <CategoryStrip browser={browser} />

            <Section className="course-browser" id="course-browser">
                <Container className="course-browser-container">
                    {/* Left: filters */}
                    <CourseFilters
                        browser={browser}
                        isOpen={isPanelOpen}
                        onClose={() => setIsPanelOpen(false)}
                    />

                    {/* Right: courses */}
                    <div>
                        <CourseToolbar browser={browser} onOpenFilters={() => setIsPanelOpen(true)} />
                        <ActiveFilters browser={browser} />
                        <CourseResults browser={browser} />
                    </div>
                </Container>
            </Section>
        </>
    );
}
