import { useLanguage } from '../../../context/LanguageContext';
import { sisterConcerns } from '../../../content/home/sisterConcerns';
import Section from '../../../blocks/Section/Section';
import Container from '../../../blocks/Container/Container';
import SectionTitle from '../../../blocks/SectionTitle/SectionTitle';
import './SisterConcerns.css';

export default function SisterConcerns() {
    const { t } = useLanguage();

    return (
        <Section background="light">
            <Container>
                <SectionTitle title={t(sisterConcerns.title)} />

                <ul className="sister-logos">
                    {sisterConcerns.logos.map((logo) => (
                        <li key={logo.name} className="sister-logo" title={logo.name}>
                            <img src={logo.image} alt={logo.name} loading="lazy" />
                        </li>
                    ))}
                </ul>
            </Container>
        </Section>
    );
}
