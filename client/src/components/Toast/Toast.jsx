import './Toast.css';

/* Small message at the bottom of the screen */
export default function Toast({ message, isVisible }) {
    return (
        <div className={isVisible ? 'toast visible' : 'toast'} role="status">
            {message}
        </div>
    );
}
