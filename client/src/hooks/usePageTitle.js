import { useEffect } from 'react';
import { useLanguage } from '../context/LanguageContext';

/* Sets the text of the browser tab: usePageTitle({ bn: 'যোগাযোগ', en: 'Contact' })

   description  the text under the link on Google (optional)

   Next.js already writes both for every page, popups too, from src/server/pageInfo.js,
   in the language of the visitor. This keeps them right when the visitor changes the language,
   and when Next.js shows a page again from its memory (back and forward).
   It only changes the text: the tags belong to Next.js, which takes the one of the page
   behind back when a popup closes. */
export function usePageTitle(title, description) {
    const { t } = useLanguage();
    const titleText = t(title);
    const descriptionText = t(description);

    useEffect(() => {
        // Between two pages Next.js may have no <title> yet: then it writes this one itself.
        // (document.title would make a second <title> that stays.)
        const tag = document.querySelector('title');

        if (tag && tag.textContent !== titleText) {
            tag.textContent = titleText;
        }
    }, [titleText]);

    useEffect(() => {
        const tag = document.querySelector('meta[name="description"]');

        if (descriptionText && tag && tag.content !== descriptionText) {
            tag.content = descriptionText;
        }
    }, [descriptionText]);
}
