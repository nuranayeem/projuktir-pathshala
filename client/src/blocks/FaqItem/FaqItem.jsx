import Collapse from '../Collapse/Collapse';
import './FaqItem.css';

/* One question. The answer opens when the question is clicked. */
export default function FaqItem({ question, answer, isOpen, onClick }) {
    return (
        <div className={isOpen ? 'faq-item open' : 'faq-item'}>
            <button type="button" className="faq-question" aria-expanded={isOpen} onClick={onClick}>
                {question}
                <i className="fa-solid fa-plus"></i>
            </button>
            <Collapse isOpen={isOpen}>
                <p className="faq-answer">{answer}</p>
            </Collapse>
        </div>
    );
}
