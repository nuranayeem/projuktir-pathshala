import { useLanguage } from '../../../context/LanguageContext';
import { courseFeatures } from '../../../content/home/courseFeatures';
import Section from '../../../components/Section/Section';
import Container from '../../../components/Container/Container';
import Columns from '../../../components/Columns/Columns';
import SectionTitle from '../../../components/SectionTitle/SectionTitle';
import Reveal from '../../../components/Reveal/Reveal';
import IconBox from '../../../components/IconBox/IconBox';
import './CourseFeatures.css';

export default function CourseFeatures() {
    const { t } = useLanguage();

    return (
        <Section background="light">
            <Container>
                <SectionTitle title={t(courseFeatures.title)} text={t(courseFeatures.text)} />

                <Columns count={4}>
                    {courseFeatures.cards.map((card, index) => (
                        <Reveal key={index} className="feature-card" order={index}>
                            <IconBox icon={card.icon} color={card.color} />
                            <h3>{t(card.title)}</h3>
                            <p>{t(card.text)}</p>
                        </Reveal>
                    ))}
                </Columns>
            </Container>
        </Section>
    );
}
