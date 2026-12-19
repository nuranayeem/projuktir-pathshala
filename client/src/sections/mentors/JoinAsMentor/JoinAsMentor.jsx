import { useLanguage } from '../../../context/LanguageContext';
import { joinAsMentor } from '../../../content/sections';
import Button from '../../../components/Button/Button';
import './JoinAsMentor.css';

export default function JoinAsMentor() {
    const { t } = useLanguage();

    return (
        <div className="join-mentor">
            <span className="join-mentor-icon">
                <i className="fa-solid fa-chalkboard-user"></i>
            </span>
            <div>
                <h2>{t(joinAsMentor.title)}</h2>
                <p>{t(joinAsMentor.text)}</p>
            </div>
            <Button link={joinAsMentor.button.link} icon="fa-solid fa-arrow-right">
                {t(joinAsMentor.button.text)}
            </Button>
        </div>
    );
}
