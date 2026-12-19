import { useLanguage } from '../../../context/LanguageContext';
import { offersPage } from '../../../content/offersPage';
import Button from '../../../components/Button/Button';

export default function ReminderButton({ color, isOn, onClick }) {
    const { t } = useLanguage();

    return (
        <Button
            color={color}
            className={isOn ? 'reminder-button active' : 'reminder-button'}
            iconFirst={isOn ? 'fa-solid fa-bell' : 'fa-regular fa-bell'}
            onClick={onClick}
        >
            {t(isOn ? offersPage.reminded : offersPage.remind)}
        </Button>
    );
}
