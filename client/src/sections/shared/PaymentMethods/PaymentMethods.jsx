import { useLanguage } from '../../../context/LanguageContext';
import { paymentMethods } from '../../../content/shared/paymentMethods';
import Section from '../../../blocks/Section/Section';
import Container from '../../../blocks/Container/Container';
import SectionTitle from '../../../blocks/SectionTitle/SectionTitle';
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
