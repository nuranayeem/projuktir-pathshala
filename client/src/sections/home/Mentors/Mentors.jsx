import { useLanguage } from '../../../context/LanguageContext';
import { mentors } from '../../../content/home/mentors';
import Section from '../../../blocks/Section/Section';
import Container from '../../../blocks/Container/Container';
import Columns from '../../../blocks/Columns/Columns';
import SectionTitle from '../../../blocks/SectionTitle/SectionTitle';
import Reveal from '../../../blocks/Reveal/Reveal';
import MentorCard from '../../../blocks/MentorCard/MentorCard';
import Button from '../../../blocks/Button/Button';
import ButtonRow from '../../../blocks/Button/ButtonRow';

export default function Mentors() {
    const { t } = useLanguage();

    return (
        <Section>
            <Container>
                <SectionTitle title={t(mentors.title)} text={t(mentors.text)} />

                <Columns count={4}>
                    {mentors.cards.map((mentor, index) => (
                        <Reveal key={mentor.link} order={index}>
                            <MentorCard
                                name={t(mentor.name)}
                                role={mentor.role}
                                subject={t(mentor.subject)}
                                image={mentor.image}
                                color={mentor.color}
                                link={mentor.link}
                                linkText={t(mentors.linkText)}
                            />
                        </Reveal>
                    ))}
                </Columns>

                <ButtonRow>
                    <Button link={mentors.button.link} color="outline" icon="fa-solid fa-arrow-right">
                        {t(mentors.button.text)}
                    </Button>
                </ButtonRow>
            </Container>
        </Section>
    );
}
