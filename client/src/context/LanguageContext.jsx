import { createContext, useContext, useEffect, useState } from 'react';
import { siteTitle } from '../content/site';

const LanguageContext = createContext();

const BANGLA_DIGITS = '০১২৩৪৫৬৭৮৯';

/* Keeps the chosen language (bn or en) for the whole website */
export function LanguageProvider({ children }) {
    const [language, setLanguage] = useState(localStorage.getItem('pp-lang') || 'bn');

    useEffect(() => {
        localStorage.setItem('pp-lang', language);
        document.documentElement.lang = language;
        document.title = siteTitle[language];
    }, [language]);

    /* t({ bn: 'হোম', en: 'Home' }) gives the text in the chosen language.
       A plain text, such as 'Facebook', stays the same in both languages. */
    function t(text) {
        if (text && typeof text === 'object') {
            return text[language];
        }
        return text;
    }

    /* 4.9 becomes ৪.৯ in Bangla */
    function toDigits(value) {
        if (language === 'en') {
            return String(value);
        }
        return String(value).replace(/\d/g, (digit) => BANGLA_DIGITS[digit]);
    }

    /* 25000 becomes 25,000 or ২৫,০০০ */
    function formatNumber(number) {
        return toDigits(number.toLocaleString('en-IN'));
    }

    return (
        <LanguageContext.Provider value={{ language, setLanguage, t, toDigits, formatNumber }}>
            {children}
        </LanguageContext.Provider>
    );
}

export function useLanguage() {
    return useContext(LanguageContext);
}
