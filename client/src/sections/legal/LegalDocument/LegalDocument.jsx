import { useLanguage } from '../../../context/LanguageContext';
import { legalText } from '../../../content/legalPages';
import { getDateText } from '../../../utils/dates';
import SmartLink from '../../../components/SmartLink/SmartLink';
import './LegalDocument.css';

export default function LegalDocument({ page }) {
    const { t, toDigits } = useLanguage();

    return (
        <article className="legal-document">
            <p className="legal-updated">
                <i className="fa-regular fa-calendar"></i> {t(legalText.updated)}:{' '}
                {t(getDateText(legalText.updatedDate))}
            </p>
            <p className="legal-intro">{t(page.intro)}</p>

            {page.parts.map((part, index) => (
                <section key={index}>
                    <h2>
                        <span>{toDigits(index + 1)}</span>
                        {t(part.title)}
                    </h2>
                    {part.text && <p>{t(part.text)}</p>}
                    {part.points && (
                        <ul>
                            {part.points.map((point, pointIndex) => (
                                <li key={pointIndex}>{t(point)}</li>
                            ))}
                        </ul>
                    )}
                </section>
            ))}

            <div className="legal-contact">
                <b>{t(legalText.question)}</b>
                <SmartLink link={legalText.phone.link}>
                    <i className="fa-solid fa-phone"></i> {t(legalText.phone.text)}
                </SmartLink>
                <SmartLink link={legalText.email.link}>
                    <i className="fa-regular fa-envelope"></i> {legalText.email.text}
                </SmartLink>
            </div>
        </article>
    );
}
