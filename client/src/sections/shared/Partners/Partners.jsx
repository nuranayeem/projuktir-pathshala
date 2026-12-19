import { useLanguage } from '../../../context/LanguageContext';
import { partners } from '../../../content/shared/partners';
import Section from '../../../components/Section/Section';
import Container from '../../../components/Container/Container';
import SectionTitle from '../../../components/SectionTitle/SectionTitle';
import Reveal from '../../../components/Reveal/Reveal';
import './Partners.css';

export default function Partners({ background = 'white' }) {
    const { t } = useLanguage();

    const logos = partners.logos.map((partner, index) => (
        <li key={index} className="partner-card">
            <img className="partner-logo" src={partner.image} alt="" />
            <span className="partner-name">
                <b>{t(partner.name)}</b>
                <small>{t(partner.text)}</small>
            </span>
        </li>
    ));

    return (
        <Section background={background} id="partners">
            <Container>
                <Reveal>
                    <SectionTitle title={t(partners.title)} text={t(partners.text)} />
                </Reveal>

                <Reveal className="partner-slider" order={1}>
                    <div className="partner-track">
                        <ul className="partner-group">{logos}</ul>
                        <ul className="partner-group" aria-hidden="true">
                            {logos}
                        </ul>
                    </div>
                </Reveal>
            </Container>
        </Section>
    );
}
