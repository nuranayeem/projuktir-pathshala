'use client';

import { useState } from 'react';
import { useBrowserState, useNow } from '../context/BrowserContext';
import { useLanguage } from '../context/LanguageContext';
import { offersPage } from '../content/sections';
import { getDescription, isShown } from '../utils/places';
import { usePageTitle } from '../hooks/usePageTitle';
import { useToast } from '../hooks/useToast';
import { getCurrentOffers } from '../utils/offers';
import { readReminders, saveReminders } from '../utils/reminders';
import OfferSpotlight from '../sections/offers/OfferSpotlight/OfferSpotlight';
import OfferList from '../sections/offers/OfferList/OfferList';
import OfferCourses from '../sections/offers/OfferCourses/OfferCourses';
import Partners from '../sections/shared/Partners/Partners';
import SisterConcerns from '../sections/shared/SisterConcerns/SisterConcerns';
import PaymentMethods from '../sections/shared/PaymentMethods/PaymentMethods';

export default function OffersPage() {
    const { t } = useLanguage();
    const startTime = useNow();
    const [now, setNow] = useState(() => new Date(startTime));
    const [reminders, setReminders] = useBrowserState(readReminders);
    const [toast, showToast] = useToast();
    usePageTitle(offersPage.pageTitle, getDescription('offers'));

    const offers = getCurrentOffers(now);
    const firstOffer = offers.find((item) => item.status !== 'ended'); // the running one or the next one

    // An offer started or ended while the page was open: make the list again
    function updateOffers() {
        setNow(new Date());
    }

    function toggleReminder(offerId) {
        const isOn = reminders.includes(offerId);
        const newReminders = isOn ? reminders.filter((id) => id !== offerId) : [...reminders, offerId];

        setReminders(newReminders);
        saveReminders(newReminders);
        showToast(t(isOn ? offersPage.reminderOff : offersPage.reminderOn));
    }

    return (
        <>
            {firstOffer && (
                <OfferSpotlight
                    item={firstOffer}
                    isReminded={reminders.includes(firstOffer.offer.id)}
                    onReminderClick={() => toggleReminder(firstOffer.offer.id)}
                    onTimeOver={updateOffers}
                    showToast={showToast}
                />
            )}
            <OfferList
                offers={offers}
                reminders={reminders}
                onReminderClick={toggleReminder}
                onTimeOver={updateOffers}
                showToast={showToast}
            />
            <OfferCourses showToast={showToast} />

            {isShown('offers.partners') && <Partners background="light" />}
            {isShown('offers.sisterConcerns') && <SisterConcerns background="white" />}
            {isShown('offers.paymentMethods') && <PaymentMethods background="light" />}
            {toast}
        </>
    );
}
