import './Section.css';

/* The outer box of every part of a page.

   <Section background="light" height="600px" id="faq">

   background  "white" or "light"
   height      smallest height (optional)
   id          for links like #faq (optional) */
export default function Section({ background = 'white', height, id, className = '', children }) {
    return (
        <section id={id} className={`section ${background} ${className}`} style={{ minHeight: height }}>
            {children}
        </section>
    );
}
