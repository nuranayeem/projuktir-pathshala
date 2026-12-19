import { useEffect, useRef, useState } from 'react';
import { useLanguage } from '../../context/LanguageContext';
import { languages } from '../../content/sections';
import './LanguageSwitcher.css';

export default function LanguageSwitcher() {
    const { language, setLanguage } = useLanguage();
    const [isOpen, setIsOpen] = useState(false);
    const boxRef = useRef(null);
    const current = languages.find((item) => item.code === language);

    // Close with a click anywhere else, or with the Esc key
    useEffect(() => {
        function handleClick(event) {
            if (!boxRef.current.contains(event.target)) setIsOpen(false);
        }
        function handleKey(event) {
            if (event.key === 'Escape') setIsOpen(false);
        }

        document.addEventListener('click', handleClick);
        document.addEventListener('keydown', handleKey);
        return () => {
            document.removeEventListener('click', handleClick);
            document.removeEventListener('keydown', handleKey);
        };
    }, []);

    function chooseLanguage(code) {
        setLanguage(code);
        setIsOpen(false);
    }

    return (
        <div ref={boxRef} className={isOpen ? 'language open' : 'language'}>
            <button
                type="button"
                className="language-button"
                aria-label="Language / ভাষা"
                aria-expanded={isOpen}
                onClick={() => setIsOpen(!isOpen)}
            >
                <img className="language-flag" src={current.flag} alt={current.name} />
                <i className="fa-solid fa-chevron-down"></i>
            </button>

            <ul className="language-menu">
                {languages.map((item) => (
                    <li key={item.code}>
                        <button
                            type="button"
                            className={item.code === language ? 'active' : ''}
                            onClick={() => chooseLanguage(item.code)}
                        >
                            <img className="language-flag" src={item.flag} alt="" />
                            {item.name}
                        </button>
                    </li>
                ))}
            </ul>
        </div>
    );
}
