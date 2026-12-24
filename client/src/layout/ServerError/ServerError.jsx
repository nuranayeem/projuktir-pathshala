'use client';

import { useEffect, useState } from 'react';
import { serverErrorPage } from '../../content/errorPages';
import { FIRST_LANGUAGE } from '../../utils/firstLanguage';
import ErrorScreen from '../../components/ErrorScreen/ErrorScreen';
import '../../components/Button/Button.css';
import './ServerError.css';

/* 503: shown in place of the website when the server or the database does not answer.
   The rest of the website needs the server, so this page has its own small header.

   language  the language the visitor chose before: "bn" or "en" */
export default function ServerError({ language = FIRST_LANGUAGE }) {
    const [shown, setShown] = useState(language === 'bn' ? 'bn' : 'en');
    const t = (text) => (text && typeof text === 'object' ? text[shown] : text);
    const title = t(serverErrorPage.pageTitle);

    // The title of the browser tab follows the language button
    useEffect(() => {
        const tag = document.querySelector('title');
        if (tag) tag.textContent = title;
    }, [title]);

    return (
        <div className="server-error" lang={shown}>
            <header className="server-error-top">
                <img src="/images/logo.png" alt="প্রযুক্তির পাঠশালা ইনস্টিটিউট" />
                <button type="button" onClick={() => setShown(shown === 'bn' ? 'en' : 'bn')}>
                    <i className="fa-solid fa-globe"></i>
                    {t(serverErrorPage.otherLanguage)}
                </button>
            </header>

            <ErrorScreen
                code="503"
                icon="fa-solid fa-screwdriver-wrench"
                badge={t(serverErrorPage.badge)}
                title={t(serverErrorPage.title)}
                text={t(serverErrorPage.text)}
            >
                <div className="button-row">
                    <button
                        type="button"
                        className="button button-primary"
                        onClick={() => window.location.reload()}
                    >
                        <i className="fa-solid fa-rotate-right"></i>
                        {t(serverErrorPage.retryButton)}
                    </button>
                    <a className="button button-outline" href={serverErrorPage.phone.link}>
                        <i className="fa-solid fa-phone"></i>
                        {t(serverErrorPage.phone.text)}
                    </a>
                </div>
            </ErrorScreen>
        </div>
    );
}
