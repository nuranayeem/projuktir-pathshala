import { useLanguage } from '../../../context/LanguageContext';
import { useTypingText } from '../../../hooks/useTypingText';
import { hero } from '../../../content/home/hero';
import Container from '../../../blocks/Container/Container';
import SmartLink from '../../../blocks/SmartLink/SmartLink';
import SearchBox from './SearchBox';
import './Hero.css';

export default function Hero() {
    const { t } = useLanguage();
    const typingText = useTypingText(t(hero.typingWords));

    return (
        <section className="hero">
            {/* Two soft coloured lights in the background */}
            <div className="hero-glow hero-glow-red"></div>
            <div className="hero-glow hero-glow-blue"></div>

            <Container className="hero-container">
                {/* Left: small cards */}
                <div className="hero-cards">
                    {hero.cards.map((card, index) => (
                        <div key={index} className="hero-card">
                            <i className={card.icon}></i>
                            <b>{t(card.title)}</b>
                            <span>{t(card.text)}</span>
                        </div>
                    ))}
                </div>

                {/* Right: title, text and search */}
                <div className="hero-text">
                    <h1>
                        {t(hero.title)} <span className="highlight">{t(hero.titleHighlight)}</span>
                    </h1>

                    <p className="hero-typing">
                        {t(hero.typingLabel)} <span className="hero-typing-text">{typingText}</span>
                        <span className="hero-typing-cursor">_</span>
                    </p>

                    <p className="hero-subtitle">{t(hero.subtitle)}</p>

                    <div className="hero-search-area">
                        <SearchBox />

                        <div className="hero-popular">
                            <span>{t(hero.popularLabel)}</span>
                            {hero.popularLinks.map((item) => (
                                <SmartLink key={item.link} link={item.link}>
                                    {t(item.text)}
                                </SmartLink>
                            ))}
                        </div>
                    </div>
                </div>
            </Container>
        </section>
    );
}
