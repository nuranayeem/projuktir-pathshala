'use client';

import { useLanguage } from '../context/LanguageContext';
import { storiesPage } from '../content/sections';
import { studentStories } from '../content/siteData';
import { getDescription } from '../utils/places';
import { usePageTitle } from '../hooks/usePageTitle';
import Section from '../components/Section/Section';
import Container from '../components/Container/Container';
import PageTitle from '../components/PageTitle/PageTitle';
import StoryGrid from '../components/StoryGrid/StoryGrid';

export default function StoriesPage() {
    const { t } = useLanguage();
    usePageTitle(storiesPage.pageTitle, getDescription('stories'));

    return (
        <Section background="light">
            <Container>
                <PageTitle
                    title={t(storiesPage.title)}
                    highlight={t(storiesPage.titleHighlight)}
                    text={t(storiesPage.text)}
                />
                <StoryGrid stories={studentStories} />
            </Container>
        </Section>
    );
}
