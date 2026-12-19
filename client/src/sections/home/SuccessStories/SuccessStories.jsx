import { useLanguage } from '../../../context/LanguageContext';
import { successStories } from '../../../content/home/successStories';
import { studentStories } from '../../../content/studentStories';
import Section from '../../../blocks/Section/Section';
import Container from '../../../blocks/Container/Container';
import SectionTitle from '../../../blocks/SectionTitle/SectionTitle';
import Reveal from '../../../blocks/Reveal/Reveal';
import StoryGrid from '../../../blocks/StoryGrid/StoryGrid';
import Button from '../../../blocks/Button/Button';
import ButtonRow from '../../../blocks/Button/ButtonRow';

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
