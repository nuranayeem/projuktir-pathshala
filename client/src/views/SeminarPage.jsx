'use client';

import { Navigate, useNavigate, useParams } from '../router/router';
import { useLanguage } from '../context/LanguageContext';
import { seminarPage } from '../content/sections';
import { usePageTitle } from '../hooks/usePageTitle';
import { findSeminar } from '../utils/seminars';
import Breadcrumb from '../components/Breadcrumb/Breadcrumb';
import Container from '../components/Container/Container';
import Popup from '../components/Popup/Popup';
import Section from '../components/Section/Section';
import SeminarDetails from '../sections/seminar/SeminarDetails/SeminarDetails';
import './SeminarPage.css';

/* /seminars/graphic-design shows the seminar with id "graphic-design".
   An unknown id goes to the list of seminars on the home page.

   isPopup  true when it was opened with a button: then it lies over the page the visitor was on.
            Google, or a visitor with the link, gets the whole page. */
export default function SeminarPage({ isPopup = false }) {
    const { id } = useParams();
    const seminar = findSeminar(id);

    if (!seminar) return <Navigate to={seminarPage.allSeminars.link} replace />;
    return <Seminar key={seminar.id} seminar={seminar} isPopup={isPopup} />;
}

function Seminar({ seminar, isPopup }) {
    const { t } = useLanguage();
    const navigate = useNavigate();

    usePageTitle(
        {
            bn: `${seminar.title.bn} | ${seminarPage.siteName.bn}`,
            en: `${seminar.title.en} | ${seminarPage.siteName.en}`,
        },
        seminar.about
    );

    if (isPopup) {
        return (
            <Popup label={t(seminar.title)} closeText={t(seminarPage.close)} onClose={() => navigate(-1)}>
                <SeminarDetails seminar={seminar} />
            </Popup>
        );
    }

    return (
        <Section background="light">
            <Container>
                <Breadcrumb
                    links={[{ text: t(seminarPage.allSeminars.text), link: seminarPage.allSeminars.link }]}
                    pageName={t(seminar.topic)}
                    onLight
                />
                <div className="seminar-page-box">
                    <SeminarDetails seminar={seminar} />
                </div>
            </Container>
        </Section>
    );
}
