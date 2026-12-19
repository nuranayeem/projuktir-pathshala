import { useLanguage } from '../../../context/LanguageContext';
import { quickContact } from '../../../content/contactPage';
import SmartLink from '../../../components/SmartLink/SmartLink';
import './QuickContact.css';

/* Phone, WhatsApp, e-mail and address */
export default function QuickContact() {
    const { t } = useLanguage();

    return (
        <div className="quick-contact">
            <div className="quick-contact-top">
                <div>
                    <span className="quick-contact-label">
                        <span className="quick-contact-dot"></span> {t(quickContact.label)}
                    </span>
                    <h3>{t(quickContact.title)}</h3>
                </div>
                <SmartLink
                    link={quickContact.callLink}
                    className="quick-contact-call"
                    aria-label={t(quickContact.callText)}
                >
                    <i className="fa-solid fa-headset"></i>
                </SmartLink>
            </div>

            <div className="quick-contact-items">
                {quickContact.items.map((item) => (
                    <div key={item.link} className={`quick-contact-item ${item.color}`}>
                        <span className="quick-contact-icon">
                            <i className={item.icon}></i>
                        </span>
                        <div className="quick-contact-text">
                            <small>{t(item.title)}</small>
                            <SmartLink
                                link={item.link}
                                className={item.isLong ? 'quick-contact-value long' : 'quick-contact-value'}
                            >
                                {t(item.value)}
                            </SmartLink>
                            {item.text && <span className="quick-contact-note">{t(item.text)}</span>}
                            {item.morePhones && (
                                <span className="quick-contact-more">
                                    {item.morePhones.map((phone) => (
                                        <SmartLink key={phone.link} link={phone.link}>
                                            {t(phone.number)}
                                        </SmartLink>
                                    ))}
                                </span>
                            )}
                        </div>
                        <SmartLink link={item.link} className="quick-contact-go" aria-label={t(item.title)}>
                            <i className="fa-solid fa-arrow-right"></i>
                        </SmartLink>
                    </div>
                ))}
            </div>
        </div>
    );
}
