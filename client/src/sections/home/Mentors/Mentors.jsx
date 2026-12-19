import { useLanguage } from '../../../context/LanguageContext';
import { mentors } from '../../../content/home/mentors';
import Section from '../../../blocks/Section/Section';
import Container from '../../../blocks/Container/Container';
import Columns from '../../../blocks/Columns/Columns';
import SectionTitle from '../../../blocks/SectionTitle/SectionTitle';
import Reveal from '../../../blocks/Reveal/Reveal';
import SmartLink from '../../../blocks/SmartLink/SmartLink';
import Button from '../../../blocks/Button/Button';
import ButtonRow from '../../../blocks/Button/ButtonRow';
import './Mentors.css';

export default function Mentors() {
    const { t } = useLanguage();

    return (
        <Section>
            <Container>
                <SectionTitle title={t(mentors.title)} text={t(mentors.text)} />

                <Columns count={4}>
                    {mentors.cards.map((mentor, index) => (
                        <Reveal key={index} className="mentor-card" order={index}>
                            <div className={`mentor-photo ${mentor.color}`}>
                                <img src={mentor.image} alt={t(mentor.name)} loading="lazy" />
                            </div>
                            <h3>{t(mentor.name)}</h3>
                            <span className="mentor-role">{t(mentor.role)}</span>
                            <p>{t(mentor.subject)}</p>
                            <SmartLink link={mentor.link}>
                                {t(mentors.linkText)}
                                <i className="fa-solid fa-arrow-right"></i>
                            </SmartLink>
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
