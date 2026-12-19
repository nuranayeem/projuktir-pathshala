import { useLanguage } from '../../../context/LanguageContext';
import { mentors as text } from '../../../content/home/mentors';
import { mentors } from '../../../content/siteData';
import { mentorLink } from '../../../utils/mentors';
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
                <SectionTitle title={t(text.title)} text={t(text.text)} />

                <Columns count={4}>
                    {mentors.slice(0, 4).map((mentor, index) => (
                        <Reveal key={mentor.id} order={index}>
                            <MentorCard
                                name={t(mentor.name)}
                                role={mentor.role.en}
                                subject={t(mentor.subject)}
                                image={mentor.image}
                                color={mentor.color}
                                link={mentorLink(mentor)}
                                linkText={t(text.linkText)}
                            />
                        </Reveal>
                    ))}
                </Columns>

                <ButtonRow>
                    <Button link={text.button.link} color="outline" icon="fa-solid fa-arrow-right">
                        {t(text.button.text)}
                    </Button>
                </ButtonRow>
            </Container>
        </Section>
    );
}
