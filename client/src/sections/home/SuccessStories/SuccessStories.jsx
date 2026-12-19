import { useState } from 'react';
import { useLanguage } from '../../../context/LanguageContext';
import { successStories } from '../../../content/home/successStories';
import Section from '../../../blocks/Section/Section';
import Container from '../../../blocks/Container/Container';
import SectionTitle from '../../../blocks/SectionTitle/SectionTitle';
import Reveal from '../../../blocks/Reveal/Reveal';
import Button from '../../../blocks/Button/Button';
import ButtonRow from '../../../blocks/Button/ButtonRow';
import StoryCard from './StoryCard';
import StoryVideo from './StoryVideo';
import './SuccessStories.css';

export default function SuccessStories() {
    const { t } = useLanguage();
    const [openStory, setOpenStory] = useState(null); // the story in the popup player

    return (
        <Section background="light" id="stories">
            <Container>
                <SectionTitle title={t(successStories.title)} text={t(successStories.text)} />

                <Reveal className="story-grid">
                    {successStories.stories.map((story, index) => (
                        <StoryCard key={index} story={story} onClick={() => setOpenStory(story)} />
                    ))}
                </Reveal>

                <ButtonRow>
                    <Button link={successStories.button.link} color="outline" icon="fa-solid fa-arrow-right">
                        {t(successStories.button.text)}
                    </Button>
                </ButtonRow>
            </Container>

            {openStory && <StoryVideo story={openStory} onClose={() => setOpenStory(null)} />}
        </Section>
    );
}
