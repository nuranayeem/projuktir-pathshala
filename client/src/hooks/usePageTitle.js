import { useEffect } from 'react';
import { useLanguage } from '../context/LanguageContext';

/* Sets the text of the browser tab: usePageTitle({ bn: 'যোগাযোগ', en: 'Contact' })

   description  the text under the link on Google (optional)

   When a popup closes, the title of the page behind it comes back. */
export function usePageTitle(title, description) {
    const { t } = useLanguage();
    const titleText = t(title);
    const descriptionText = t(description);

    useEffect(() => {
        const oldTitle = document.title;
        document.title = titleText;

        return () => {
            document.title = oldTitle;
        };
    }, [titleText]);

    useEffect(() => {
        if (!descriptionText) return;

        const tag = document.querySelector('meta[name="description"]');
        const oldDescription = tag.content;
        tag.content = descriptionText;

        return () => {
            tag.content = oldDescription;
        };
    }, [descriptionText]);
}
