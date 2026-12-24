'use client';

import { aboutPage } from '../content/sections';
import { getDescription, isShown } from '../utils/places';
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
    usePageTitle(aboutPage.pageTitle, getDescription('about'));

    return (
        <>
            {isShown('about.aboutUs') && <AboutUs titleTag="h1" mainButton={aboutPage.courseButton} />}
            {isShown('about.mission') && <Mission />}
            {isShown('about.numbers') && <Numbers background="white" />}
            {isShown('about.whyUs') && <WhyUs />}
            {isShown('about.howWeTeach') && <HowWeTeach />}
            {isShown('about.approvalList') && <ApprovalList />}
            {isShown('about.freeCounselling') && <FreeCounselling />}
            {isShown('about.partners') && <Partners background="light" />}
            {isShown('about.sisterConcerns') && <SisterConcerns background="white" />}
        </>
    );
}
