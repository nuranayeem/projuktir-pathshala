import { useLanguage } from '../../../context/LanguageContext';
import { mentors as text } from '../../../content/home/mentors';
import { mentors } from '../../../content/siteData';
import { mentorLink } from '../../../utils/mentors';
import Section from '../../../components/Section/Section';
import Container from '../../../components/Container/Container';
import Columns from '../../../components/Columns/Columns';
import SectionTitle from '../../../components/SectionTitle/SectionTitle';
import Reveal from '../../../components/Reveal/Reveal';
import MentorCard from '../../../components/MentorCard/MentorCard';
import Button from '../../../components/Button/Button';
import ButtonRow from '../../../components/Button/ButtonRow';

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
