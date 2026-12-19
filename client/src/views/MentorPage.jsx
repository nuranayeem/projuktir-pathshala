'use client';

import { Navigate, useParams } from '../router/router';
import { mentorProfile } from '../content/sections';
import { usePageTitle } from '../hooks/usePageTitle';
import { findMentor } from '../utils/mentors';
import Section from '../components/Section/Section';
import Container from '../components/Container/Container';
import MentorProfile from '../sections/mentors/MentorProfile/MentorProfile';

/* /mentors/hasan shows the mentor with id "hasan". An unknown id goes to all mentors. */
export default function MentorPage() {
    const { id } = useParams();
    const mentor = findMentor(id);

    return mentor ? <Mentor mentor={mentor} /> : <Navigate to="/mentors" replace />;
}

function Mentor({ mentor }) {
    usePageTitle({
        bn: `${mentor.name.bn} | ${mentorProfile.siteName.bn}`,
        en: `${mentor.name.en} | ${mentorProfile.siteName.en}`,
    });

    return (
        <Section background="light">
            <Container>
                <MentorProfile mentor={mentor} />
            </Container>
        </Section>
    );
}
