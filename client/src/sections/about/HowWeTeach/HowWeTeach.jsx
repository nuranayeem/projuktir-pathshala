import { useLanguage } from '../../../context/LanguageContext';
import { howWeTeach } from '../../../content/aboutPage';
import Section from '../../../blocks/Section/Section';
import Container from '../../../blocks/Container/Container';
import SectionTitle from '../../../blocks/SectionTitle/SectionTitle';
import Reveal from '../../../blocks/Reveal/Reveal';
import './HowWeTeach.css';

export default function HowWeTeach() {
    const { t } = useLanguage();

    return (
        <Section>
            <Container>
                <Reveal>
                    <SectionTitle title={t(howWeTeach.title)} text={t(howWeTeach.text)} />
                </Reveal>

                {/* The numbers of the steps are made in the CSS file */}
                <ol className="steps">
                    {howWeTeach.steps.map((step, index) => (
                        <Reveal key={step.icon} tag="li" order={index}>
                            <span className="step-icon">
                                <i className={step.icon}></i>
                            </span>
                            <b>{t(step.title)}</b>
                            <p>{t(step.text)}</p>
                        </Reveal>
                    ))}
                </ol>
            </Container>
        </Section>
    );
}
