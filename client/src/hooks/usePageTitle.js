import { useEffect } from 'react';
import { useLanguage } from '../context/LanguageContext';

/* Sets the text of the browser tab: usePageTitle({ bn: 'যোগাযোগ', en: 'Contact' }) */
export function usePageTitle(title) {
    const { t } = useLanguage();
    const text = t(title);

    useEffect(() => {
        document.title = text;
    }, [text]);
}
