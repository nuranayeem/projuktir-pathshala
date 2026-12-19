'use client';

import { useParams } from '../router/router';
import { useLanguage } from '../context/LanguageContext';
import { legalPages, legalText } from '../content/sections';
import { usePageTitle } from '../hooks/usePageTitle';
import Section from '../components/Section/Section';
import Container from '../components/Container/Container';
import PageTitle from '../components/PageTitle/PageTitle';
import LegalMenu from '../sections/legal/LegalMenu/LegalMenu';
import LegalDocument from '../sections/legal/LegalDocument/LegalDocument';
import './LegalPage.css';

/* /legal/terms, /legal/privacy, /legal/refund and /legal/disclaimer.
   An unknown address shows the first one. */
export default function LegalPage() {
    const { id } = useParams();
    const { t } = useLanguage();
    const page = legalPages.find((item) => item.id === id) || legalPages[0];

    const title = {
        bn: `${page.name.bn} | ${legalText.siteName.bn}`,
        en: `${page.name.en} | ${legalText.siteName.en}`,
    };
    usePageTitle(title, page.googleText);

    return (
        <Section background="light">
            <Container>
                <PageTitle title={t(page.title)} highlight={t(page.titleHighlight)} />
                <div className="legal-layout">
                    <LegalMenu openPage={page} />
                    <LegalDocument page={page} />
                </div>
            </Container>
        </Section>
    );
}
