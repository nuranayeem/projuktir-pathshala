import { useState } from 'react';
import { useMatch } from '../../router/router';
import { useLanguage } from '../../context/LanguageContext';
import { useCart } from '../../context/CartContext';
import { useScrolledPast } from '../../hooks/useScrolledPast';
import { headerPhones, headerText } from '../../content/sections';
import { isShown } from '../../utils/places';
import Container from '../../components/Container/Container';
import Logo from '../../components/Logo/Logo';
import SmartLink from '../../components/SmartLink/SmartLink';
import AccountButton from './AccountButton';
import Menu from './Menu';
import LanguageSwitcher from './LanguageSwitcher';
import ReadingProgress from './ReadingProgress';
import './Header.css';

export default function Header() {
    const { t, toDigits } = useLanguage();
    const { cart } = useCart();
    const isPostPage = useMatch('/blog/:id');
    const isScrolled = useScrolledPast(10);
    const [isMenuOpen, setIsMenuOpen] = useState(false); // tablets and phones only

    return (
        <header className={isScrolled ? 'header scrolled' : 'header'}>
            <Container className="header-container">
                <Logo />

                <Menu isOpen={isMenuOpen} onClose={() => setIsMenuOpen(false)} />

                <div className="header-actions">
                    {isShown('header.headerPhones') && (
                        <div className="header-phones">
                            {headerPhones.map((phone) => (
                                <SmartLink key={phone.link} link={phone.link}>
                                    <i className={phone.icon}></i> {t(phone.number)}
                                </SmartLink>
                            ))}
                        </div>
                    )}

                    {isShown('header.languages') && <LanguageSwitcher />}

                    <SmartLink link="/cart" className="icon-button" aria-label={t(headerText.cart)}>
                        <i className="fa-solid fa-cart-shopping"></i>
                        <span className="cart-count">{toDigits(cart.length)}</span>
                    </SmartLink>

                    <AccountButton />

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

            {isPostPage && <ReadingProgress />}
        </header>
    );
}
