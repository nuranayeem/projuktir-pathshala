import { useLanguage } from '../../../context/LanguageContext';
import { approvals } from '../../../content/home/approvals';
import Section from '../../../components/Section/Section';
import Container from '../../../components/Container/Container';
import SectionTitle from '../../../components/SectionTitle/SectionTitle';
import Reveal from '../../../components/Reveal/Reveal';
import Carousel from '../../../components/Carousel/Carousel';
import './Approvals.css';

export default function Approvals() {
    const { t } = useLanguage();

    return (
        <Section background="light" id="approvals">
            <Container>
                <Reveal>
                    <SectionTitle title={t(approvals.title)} text={t(approvals.text)} />
                </Reveal>

                <Reveal order={1}>
                    <Carousel
                        className="approval-carousel"
                        seconds={3.5}
                        alwaysLoop
                        previousText={t(approvals.previousText)}
                        nextText={t(approvals.nextText)}
                    >
                        {approvals.logos.map((logo) => (
                            <div key={logo.name} className="approval-card">
                                <img src={logo.image} alt={logo.name} />
                            </div>
                        ))}
                    </Carousel>
                </Reveal>
            </Container>
        </Section>
    );
}
