import { useState } from 'react';
import { useNavigate } from '../../../router/router';
import { useLanguage } from '../../../context/LanguageContext';
import { useTypingText } from '../../../hooks/useTypingText';
import { hero } from '../../../content/sections';
import Container from '../../../components/Container/Container';
import SmartLink from '../../../components/SmartLink/SmartLink';
import Glow from '../../../components/Glow/Glow';
import SearchBox from '../../../components/SearchBox/SearchBox';
import './Hero.css';

export default function Hero() {
    const { t } = useLanguage();
    const navigate = useNavigate();
    const typingText = useTypingText(t(hero.typingWords));
    const [query, setQuery] = useState('');

    function showResults() {
        navigate(`/courses?q=${encodeURIComponent(query)}`);
    }

    return (
        <section className="hero">
            <Glow />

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
                        <SearchBox
                            placeholder={t(hero.search.placeholder)}
                            buttonText={t(hero.search.button)}
                            query={query}
                            onQueryChange={setQuery}
                            onSearch={showResults}
                        />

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
