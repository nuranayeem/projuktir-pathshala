import { useLanguage } from '../../../context/LanguageContext';
import { aboutUs } from '../../../content/shared/aboutUs';
import Section from '../../../components/Section/Section';
import Container from '../../../components/Container/Container';
import Reveal from '../../../components/Reveal/Reveal';
import Button from '../../../components/Button/Button';
import './AboutUs.css';

/* titleTag    "h1" when this is the top of a page
   mainButton  another blue button: { text, link } (optional) */
export default function AboutUs({ titleTag: Title = 'h2', mainButton = aboutUs.mainButton }) {
    const { t } = useLanguage();

    return (
        <Section className="about">
            <Container className="about-container">
                {/* Left: text */}
                <Reveal className="about-text">
                    <span className="about-label">
                        <i className="fa-solid fa-circle-info"></i>
                        {t(aboutUs.label)}
                    </span>
                    <Title className="about-title">
                        {t(aboutUs.title)} <span>{t(aboutUs.titleHighlight)}</span>
                    </Title>
                    <p className="about-lead">{t(aboutUs.lead)}</p>
                    <p>{t(aboutUs.text)}</p>

                    <ul className="about-points">
                        {aboutUs.points.map((point, index) => (
                            <li key={index}>
                                <i className="fa-solid fa-circle-check"></i>
                                {t(point)}
                            </li>
                        ))}
                    </ul>

                    <div className="about-buttons">
                        <Button link={mainButton.link} icon="fa-solid fa-arrow-right">
                            {t(mainButton.text)}
                        </Button>
                        <Button
                            link={aboutUs.secondButton.link}
                            color="outline"
                            iconFirst="fa-solid fa-headset"
                        >
                            {t(aboutUs.secondButton.text)}
                        </Button>
                    </div>
                </Reveal>

                {/* Right: two photos and two small badges that move slowly */}
                <div className="about-photos" aria-hidden="true">
                    {aboutUs.photos.map((photo, index) => (
                        <img
                            key={photo}
                            className={`about-photo about-photo-${index + 1}`}
                            src={photo}
                            alt=""
                            loading="lazy"
                        />
                    ))}

                    {aboutUs.badges.map((badge, index) => (
                        <div key={index} className={`about-badge about-badge-${index + 1}`}>
                            <i className={badge.icon}></i>
                            <span>
                                <b>{t(badge.title)}</b>
                                <small>{t(badge.text)}</small>
                            </span>
                        </div>
                    ))}
                </div>
            </Container>
        </Section>
    );
}
