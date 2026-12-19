import { useLanguage } from '../../../context/LanguageContext';
import { mission } from '../../../content/aboutPage';
import Section from '../../../components/Section/Section';
import Container from '../../../components/Container/Container';
import SectionTitle from '../../../components/SectionTitle/SectionTitle';
import Reveal from '../../../components/Reveal/Reveal';
import './Mission.css';

export default function Mission() {
    const { t } = useLanguage();

    return (
        <Section background="light">
            <Container>
                <Reveal>
                    <SectionTitle title={t(mission.title)} text={t(mission.text)} />
                </Reveal>

                <div className="mission-cards">
                    {mission.cards.map((card, index) => (
                        <Reveal key={card.icon} className={`mission-card ${card.color}`} order={index}>
                            <span className="mission-icon">
                                <i className={card.icon}></i>
                            </span>
                            <h3>{t(card.title)}</h3>
                            {card.text && <p>{t(card.text)}</p>}
                            {card.points && (
                                <ul>
                                    {card.points.map((point, pointIndex) => (
                                        <li key={pointIndex}>
                                            <i className="fa-solid fa-check"></i> {t(point)}
                                        </li>
                                    ))}
                                </ul>
                            )}
                        </Reveal>
                    ))}
                </div>
            </Container>
        </Section>
    );
}
