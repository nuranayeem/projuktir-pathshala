'use client';

import { useLanguage } from '../context/LanguageContext';
import { contactPage } from '../content/sections';
import { usePageTitle } from '../hooks/usePageTitle';
import { useToast } from '../hooks/useToast';
import Section from '../components/Section/Section';
import Container from '../components/Container/Container';
import PageTitle from '../components/PageTitle/PageTitle';
import ContactForm from '../sections/contact/ContactForm/ContactForm';
import QuickContact from '../sections/contact/QuickContact/QuickContact';
import SupportPhoto from '../sections/contact/SupportPhoto/SupportPhoto';
import OfficeHours from '../sections/contact/OfficeHours/OfficeHours';
import SocialMedia from '../sections/contact/SocialMedia/SocialMedia';
import CampusMap from '../sections/contact/CampusMap/CampusMap';
import Partners from '../sections/shared/Partners/Partners';
import SisterConcerns from '../sections/shared/SisterConcerns/SisterConcerns';
import PaymentMethods from '../sections/shared/PaymentMethods/PaymentMethods';
import './ContactPage.css';

export default function ContactPage() {
    const { t } = useLanguage();
    const [toast, showToast] = useToast();
    usePageTitle(contactPage.pageTitle);

    return (
        <>
            <Section background="light">
                <Container>
                    <PageTitle title={t(contactPage.title)} highlight={t(contactPage.titleHighlight)} />

                    <div className="contact-columns">
                        {/* Left */}
                        <div className="contact-main">
                            <ContactForm showToast={showToast} />
                            <QuickContact />
                        </div>

                        {/* Right */}
                        <aside className="contact-side">
                            <SupportPhoto />
                            <div className="contact-side-cards">
                                <OfficeHours />
                                <SocialMedia />
                            </div>
                        </aside>
                    </div>
                </Container>
            </Section>

            <CampusMap />
            <Partners background="light" />
            <SisterConcerns background="white" />
            <PaymentMethods background="light" />
            {toast}
        </>
    );
}
