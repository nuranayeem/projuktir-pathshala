import { useLanguage } from '../../../context/LanguageContext';
import { offersPage } from '../../../content/offersPage';
import { getPeriodText } from '../../../utils/dates';
import TickList from '../../../components/TickList/TickList';
import Button from '../../../components/Button/Button';
import StatusTag from '../parts/StatusTag';
import CouponButton from '../parts/CouponButton';
import ReminderButton from '../parts/ReminderButton';
import TimeLeft from '../parts/TimeLeft';

export default function OfferCard({ item, order, isReminded, onReminderClick, onTimeOver, showToast }) {
    const { t, toDigits } = useLanguage();
    const { offer, status, start, end } = item;

    const style = {
        '--color-1': offer.colors[0],
        '--color-2': offer.colors[1],
        animationDelay: `${(order % 6) * 60}ms`, // the cards appear one after another
    };

    return (
        <article className={`season-card ${status}`} style={style}>
            <div className="season-photo">
                <img
                    className="season-photo-image"
                    src={offer.photo}
                    alt=""
                    loading="lazy"
                    style={{ objectPosition: offer.photoPosition }}
                />
                <div className="season-photo-top">
                    <StatusTag status={status} />
                    <div className="season-discount">
                        <b>
                            {toDigits(offer.discount)}
                            <sup>%</sup>
                        </b>
                        <small>{t(offer.isUpTo ? offersPage.discountUpTo : offersPage.discount)}</small>
                    </div>
                </div>
                <span className="season-date">
                    <i className="fa-regular fa-calendar"></i> {t(getPeriodText(start, end))}
                </span>
            </div>

            <div className="season-body">
                <h3>{t(offer.name)}</h3>
                <p className="season-text">{t(offer.text)}</p>
                <TickList>
                    {offer.points.map((point, index) => (
                        <li key={index}>{t(point)}</li>
                    ))}
                </TickList>

                {status !== 'ended' && (
                    <div className="season-timer">
                        <span className="season-timer-label">
                            {t(status === 'live' ? offersPage.endsIn : offersPage.startsIn)}
                        </span>
                        <TimeLeft date={status === 'live' ? end : start} onTimeOver={onTimeOver} />
                    </div>
                )}

                <div className="season-bottom">
                    {status === 'live' && (
                        <>
                            <CouponButton code={offer.coupon} showToast={showToast} />
                            <Button link="/courses" color="red" icon="fa-solid fa-arrow-right">
                                {t(offersPage.enroll)}
                            </Button>
                        </>
                    )}

                    {status === 'soon' && (
                        <>
                            <span className="season-note">
                                <i className="fa-solid fa-lock"></i> {t(offersPage.couponSoon)}
                            </span>
                            <ReminderButton color="soft" isOn={isReminded} onClick={onReminderClick} />
                        </>
                    )}

                    {status === 'ended' && (
                        <>
                            <span className="season-note">
                                <i className="fa-solid fa-ban"></i> {t(offersPage.couponExpired)}
                            </span>
                            <span className="season-note">
                                <i className="fa-solid fa-rotate"></i> {t(offersPage.comesAgain)}
                            </span>
                        </>
                    )}
                </div>
            </div>
        </article>
    );
}
