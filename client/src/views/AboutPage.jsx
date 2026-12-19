'use client';

import { aboutPage } from '../content/sections';
import { usePageTitle } from '../hooks/usePageTitle';
import AboutUs from '../sections/shared/AboutUs/AboutUs';
import Numbers from '../sections/shared/Numbers/Numbers';
import Mission from '../sections/about/Mission/Mission';
import WhyUs from '../sections/about/WhyUs/WhyUs';
import HowWeTeach from '../sections/about/HowWeTeach/HowWeTeach';
import ApprovalList from '../sections/about/ApprovalList/ApprovalList';
import FreeCounselling from '../sections/about/FreeCounselling/FreeCounselling';
import Partners from '../sections/shared/Partners/Partners';
import SisterConcerns from '../sections/shared/SisterConcerns/SisterConcerns';

export default function AboutPage() {
    usePageTitle(aboutPage.pageTitle);

    return (
        <>
            <AboutUs titleTag="h1" mainButton={aboutPage.courseButton} />
            <Mission />
            <Numbers background="white" />
            <WhyUs />
            <HowWeTeach />
            <ApprovalList />
            <FreeCounselling />
            <Partners background="light" />
            <SisterConcerns background="white" />
        </>
    );
}
