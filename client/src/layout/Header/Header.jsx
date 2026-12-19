import { useState } from 'react';
import { useLanguage } from '../../context/LanguageContext';
import { useScrolledPast } from '../../hooks/useScrolledPast';
import { headerPhones } from '../../content/site';
import { headerText } from '../../content/header';
import Container from '../../blocks/Container/Container';
import Logo from '../../blocks/Logo/Logo';
import Button from '../../blocks/Button/Button';
import SmartLink from '../../blocks/SmartLink/SmartLink';
import Menu from './Menu';
import LanguageSwitcher from './LanguageSwitcher';
import './Header.css';

export default function Header() {
    const { t } = useLanguage();
    const isScrolled = useScrolledPast(10);
    const [isMenuOpen, setIsMenuOpen] = useState(false); // tablets and phones only

    return (
        <header className={isScrolled ? 'header scrolled' : 'header'}>
            <Container className="header-container">
                <Logo />

                <Menu isOpen={isMenuOpen} onClose={() => setIsMenuOpen(false)} />

                <div className="header-actions">
                    <div className="header-phones">
                        {headerPhones.map((phone) => (
                            <SmartLink key={phone.link} link={phone.link}>
                                <i className={phone.icon}></i> {t(phone.number)}
                            </SmartLink>
                        ))}
                    </div>

                    <LanguageSwitcher />

                    <SmartLink link="#" className="icon-button" aria-label={t(headerText.cart)}>
                        <i className="fa-solid fa-cart-shopping"></i>
                        <span className="cart-count">0</span>
                    </SmartLink>

                    {/* Phones show the person icon, bigger screens show the button */}
                    <SmartLink
                        link={headerText.signInLink}
                        className="icon-button account-icon"
                        aria-label={t(headerText.account)}
                    >
                        <i className="fa-regular fa-user"></i>
                    </SmartLink>
                    <Button link={headerText.signInLink} size="small" className="sign-in-button">
                        {t(headerText.signIn)}
                    </Button>

                    <button
                        type="button"
                        className={isMenuOpen ? 'menu-button active' : 'menu-button'}
                        aria-label={t(headerText.menu)}
                        aria-expanded={isMenuOpen}
                        onClick={() => setIsMenuOpen(!isMenuOpen)}
                    >
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </Container>
        </header>
    );
}
