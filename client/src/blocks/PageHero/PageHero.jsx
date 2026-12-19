import { useLanguage } from '../../context/LanguageContext';
import { homeLinkText } from '../../content/site';
import Container from '../Container/Container';
import Glow from '../Glow/Glow';
import SmartLink from '../SmartLink/SmartLink';
import './PageHero.css';

/* Dark top part of every page except the home page.

   pageName        last word of "Home > All courses"
   title           big title
   titleHighlight  last words of the title, in blue
   text            line under the title
   children        anything under the text, such as a search box */
export default function PageHero({ pageName, title, titleHighlight, text, children }) {
    const { t } = useLanguage();

    return (
        <section className="page-hero">
            <Glow />

            <Container className="page-hero-container">
                <nav className="breadcrumb" aria-label="breadcrumb">
                    <SmartLink link="index.html">
                        <i className="fa-solid fa-house"></i> {t(homeLinkText)}
                    </SmartLink>
                    <i className="fa-solid fa-chevron-right"></i>
                    <span>{pageName}</span>
                </nav>

                <h1>
                    {title} <span className="highlight">{titleHighlight}</span>
                </h1>
                <p>{text}</p>

                {children}
            </Container>
        </section>
    );
}
