import './ContentBlock.css';

/* White box with a title. All fields are optional.

   <ContentBlock id="faq" icon="fa-solid fa-star" title="Reviews" text="Small text">...</ContentBlock> */
export default function ContentBlock({ id, icon, title, text, children }) {
    return (
        <section className="content-block" id={id}>
            {title && (
                <h2>
                    <i className={icon}></i>
                    {title}
                </h2>
            )}
            {text && <p className="content-block-text">{text}</p>}
            {children}
        </section>
    );
}
