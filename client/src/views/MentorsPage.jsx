'use client';

import { useLanguage } from '../context/LanguageContext';
import { mentorsPage } from '../content/sections';
import { mentors } from '../content/siteData';
import { usePageTitle } from '../hooks/usePageTitle';
import { mentorLink } from '../utils/mentors';
import Section from '../components/Section/Section';
import Container from '../components/Container/Container';
import Columns from '../components/Columns/Columns';
import PageTitle from '../components/PageTitle/PageTitle';
import MentorCard from '../components/MentorCard/MentorCard';
import JoinAsMentor from '../sections/mentors/JoinAsMentor/JoinAsMentor';

export default function MentorsPage() {
    const { t } = useLanguage();
    usePageTitle(mentorsPage.pageTitle);

    return (
        <Section background="light">
            <Container>
                <PageTitle
                    title={t(mentorsPage.title)}
                    highlight={t(mentorsPage.titleHighlight)}
                    text={t(mentorsPage.text)}
                />
                <Columns count={4}>
                    {mentors.map((mentor) => (
                        <MentorCard
                            key={mentor.id}
                            name={t(mentor.name)}
                            role={t(mentor.role)}
                            subject={t(mentor.subject)}
                            image={mentor.image}
                            color={mentor.color}
                            link={mentorLink(mentor)}
                            linkText={t(mentorsPage.viewProfile)}
                        />
                    ))}
                </Columns>
                <JoinAsMentor />
            </Container>
        </Section>
    );
}
