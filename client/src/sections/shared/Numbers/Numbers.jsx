import { useLanguage } from '../../../context/LanguageContext';
import { useCountUp } from '../../../hooks/useCountUp';
import { useInView } from '../../../hooks/useInView';
import { numbers } from '../../../content/shared/numbers';
import Section from '../../../components/Section/Section';
import Container from '../../../components/Container/Container';
import Reveal from '../../../components/Reveal/Reveal';
import './Numbers.css';

export default function Numbers({ background = 'light' }) {
    const { t } = useLanguage();

    return (
        <Section background={background}>
            <Container>
                <ul className="number-cards">
                    {numbers.map((item, index) => (
                        <Reveal key={index} tag="li" className={`number-card ${item.color}`} order={index}>
                            <span className="number-icon">
                                <i className={item.icon}></i>
                            </span>
                            <CountingNumber number={item.number} suffix={t(item.suffix)} />
                            <span>{t(item.text)}</span>
                        </Reveal>
                    ))}
                </ul>
            </Container>
        </Section>
    );
}

/* Counts up from 0 when it is scrolled into view */
function CountingNumber({ number, suffix }) {
    const { toDigits, formatNumber } = useLanguage();
    const [ref, isInView] = useInView({ threshold: 0.4 });
    const value = useCountUp(number, isInView);

    const hasDecimal = !Number.isInteger(number); // for example 4.9
    const text = hasDecimal ? toDigits(value.toFixed(1)) : formatNumber(Math.round(value));

    return (
        <b ref={ref}>
            {text}
            {suffix}
        </b>
    );
}
