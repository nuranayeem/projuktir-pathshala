import { useState } from 'react';
import { useLanguage } from '../../../context/LanguageContext';
import { winterOffer } from '../../../content/home/winterOffer';
import Section from '../../../components/Section/Section';
import Container from '../../../components/Container/Container';
import Columns from '../../../components/Columns/Columns';
import TickList from '../../../components/TickList/TickList';
import Button from '../../../components/Button/Button';
import Toast from '../../../components/Toast/Toast';
import './WinterOffer.css';

export default function WinterOffer() {
    const { t } = useLanguage();
    const [isCopied, setIsCopied] = useState(false);

    function copyCoupon() {
        navigator.clipboard?.writeText(winterOffer.couponCode).catch(() => {});
        setIsCopied(true);
        setTimeout(() => setIsCopied(false), 2000);
    }

    return (
        <Section id="offer">
            <Container>
                <div className="offer-box">
                    <div className="offer-heading">
                        <span className="offer-label">{t(winterOffer.label)}</span>
                        <h2 className="offer-title">
                            {t(winterOffer.title)} <span>{t(winterOffer.titleHighlight)}</span>
                        </h2>
                        <p>{t(winterOffer.text)}</p>
                    </div>

                    <Columns count={2}>
                        {winterOffer.cards.map((card, index) => (
                            <div key={index} className="offer-card">
                                <span className={`offer-tag ${card.tagColor}`}>{t(card.tag)}</span>
                                <h3>{t(card.title)}</h3>
                                <p>{t(card.text)}</p>

                                <TickList>
                                    {card.points.map((point, pointIndex) => (
                                        <li key={pointIndex}>
                                            {point.bold && <b>{point.bold}</b>} {t(point.text)}
                                        </li>
                                    ))}
                                </TickList>
                            </div>
                        ))}
                    </Columns>

                    <div className="offer-coupon-row">
                        <span>{t(winterOffer.couponText)}</span>
                        <button type="button" className="offer-coupon" onClick={copyCoupon}>
                            <b>{winterOffer.couponCode}</b> <i className="fa-regular fa-copy"></i>
                        </button>
                        <Button link={winterOffer.button.link} color="red" icon="fa-solid fa-arrow-right">
                            {t(winterOffer.button.text)}
                        </Button>
                    </div>
                </div>
            </Container>

            <Toast message={t(winterOffer.copiedMessage)} isVisible={isCopied} />
        </Section>
    );
}
