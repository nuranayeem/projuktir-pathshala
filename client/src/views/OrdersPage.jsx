'use client';

import { useEffect, useState } from 'react';
import { useLocation } from '../router/router';
import { useLanguage } from '../context/LanguageContext';
import { cartPage, ordersPage } from '../content/sections';
import { usePageTitle } from '../hooks/usePageTitle';
import { callApi } from '../services/api';
import Button from '../components/Button/Button';
import Container from '../components/Container/Container';
import EmptyMessage from '../components/EmptyMessage/EmptyMessage';
import PageTitle from '../components/PageTitle/PageTitle';
import Section from '../components/Section/Section';
import OrderCard from '../sections/orders/OrderCard/OrderCard';
import './OrdersPage.css';

/* The courses the student bought. After the checkout it also says thank you.
   Only for signed in students, see app/orders/page.jsx */
export default function OrdersPage() {
    const { t } = useLanguage();
    const { state } = useLocation();
    const [orders, setOrders] = useState(null); // null: still loading
    const [error, setError] = useState(null);
    const newOrder = orders?.find(({ number }) => number === state?.newOrder);
    usePageTitle(ordersPage.pageTitle);

    useEffect(() => {
        callApi('GET', '/orders')
            .then((answer) => setOrders(answer.orders))
            .catch((error) => setError(error.text));
    }, []);

    return (
        <Section background="light" height="60vh">
            <Container>
                <PageTitle title={t(ordersPage.title)} highlight={t(ordersPage.titleHighlight)} />

                {newOrder && (
                    <div className="order-thanks" role="status">
                        <i className="fa-solid fa-circle-check"></i>
                        <div>
                            <h2>{t(ordersPage.thanks)}</h2>
                            <p>
                                {t(
                                    newOrder.status === 'confirmed'
                                        ? ordersPage.thanksConfirmed
                                        : ordersPage.thanksPending
                                )}
                            </p>
                        </div>
                    </div>
                )}

                {error && <EmptyMessage icon="fa-solid fa-plug-circle-xmark" title={t(error)} />}
                {orders?.length === 0 && (
                    <EmptyMessage
                        icon="fa-solid fa-book-open"
                        title={t(ordersPage.empty)}
                        text={t(ordersPage.emptyText)}
                    >
                        <Button link="/courses">{t(cartPage.coursesButton)}</Button>
                    </EmptyMessage>
                )}

                <div className="order-list">
                    {orders?.map((order) => (
                        <OrderCard key={order.number} order={order} />
                    ))}
                </div>
            </Container>
        </Section>
    );
}
