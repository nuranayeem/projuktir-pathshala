import { useLanguage } from '../../../context/LanguageContext';
import { signUpForm } from '../../../content/signInPage';
import './PasswordStrength.css';

/* 1 = weak, 4 = strong. One point for every rule the password follows. */
function getLevel(password) {
    const points = [
        password.length >= 6,
        password.length >= 10,
        /[a-z]/.test(password) && /[A-Z]/.test(password),
        /\d/.test(password) && /[^A-Za-z0-9]/.test(password),
    ].filter(Boolean).length;

    return Math.max(1, points);
}

export default function PasswordStrength({ password }) {
    const { t } = useLanguage();
    if (!password) return null;

    const level = getLevel(password);

    return (
        <div className={`password-strength level-${level}`}>
            <i></i>
            <i></i>
            <i></i>
            <i></i>
            <span>{t(signUpForm.passwordStrength[level - 1])}</span>
        </div>
    );
}
