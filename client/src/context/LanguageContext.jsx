import { createContext, useContext, useEffect } from 'react';
import { FIRST_LANGUAGE } from '../utils/firstLanguage';
import { LANGUAGE_KEY } from '../utils/savedKeys';
import { saveItem, useBrowserState } from './BrowserContext';

const LanguageContext = createContext();

const BANGLA_DIGITS = '০১২৩৪৫৬৭৮৯';

/* Keeps the chosen language (bn or en) for the whole website */
export function LanguageProvider({ children }) {
    const [language, setLanguage] = useBrowserState(
        (storage) => storage.getItem(LANGUAGE_KEY) || FIRST_LANGUAGE
    );

    useEffect(() => {
        saveItem(LANGUAGE_KEY, language);
        document.documentElement.lang = language;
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
