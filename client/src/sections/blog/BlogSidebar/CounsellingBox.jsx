import { useLanguage } from '../../../context/LanguageContext';
import { counselling } from '../../../content/blog/pageText';
import Button from '../../../components/Button/Button';
import './CounsellingBox.css';

export default function CounsellingBox() {
    const { t } = useLanguage();

    return (
        <div className="counselling-box">
            <span className="counselling-label">
                <span className="counselling-dot"></span> {t(counselling.label)}
            </span>

            <div className="counselling-photos">
                {counselling.photos.map((photo) => (
                    <img key={photo} src={photo} alt="" />
                ))}
                <span>
                    <i className="fa-solid fa-headset"></i>
                </span>
            </div>

            <h4>{t(counselling.title)}</h4>
            <p>{t(counselling.text)}</p>

            <div className="counselling-box-buttons">
                <Button link={counselling.call.link} color="red" iconFirst="fa-solid fa-phone">
                    {t(counselling.call.text)}
                </Button>
                <Button
                    link={counselling.whatsapp.link}
                    color="white"
                    className="counselling-whatsapp"
                    iconFirst="fa-brands fa-whatsapp"
                >
                    {t(counselling.whatsapp.text)}
                </Button>
            </div>
            <small className="counselling-hours">
                <i className="fa-regular fa-clock"></i> {t(counselling.hours)}
            </small>

            <div className="counselling-numbers">
                {counselling.numbers.map((item) => (
                    <span key={item.number.en}>
                        <b>{t(item.number)}</b>
                        {t(item.text)}
                    </span>
                ))}
            </div>
        </div>
    );
}
