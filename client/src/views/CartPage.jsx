'use client';

import { useLanguage } from '../context/LanguageContext';
import { useCart } from '../context/CartContext';
import { cartPage } from '../content/sections';
import { usePageTitle } from '../hooks/usePageTitle';
import Button from '../components/Button/Button';
import Container from '../components/Container/Container';
import EmptyMessage from '../components/EmptyMessage/EmptyMessage';
import PageTitle from '../components/PageTitle/PageTitle';
import Section from '../components/Section/Section';
import SmartLink from '../components/SmartLink/SmartLink';
import CartItem from '../sections/orders/CartItem/CartItem';
import OrderSummary from '../sections/orders/OrderSummary/OrderSummary';

export default function CartPage() {
    const { t } = useLanguage();
    const { items } = useCart();
    usePageTitle(cartPage.pageTitle);

    return (
        <Section background="light">
            <Container>
                <PageTitle title={t(cartPage.title)} highlight={t(cartPage.titleHighlight)} />
                {items.length > 0 ? <FullCart items={items} /> : <EmptyCart />}
            </Container>
        </Section>
    );
}

function FullCart({ items }) {
    const { t } = useLanguage();

    return (
        <div className="order-layout">
            <ul className="order-box">
                {items.map((item) => (
                    <CartItem key={item.course.id} item={item} />
                ))}
            </ul>

            <OrderSummary items={items}>
                <Button link="/checkout" color="red" icon="fa-solid fa-arrow-right">
                    {t(cartPage.checkoutButton)}
                </Button>
                <SmartLink link="/courses" className="order-more">
                    {t(cartPage.moreCourses)}
                </SmartLink>
            </OrderSummary>
        </div>
    );
}

/* The checkout shows it too */
export function EmptyCart() {
    const { t } = useLanguage();

    return (
        <EmptyMessage icon="fa-solid fa-cart-shopping" title={t(cartPage.empty)} text={t(cartPage.emptyText)}>
            <Button link="/courses">{t(cartPage.coursesButton)}</Button>
        </EmptyMessage>
    );
}
