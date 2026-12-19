import { useLanguage } from '../context/LanguageContext';
import { storiesPage } from '../content/studentStories';
import { studentStories } from '../content/siteData';
import { usePageTitle } from '../hooks/usePageTitle';
import Section from '../blocks/Section/Section';
import Container from '../blocks/Container/Container';
import PageTitle from '../blocks/PageTitle/PageTitle';
import StoryGrid from '../blocks/StoryGrid/StoryGrid';

export default function StoriesPage() {
    const { t } = useLanguage();
    usePageTitle(storiesPage.pageTitle);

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
