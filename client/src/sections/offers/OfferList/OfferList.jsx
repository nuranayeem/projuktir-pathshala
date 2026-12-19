import { useState } from 'react';
import { useLanguage } from '../../../context/LanguageContext';
import { offersPage } from '../../../content/offersPage';
import Section from '../../../components/Section/Section';
import Container from '../../../components/Container/Container';
import SectionTitle from '../../../components/SectionTitle/SectionTitle';
import OfferCard from './OfferCard';
import './OfferList.css';

const ALL = 'all';

/* Tabs (all, running, coming, ended) and a card for every offer */
export default function OfferList({ offers, reminders, onReminderClick, onTimeOver, showToast }) {
    const { t, toDigits } = useLanguage();
    const [activeTab, setActiveTab] = useState(ALL);

    function getOffersOfTab(tabId) {
        return tabId === ALL ? offers : offers.filter((item) => item.status === tabId);
    }

    const shownOffers = getOffersOfTab(activeTab);

    return (
        <Section background="light" id="all-offers">
            <Container>
                <SectionTitle title={t(offersPage.listTitle)} text={t(offersPage.listText)} />

                <div className="season-tabs" role="tablist">
                    {offersPage.tabs.map((tab) => (
                        <button
                            key={tab.id}
                            type="button"
                            role="tab"
                            className={tab.id === activeTab ? 'active' : ''}
                            aria-selected={tab.id === activeTab}
                            onClick={() => setActiveTab(tab.id)}
                        >
                            <i className={tab.icon}></i> {t(tab.text)}
                            <span>{toDigits(getOffersOfTab(tab.id).length)}</span>
                        </button>
                    ))}
                </div>

                <div className="season-grid">
                    {shownOffers.map((item, index) => (
                        <OfferCard
                            key={item.offer.id}
                            item={item}
                            order={index}
                            isReminded={reminders.includes(item.offer.id)}
                            onReminderClick={() => onReminderClick(item.offer.id)}
                            onTimeOver={onTimeOver}
                            showToast={showToast}
                        />
                    ))}
                    {shownOffers.length === 0 && <p className="season-empty">{t(offersPage.nothingFound)}</p>}
                </div>
            </Container>
        </Section>
    );
}
