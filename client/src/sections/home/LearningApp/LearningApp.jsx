import { useLanguage } from '../../../context/LanguageContext';
import { learningApp } from '../../../content/home/learningApp';
import Section from '../../../components/Section/Section';
import Container from '../../../components/Container/Container';
import Reveal from '../../../components/Reveal/Reveal';
import SmartLink from '../../../components/SmartLink/SmartLink';
import './LearningApp.css';

export default function LearningApp() {
    const { t } = useLanguage();

    return (
        <Section id="app" className="app-section">
            <Container className="app-container">
                {/* Left: text */}
                <Reveal>
                    <span className="app-label">
                        <i className="fa-solid fa-mobile-screen-button"></i> {t(learningApp.label)}
                    </span>
                    <h2 className="app-title">
                        {t(learningApp.title)} <span>{t(learningApp.titleHighlight)}</span>
                    </h2>
                    <p className="app-lead">{t(learningApp.text)}</p>

                    <ul className="app-features">
                        {learningApp.features.map((feature, index) => (
                            <li key={index}>
                                <i className={feature.icon}></i>
                                <span>
                                    <b>{t(feature.title)}</b>
                                    <small>{t(feature.text)}</small>
                                </span>
                            </li>
                        ))}
                    </ul>

                    <div className="app-stores">
                        {learningApp.stores.map((store) => (
                            <SmartLink key={store.name} link={store.link} className="store-button">
                                <img className="store-icon" src={store.icon} alt="" />
                                <span>
                                    <small>{store.smallText}</small>
                                    {store.name}
                                </span>
                            </SmartLink>
                        ))}
                    </div>
                </Reveal>

                {/* Right: two phones */}
                <Reveal className="app-phones" order={1}>
                    {learningApp.phones.map((phone, index) => (
                        <img
                            key={phone.image}
                            className={index === 0 ? 'app-phone app-phone-back' : 'app-phone app-phone-front'}
                            src={phone.image}
                            alt={t(phone.imageText)}
                            width={phone.width}
                            height={phone.height}
                            loading="lazy"
                        />
                    ))}
                </Reveal>
            </Container>
        </Section>
    );
}
