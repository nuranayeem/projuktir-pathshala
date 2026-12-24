'use client';

import { useLanguage } from '../context/LanguageContext';
import { notFoundPage } from '../content/sections';
import { isLinkShown } from '../utils/places';
import { usePageTitle } from '../hooks/usePageTitle';
import Button from '../components/Button/Button';
import ButtonRow from '../components/Button/ButtonRow';
import Container from '../components/Container/Container';
import ErrorScreen from '../components/ErrorScreen/ErrorScreen';
import Section from '../components/Section/Section';
import SmartLink from '../components/SmartLink/SmartLink';

/* 404: an address that is not a page of the website */
export default function NotFoundPage() {
    const { t } = useLanguage();
    usePageTitle(notFoundPage.pageTitle);

    return (
        <Section background="light">
            <Container>
                <ErrorScreen
                    code="404"
                    icon="fa-solid fa-magnifying-glass"
                    badge={t(notFoundPage.badge)}
                    title={t(notFoundPage.title)}
                    text={t(notFoundPage.text)}
                >
                    <ButtonRow>
                        <Button link="/" iconFirst="fa-solid fa-house">
                            {t(notFoundPage.homeButton)}
                        </Button>
                        <Button link="/courses" color="outline" icon="fa-solid fa-arrow-right">
                            {t(notFoundPage.coursesButton)}
                        </Button>
                    </ButtonRow>

                    <div className="error-links">
                        <h2>{t(notFoundPage.linksTitle)}</h2>
                        <ul>
                            {notFoundPage.links.filter((item) => isLinkShown(item.link)).map((item) => (
                                <li key={item.link}>
                                    <SmartLink link={item.link}>
                                        <i className={item.icon}></i>
                                        {t(item.text)}
                                    </SmartLink>
                                </li>
                            ))}
                        </ul>
                    </div>
                </ErrorScreen>
            </Container>
        </Section>
    );
}
