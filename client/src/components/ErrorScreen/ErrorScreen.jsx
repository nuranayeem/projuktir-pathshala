import './ErrorScreen.css';

/* The look of the error pages: the big number, the title, the text and the buttons between the tags.

   code   "404" or "503"
   icon   the icon on the number
   badge  the small text above the title */
export default function ErrorScreen({ code, icon, badge, title, text, children }) {
    return (
        <div className="error-screen">
            <div className="error-code" aria-hidden="true">
                <span>{code}</span>
                <i className={`error-code-icon ${icon}`}></i>
            </div>
            <span className="error-badge">{badge}</span>
            <h1>{title}</h1>
            <p>{text}</p>
            {children}
        </div>
    );
}
