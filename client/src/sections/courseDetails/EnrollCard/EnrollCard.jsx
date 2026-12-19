import { useEffect, useRef, useState } from 'react';
import { useLanguage } from '../../../context/LanguageContext';
import { batches, enrollCard, pageText } from '../../../content/courseDetails/pageText';
import { getDiscount, isSelfPaced } from '../../../utils/courses';
import { isInWishlist, toggleWishlist } from '../../../utils/wishlist';
import Button from '../../../components/Button/Button';
import OfferTimer from './OfferTimer';
import './EnrollCard.css';

const SPACE_ON_TOP = 92; // below the fixed header
const SPACE_BELOW = 16;

/* White card with the price. It stays on the screen while the page scrolls.

   prices  { price, oldPrice } of the chosen batch
   batch   the chosen batch, online or offline */
export default function EnrollCard({ course, prices, batch, onBatchChange, onEnroll, showToast }) {
    const { t, formatNumber } = useLanguage();
    const cardRef = useRef(null);
    const [top, setTop] = useState(SPACE_ON_TOP);
    const [isSaved, setIsSaved] = useState(isInWishlist(course.id));

    const isFree = course.price === 0;
    const discount = getDiscount(prices);

    // On a short screen the card scrolls until its bottom is visible, then it stays
    useEffect(() => {
        function fitCard() {
            const topForBottom = window.innerHeight - cardRef.current.offsetHeight - SPACE_BELOW;
            setTop(Math.min(SPACE_ON_TOP, topForBottom));
        }

        fitCard();
        window.addEventListener('resize', fitCard);
        return () => window.removeEventListener('resize', fitCard);
    });

    function handleWishlistClick() {
        toggleWishlist(course.id);
        setIsSaved(!isSaved);
        showToast(t(isSaved ? pageText.wishlistRemoved : pageText.wishlistAdded));
    }

    async function shareCourse() {
        if (navigator.share) {
            try {
                await navigator.share({ title: course.title, url: window.location.href });
                return;
            } catch {
                // the visitor closed the share window: copy the link instead
            }
        }
        navigator.clipboard?.writeText(window.location.href).catch(() => {});
        showToast(t(pageText.linkCopied));
    }

    return (
        <div ref={cardRef} className="enroll-card" style={{ top }}>
            <div className="enroll-photo">
                <img src={course.image} alt={course.title} />
                {discount > 0 && (
                    <span className="course-discount">
                        {formatNumber(discount)}% {t(pageText.discount)}
                    </span>
                )}
            </div>

            <div className="enroll-body">
                <div className="enroll-price">
                    {isFree ? (
                        <b className="free">{t(pageText.free)}</b>
                    ) : (
                        <b>৳{formatNumber(prices.price)}</b>
                    )}
                    {discount > 0 && (
                        <>
                            <del>৳{formatNumber(prices.oldPrice)}</del>
                            <span className="enroll-save">
                                {t(enrollCard.save)} ৳{formatNumber(prices.oldPrice - prices.price)}
                            </span>
                        </>
                    )}
                </div>

                {!isFree && <OfferTimer />}

                {!isSelfPaced(course) && (
                    <>
                        <p className="enroll-label">{t(enrollCard.chooseBatch)}</p>
                        <div className="enroll-batches">
                            {batches.list.map((item) => (
                                <button
                                    key={item.id}
                                    type="button"
                                    className={item.id === batch.id ? 'active' : ''}
                                    onClick={() => onBatchChange(item)}
                                >
                                    <b>{t(item.name)}</b>
                                    <small>{t(item.startDate)}</small>
                                </button>
                            ))}
                        </div>
                    </>
                )}

                <div className="enroll-buttons">
                    <Button color="red" iconFirst="fa-solid fa-bolt" onClick={onEnroll}>
                        {t(isFree ? pageText.enrollFree : pageText.enroll)}
                    </Button>
                    <div className="enroll-buttons-row">
                        <Button
                            color="outline"
                            className={isSaved ? 'active' : ''}
                            iconFirst={isSaved ? 'fa-solid fa-heart' : 'fa-regular fa-heart'}
                            onClick={handleWishlistClick}
                        >
                            {t(enrollCard.wishlist)}
                        </Button>
                        <Button color="outline" iconFirst="fa-solid fa-share-nodes" onClick={shareCourse}>
                            {t(enrollCard.share)}
                        </Button>
                    </div>
                </div>

                <div className="enroll-includes">
                    <p className="enroll-label">{t(enrollCard.includesTitle)}</p>
                    <ul>
                        <li>
                            <i className="fa-solid fa-video"></i>
                            {formatNumber(course.classes) + t(enrollCard.includedClasses)}
                        </li>
                        <li>
                            <i className="fa-regular fa-calendar"></i>
                            {formatNumber(course.months) + t(enrollCard.includedMonths)}
                        </li>
                        {enrollCard.includes.map((item) => (
                            <li key={item.icon}>
                                <i className={item.icon}></i>
                                {t(item.text)}
                            </li>
                        ))}
                    </ul>
                </div>

                <div className="enroll-call">
                    <i className="fa-solid fa-phone"></i>
                    <div>
                        <small>{t(enrollCard.callText)}</small>
                        <a href={enrollCard.phone.link}>{t(enrollCard.phone.number)}</a>
                    </div>
                </div>
            </div>
        </div>
    );
}
