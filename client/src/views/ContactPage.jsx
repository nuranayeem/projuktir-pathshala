'use client';

import { useLanguage } from '../context/LanguageContext';
import { contactPage } from '../content/sections';
import { getDescription, isShown } from '../utils/places';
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
    usePageTitle(contactPage.pageTitle, getDescription('contact'));

    return (
        <>
            <Section background="light">
                <Container>
                    <PageTitle title={t(contactPage.title)} highlight={t(contactPage.titleHighlight)} />

                    <div className="contact-columns">
                        {/* Left */}
                        <div className="contact-main">
                            {isShown('contact.contactForm') && <ContactForm showToast={showToast} />}
                            {isShown('contact.quickContact') && <QuickContact />}
                        </div>

                        {/* Right */}
                        <aside className="contact-side">
                            {isShown('contact.supportPhoto') && <SupportPhoto />}
                            <div className="contact-side-cards">
                                {isShown('contact.officeHours') && <OfficeHours />}
                                {isShown('contact.socialMediaTitle') && <SocialMedia />}
                            </div>
                        </aside>
                    </div>
                </Container>
            </Section>

            {isShown('contact.campusMap') && <CampusMap />}
            {isShown('contact.partners') && <Partners background="light" />}
            {isShown('contact.sisterConcerns') && <SisterConcerns background="white" />}
            {isShown('contact.paymentMethods') && <PaymentMethods background="light" />}
            {toast}
        </>
    );
}
