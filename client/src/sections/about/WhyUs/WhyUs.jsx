import { useLanguage } from '../../../context/LanguageContext';
import { whyUs } from '../../../content/aboutPage';
import { twoDigits } from '../../../utils/dates';
import Section from '../../../blocks/Section/Section';
import Container from '../../../blocks/Container/Container';
import SectionTitle from '../../../blocks/SectionTitle/SectionTitle';
import Reveal from '../../../blocks/Reveal/Reveal';
import './WhyUs.css';

export default function WhyUs() {
    const { t, toDigits } = useLanguage();

    return (
        <Section background="light">
            <Container>
                <Reveal>
                    <SectionTitle title={t(whyUs.title)} text={t(whyUs.text)} />
                </Reveal>

                <div className="reasons">
                    {whyUs.reasons.map((reason, index) => (
                        <Reveal key={reason.icon} className="reason" order={index}>
                            <span className="reason-number">{toDigits(twoDigits(index + 1))}</span>
                            <i className={reason.icon}></i>
                            <h3>{t(reason.title)}</h3>
                            <p>{t(reason.text)}</p>
                        </Reveal>
                    ))}
                </div>
            </Container>
        </Section>
    );
}
