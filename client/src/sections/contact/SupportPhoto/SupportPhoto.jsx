import { useLanguage } from '../../../context/LanguageContext';
import { supportPhoto } from '../../../content/contactPage';
import './SupportPhoto.css';

export default function SupportPhoto() {
    const { t } = useLanguage();

    return (
        <div className="support-photo">
            <img src={supportPhoto.image} alt={t(supportPhoto.imageText)} />
            <div className="support-photo-tag">
                <i className="fa-solid fa-headset"></i>
                <span>
                    <b>{t(supportPhoto.title)}</b>
                    <small>{t(supportPhoto.text)}</small>
                </span>
            </div>
        </div>
    );
}
