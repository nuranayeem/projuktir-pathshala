import { useScrolledPast } from '../../hooks/useScrolledPast';
import './BackToTop.css';

export default function BackToTop() {
    const isVisible = useScrolledPast(600);

    function scrollToTop() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    return (
        <button
            type="button"
            className={isVisible ? 'back-to-top visible' : 'back-to-top'}
            aria-label="Back to top"
            onClick={scrollToTop}
        >
            <i className="fa-solid fa-arrow-up"></i>
        </button>
    );
}
