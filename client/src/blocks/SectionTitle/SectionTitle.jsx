import './SectionTitle.css';

/* Heading and one line of text in the centre.

   <SectionTitle title="Our mentors" text="Learn from people who do the work" />

   onDark    white text for dark backgrounds (optional)
   children  shown above the heading (optional) */
export default function SectionTitle({ title, text, onDark = false, children }) {
    return (
        <div className={onDark ? 'section-title on-dark' : 'section-title'}>
            {children}
            <h2>{title}</h2>
            {text && <p>{text}</p>}
        </div>
    );
}
