import Breadcrumb from '../Breadcrumb/Breadcrumb';
import Container from '../Container/Container';
import Glow from '../Glow/Glow';
import './PageHero.css';

/* Dark top part of every page except the home page.

   pageName        last word of "Home > All courses"
   title           big title
   titleHighlight  last words of the title, in blue
   text            line under the title
   children        anything under the text, such as a search box */
export default function PageHero({ pageName, title, titleHighlight, text, children }) {
    return (
        <section className="page-hero">
            <Glow />

            <Container className="page-hero-container">
                <Breadcrumb pageName={pageName} />

                <h1>
                    {title} <span className="highlight">{titleHighlight}</span>
                </h1>
                <p>{text}</p>

                {children}
            </Container>
        </section>
    );
}
