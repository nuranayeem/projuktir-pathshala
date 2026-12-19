import { useLanguage } from '../../../context/LanguageContext';
import { successStories } from '../../../content/home/successStories';
import { studentStories } from '../../../content/siteData';
import Section from '../../../components/Section/Section';
import Container from '../../../components/Container/Container';
import SectionTitle from '../../../components/SectionTitle/SectionTitle';
import Reveal from '../../../components/Reveal/Reveal';
import StoryGrid from '../../../components/StoryGrid/StoryGrid';
import Button from '../../../components/Button/Button';
import ButtonRow from '../../../components/Button/ButtonRow';

export default function SuccessStories() {
    const { t } = useLanguage();

    return (
        <Section background="light" id="stories">
            <Container>
                <SectionTitle title={t(successStories.title)} text={t(successStories.text)} />

                <Reveal>
                    <StoryGrid stories={studentStories.slice(0, successStories.storyCount)} />
                </Reveal>

                <ButtonRow>
                    <Button link={successStories.button.link} color="outline" icon="fa-solid fa-arrow-right">
                        {t(successStories.button.text)}
                    </Button>
                </ButtonRow>
            </Container>
        </Section>
    );
}
