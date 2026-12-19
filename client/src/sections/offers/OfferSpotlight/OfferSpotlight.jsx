import { useLanguage } from '../../../context/LanguageContext';
import { offersPage } from '../../../content/offersPage';
import { getPeriodText } from '../../../utils/dates';
import Section from '../../../components/Section/Section';
import Container from '../../../components/Container/Container';
import TickList from '../../../components/TickList/TickList';
import Button from '../../../components/Button/Button';
import StatusTag from '../parts/StatusTag';
import CouponButton from '../parts/CouponButton';
import ReminderButton from '../parts/ReminderButton';
import TimeLeft from '../parts/TimeLeft';
import '../parts/parts.css';
import './OfferSpotlight.css';

/* Big box with the offer that is running now, or the next one */
export default function OfferSpotlight({ item, isReminded, onReminderClick, onTimeOver, showToast }) {
    const { t, toDigits } = useLanguage();
    const { offer, status, start, end } = item;
    const isLive = status === 'live';
    const colors = { '--color-1': offer.colors[0], '--color-2': offer.colors[1] };

    return (
        <Section>
            <Container>
                <div className="spotlight" style={colors}>
                    {/* Left: text */}
                    <div>
                        <div className="spotlight-top">
                            <StatusTag status={status} text={isLive ? null : offersPage.nextOffer} />
                            <span>
                                <i className="fa-regular fa-calendar"></i> {t(getPeriodText(start, end))}
                            </span>
                        </div>

                        <h2>{t(offer.name)}</h2>
                        <p className="season-text">{t(offer.text)}</p>
                        <TickList>
                            {offer.points.map((point, index) => (
                                <li key={index}>{t(point)}</li>
                            ))}
                        </TickList>

                        <div className="spotlight-buttons">
                            {isLive ? (
                                <>
                                    <CouponButton code={offer.coupon} showToast={showToast} />
                                    <Button link="/courses" color="white" icon="fa-solid fa-arrow-right">
                                        {t(offersPage.enroll)}
                                    </Button>
                                </>
                            ) : (
                                <ReminderButton color="white" isOn={isReminded} onClick={onReminderClick} />
                            )}
                        </div>
                    </div>

                    {/* Middle: photo */}
                    <div className="spotlight-photo">
                        <img
                            src={offer.photo}
                            alt={t(offer.name)}
                            style={{ objectPosition: offer.photoPosition }}
                        />
                    </div>

                    {/* Right: discount and time left */}
                    <div className="spotlight-discount">
                        <div>
                            <div className="spotlight-number">
                                {toDigits(offer.discount)}
                                <sup>%</sup>
                            </div>
                            <div className="spotlight-label">
                                {t(offer.isUpTo ? offersPage.discountUpTo : offersPage.discount)}
                            </div>
                        </div>
                        <div className="spotlight-timer-title">
                            {t(isLive ? offersPage.endsIn : offersPage.startsIn)}
                        </div>
                        <div className="spotlight-timer">
                            <TimeLeft date={isLive ? end : start} onTimeOver={onTimeOver} />
                        </div>
                    </div>
                </div>
            </Container>
        </Section>
    );
}
