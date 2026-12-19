import { useLanguage } from '../../../context/LanguageContext';
import { signUpForm } from '../../../content/signInPage';
import './RoleChoice.css';

export default function RoleChoice({ role, onChange }) {
    const { t } = useLanguage();

    return (
        <>
            <p className="role-question">{t(signUpForm.roleQuestion)}</p>
            <div className="role-choice" role="radiogroup" aria-label={t(signUpForm.roleQuestion)}>
                {signUpForm.roles.map((item) => (
                    <label key={item.id} className={`role ${item.id}`}>
                        <input
                            type="radio"
                            name="role"
                            checked={item.id === role}
                            onChange={() => onChange(item.id)}
                        />
                        <span className="role-icon">
                            <i className={item.icon}></i>
                        </span>
                        <span className="role-text">
                            <b>{t(item.title)}</b>
                            <small>{t(item.text)}</small>
                        </span>
                        <i className="fa-solid fa-circle-check role-tick"></i>
                    </label>
                ))}
            </div>
        </>
    );
}
