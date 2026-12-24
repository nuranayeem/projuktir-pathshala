import { useLanguage } from '../../../context/LanguageContext';
import { dashboardPage } from '../../../content/sections';
import Button from '../../../components/Button/Button';
import './TeacherStatus.css';

/* A teacher who is not approved: waiting, or not accepted */
export default function TeacherStatus({ answer }) {
    const { t } = useLanguage();
    const { waiting, rejected } = dashboardPage;

    if (answer.status === 'rejected') {
        return (
            <div className="teacher-status">
                <i className="fa-solid fa-circle-xmark"></i>
                <h1>{t(rejected.title)}</h1>
                {answer.reason && <p className="teacher-reason">{answer.reason}</p>}
                <p>{t(rejected.text)}</p>
                <Button link="/contact">{t(rejected.button)}</Button>
            </div>
        );
    }

    return (
        <div className="teacher-status">
            <h1>{t(waiting.title)}</h1>
            <p>{t(waiting.text)}</p>
            <ol className="teacher-steps">
                {waiting.steps.map((step, index) => (
                    <li key={index} className={['done', 'now', ''][index]} aria-current={index === 1 ? 'step' : undefined}>
                        <span>{index === 0 && <i className="fa-solid fa-check"></i>}</span>
                        {t(step)}
                    </li>
                ))}
            </ol>
        </div>
    );
}
