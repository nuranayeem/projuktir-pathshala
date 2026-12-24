import { useLanguage } from '../../context/LanguageContext';
import { footer, socialLinks } from '../../content/sections';
import { isLinkShown, isShown } from '../../utils/places';
import Container from '../../components/Container/Container';
import Logo from '../../components/Logo/Logo';
import SmartLink from '../../components/SmartLink/SmartLink';
import './Footer.css';

export default function Footer() {
    const { t } = useLanguage();

    return (
        <footer className="footer" id="contact">
            <Container className="footer-columns">
                <div>
                    <Logo className="footer-logo" />
                    <p className="footer-text">{t(footer.text)}</p>
                    <p className="footer-text footer-text-more">{t(footer.moreText)}</p>

                    {isShown('footer.socialLinks') && (
                        <div className="footer-social">
                            {socialLinks.map((social) => (
                                <SmartLink key={social.name} link={social.link} aria-label={social.name}>
                                    <i className={social.icon}></i>
                                </SmartLink>
                            ))}
                        </div>
                    )}
                </div>

                {footer.linkColumns.map((column, index) => (
                    <div key={index}>
                        <h4>{t(column.title)}</h4>
                        <ul className="footer-links">
                            {column.links.filter((item) => isLinkShown(item.link)).map((item) => (
                                <li key={item.link}>
                                    <SmartLink link={item.link}>{t(item.text)}</SmartLink>
                                </li>
                            ))}
                        </ul>
                    </div>
                ))}

                <div>
                    <h4>{t(footer.contactTitle)}</h4>
                    <ul className="footer-contact">
                        {footer.contactItems.map((item, index) => (
                            <li key={index}>
                                <i className={item.icon}></i>
                                {item.link ? (
                                    <SmartLink link={item.link}>{t(item.text)}</SmartLink>
                                ) : (
                                    t(item.text)
                                )}
                            </li>
                        ))}
                    </ul>
                </div>
            </Container>

            {/* Every policy opens in a new tab */}
            <Container className="footer-policies">
                {footer.policyLinks.map((item) => (
                    <SmartLink key={item.link} link={item.link} target="_blank">
                        {t(item.text)}
                    </SmartLink>
                ))}
            </Container>

            <Container className="footer-copyright">
                {t(footer.copyright)} {footer.madeBy.text}{' '}
                <SmartLink link={footer.madeBy.link}>{footer.madeBy.name}</SmartLink>
            </Container>
        </footer>
    );
}
