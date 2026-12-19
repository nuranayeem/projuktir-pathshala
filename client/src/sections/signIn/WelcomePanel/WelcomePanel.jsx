import { useLanguage } from '../../../context/LanguageContext';
import { welcomePanel } from '../../../content/signInPage';
import './WelcomePanel.css';

export default function WelcomePanel() {
    const { t } = useLanguage();

    return (
        <aside className="welcome">
            <span className="welcome-label">
                <i className="fa-solid fa-graduation-cap"></i> {t(welcomePanel.label)}
            </span>
            <h2>
                {t(welcomePanel.title)}
                <br />
                <span>{t(welcomePanel.titleHighlight)}</span>
            </h2>
            <p className="welcome-text">{t(welcomePanel.text)}</p>

            <ul className="welcome-points">
                {welcomePanel.points.map((point) => (
                    <li key={point.icon}>
                        <span>
                            <i className={point.icon}></i>
                        </span>
                        <div>
                            <b>{t(point.title)}</b>
                            <small>{t(point.text)}</small>
                        </div>
                    </li>
                ))}
            </ul>

            <div className="welcome-rating">
                <div className="welcome-photos">
                    {welcomePanel.photos.map((photo) => (
                        <img key={photo} src={photo} alt="" />
                    ))}
                </div>
                <div>
                    <div className="welcome-stars">
                        {[1, 2, 3, 4, 5].map((star) => (
                            <i key={star} className="fa-solid fa-star"></i>
                        ))}
                        <b>{t(welcomePanel.rating)}</b>
                    </div>
                    <small>{t(welcomePanel.ratingText)}</small>
                </div>
            </div>
        </aside>
    );
}
