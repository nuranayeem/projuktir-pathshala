import './EmptyMessage.css';

/* Message when there is nothing to show. Put a button between the tags. */
export default function EmptyMessage({ icon, title, text, children }) {
    return (
        <div className="empty-message">
            <div className="empty-message-icon">
                <i className={icon}></i>
            </div>
            <h3>{title}</h3>
            <p>{text}</p>
            {children}
        </div>
    );
}
