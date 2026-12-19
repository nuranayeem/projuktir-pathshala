import { useLanguage } from '../../../context/LanguageContext';
import { paymentMethods } from '../../../content/shared/paymentMethods';
import Section from '../../../components/Section/Section';
import Container from '../../../components/Container/Container';
import SectionTitle from '../../../components/SectionTitle/SectionTitle';
import './PaymentMethods.css';

export default function PaymentMethods({ background = 'white' }) {
    const { t } = useLanguage();

    return (
        <Section background={background} id="payment">
            <Container>
                <SectionTitle title={t(paymentMethods.title)} text={t(paymentMethods.text)} />

                <ul className="payment-logos">
                    {paymentMethods.logos.map((logo) => (
                        <li key={logo.name} className="payment-logo" title={logo.name}>
                            <img src={logo.image} alt={logo.name} loading="lazy" />
                        </li>
                    ))}
                </ul>
            </Container>
        </Section>
    );
}
