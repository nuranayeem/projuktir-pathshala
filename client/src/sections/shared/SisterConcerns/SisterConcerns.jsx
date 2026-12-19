import { useLanguage } from '../../../context/LanguageContext';
import { sisterConcerns } from '../../../content/shared/sisterConcerns';
import Section from '../../../components/Section/Section';
import Container from '../../../components/Container/Container';
import SectionTitle from '../../../components/SectionTitle/SectionTitle';
import './SisterConcerns.css';

export default function SisterConcerns({ background = 'light' }) {
    const { t } = useLanguage();

    return (
        <Section background={background}>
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
