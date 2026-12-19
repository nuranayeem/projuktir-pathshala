'use client';

import { useState } from 'react';
import { useNavigate } from '../router/router';
import { useLanguage } from '../context/LanguageContext';
import { useAccount } from '../context/AccountContext';
import { useCart } from '../context/CartContext';
import { cartPage, checkoutPage } from '../content/sections';
import { whenFilled } from '../content/siteData';
import { useForm } from '../hooks/useForm';
import { usePageTitle } from '../hooks/usePageTitle';
import { callApi } from '../services/api';
import { getModes } from '../utils/courses';
import { isPhoneNumber } from '../utils/validation';
import Button from '../components/Button/Button';
import Container from '../components/Container/Container';
import FormField from '../components/FormField/FormField';
import FormRow from '../components/FormField/FormRow';
import PageTitle from '../components/PageTitle/PageTitle';
import Section from '../components/Section/Section';
import SmartLink from '../components/SmartLink/SmartLink';
import CouponField from '../sections/orders/CouponField/CouponField';
import OrderSummary from '../sections/orders/OrderSummary/OrderSummary';
import PaymentSteps from '../sections/orders/PaymentSteps/PaymentSteps';
import { EmptyCart } from './CartPage';
import './CheckoutPage.css';

let errors; // the texts of the mistakes
whenFilled(() => (errors = checkoutPage.errors));

const checkPhone = (value) => (isPhoneNumber(value) ? null : errors.phone);

const studentRules = {
    name: (value) => (value.trim().length >= 2 ? null : errors.name),
    phone: checkPhone,
};
const paymentRules = {
    sender: checkPhone,
    transactionId: (value) => (/^[a-z0-9]{6,20}$/i.test(value.trim()) ? null : errors.transactionId),
};

/* Only for signed in students, see app/checkout/page.jsx */
export default function CheckoutPage() {
    const { t } = useLanguage();
    const { items } = useCart();
    usePageTitle(checkoutPage.pageTitle);

    return (
        <Section background="light">
            <Container>
                <PageTitle title={t(checkoutPage.title)} />
                {items.length > 0 ? <Checkout items={items} /> : <EmptyCart />}
            </Container>
        </Section>
    );
}

function Checkout({ items }) {
    const { t } = useLanguage();
    const { user } = useAccount();
    const { cart, emptyCart } = useCart();
    const navigate = useNavigate();
    const [method, setMethod] = useState(checkoutPage.paymentMethods[0]);
    const [coupon, setCoupon] = useState(null); // { code, discount }
    const [message, setMessage] = useState(null); // why the server said no

    const total = items.reduce((sum, { price }) => sum + price, 0) - (coupon?.discount || 0);
    const isFree = total === 0;
    const form = useForm(
        { name: user.name, phone: user.phone, sender: '', transactionId: '' },
        isFree ? studentRules : { ...studentRules, ...paymentRules }
    );

    async function sendOrder(values) {
        setMessage(null);
        const { order } = await callApi('POST', '/orders', {
            ...values,
            method: method.id,
            items: cart,
            coupon: coupon?.code,
            total,
        });
        navigate('/orders', { state: { newOrder: order.number }, replace: true });
        emptyCart();
    }

    return (
        <form
            className="order-layout"
            onSubmit={form.handleSubmit(sendOrder, (error) => setMessage(error?.text))}
            noValidate
        >
            <div>
                <div className="order-box">
                    <h2>{t(checkoutPage.studentTitle)}</h2>
                    <FormRow>
                        <FormField
                            label={t(checkoutPage.name)}
                            icon="fa-regular fa-user"
                            autoComplete="name"
                            required
                            {...form.field('name')}
                        />
                        <FormField
                            label={t(checkoutPage.phone)}
                            icon="fa-solid fa-mobile-screen"
                            type="tel"
                            autoComplete="tel"
                            required
                            {...form.field('phone')}
                        />
                    </FormRow>
                </div>

                {!isFree && (
                    <div className="order-box">
                        <h2>{t(checkoutPage.paymentTitle)}</h2>
                        <PaymentSteps method={method} onChange={setMethod} total={total} />
                        <FormRow>
                            <FormField
                                label={t(checkoutPage.sender)}
                                icon="fa-solid fa-mobile-screen"
                                type="tel"
                                placeholder="01XXXXXXXXX"
                                required
                                {...form.field('sender')}
                            />
                            <FormField
                                label={t(checkoutPage.transactionId)}
                                icon="fa-solid fa-receipt"
                                autoComplete="off"
                                required
                                {...form.field('transactionId')}
                            />
                        </FormRow>
                    </div>
                )}
            </div>

            <OrderSummary
                items={items}
                coupon={coupon}
                list={
                    <ul className="checkout-items">
                        {items.map((item) => (
                            <CheckoutItem key={item.course.id} item={item} />
                        ))}
                    </ul>
                }
            >
                <CouponField cart={cart} coupon={coupon} onChange={setCoupon} />

                {message && (
                    <p className="checkout-error" role="alert">
                        {t(message)}
                    </p>
                )}
                <Button type="submit" color="red" iconFirst="fa-solid fa-lock">
                    {t(checkoutPage.orderButton)}
                </Button>

                <p className="checkout-terms">
                    {t(checkoutPage.terms)}{' '}
                    {checkoutPage.termsLinks.map((item, index) => (
                        <span key={item.link}>
                            {index > 0 && ', '}
                            <SmartLink link={item.link}>{t(item.text)}</SmartLink>
                        </span>
                    ))}
                </p>
            </OrderSummary>
        </form>
    );
}

function CheckoutItem({ item }) {
    const { t, formatNumber } = useLanguage();
    const { course, mode, price } = item;
    const { name } = getModes(course).find(({ id }) => id === mode);

    return (
        <li>
            <span>
                {course.title}
                <small>{t(name)}</small>
            </span>
            <b>{price === 0 ? t(cartPage.free) : `৳${formatNumber(price)}`}</b>
        </li>
    );
}
