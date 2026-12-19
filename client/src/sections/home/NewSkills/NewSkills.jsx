import { useLanguage } from '../../../context/LanguageContext';
import { newSkills } from '../../../content/home/newSkills';
import Section from '../../../components/Section/Section';
import Container from '../../../components/Container/Container';
import Columns from '../../../components/Columns/Columns';
import SectionTitle from '../../../components/SectionTitle/SectionTitle';
import Reveal from '../../../components/Reveal/Reveal';
import IconBox from '../../../components/IconBox/IconBox';
import Button from '../../../components/Button/Button';
import ButtonRow from '../../../components/Button/ButtonRow';
import './NewSkills.css';

export default function NewSkills() {
    const { t } = useLanguage();

    return (
        <Section background="light">
            <Container>
                <SectionTitle title={t(newSkills.title)} text={t(newSkills.text)} />

                <Columns count={2}>
                    {newSkills.cards.map((card, index) => (
                        <Reveal key={index} className={`skill-card ${card.color}`} order={index}>
                            <IconBox icon={card.icon} color="glass" />
                            <h3>{t(card.title)}</h3>
                            <p>{t(card.text)}</p>
                        </Reveal>
                    ))}
                </Columns>

                <ButtonRow>
                    <Button link={newSkills.button.link} color="red">
                        {t(newSkills.button.text)}
                    </Button>
                </ButtonRow>
            </Container>
        </Section>
    );
}
