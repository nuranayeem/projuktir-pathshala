import { useState } from 'react';
import { useLanguage } from '../../../context/LanguageContext';
import { loginForm as text, signedIn, signInPage } from '../../../content/signInPage';
import { useForm } from '../../../hooks/useForm';
import { readAccount } from '../../../utils/account';
import { isEmail, isPhoneNumber, toEnglishDigits } from '../../../utils/validation';
import Button from '../../../blocks/Button/Button';
import FormField from '../../../blocks/FormField/FormField';
import Checkbox from '../../../blocks/FormField/Checkbox';
import SocialLogin from './SocialLogin';
import './forms.css';

const errors = signInPage.errors;

const rules = {
    login: (value) => {
        if (!value.trim()) return errors.empty;
        return isEmail(value) || isPhoneNumber(value) ? null : errors.emailOrPhone;
    },
    password: (value) => {
        if (!value) return errors.empty;
        return value.length >= 6 ? null : errors.shortPassword;
    },
};

/* Last 10 digits, so 01733… and +8801733… are the same number */
function getShortNumber(phone) {
    return toEnglishDigits(phone).replace(/\D/g, '').slice(-10);
}

/* nur.nayeem@example.com gives "Nur Nayeem" */
function getNameFromEmail(email) {
    const words = email.split('@')[0].split(/[._-]+/);
    return words.map((word) => word.charAt(0).toUpperCase() + word.slice(1)).join(' ');
}

/* The account of this browser when the email or the phone is the same, otherwise a new user */
function findUser(login, defaultName) {
    const account = readAccount();

    if (isEmail(login)) {
        const isSame = account?.email.toLowerCase() === login.toLowerCase();
        return isSame ? account : { name: getNameFromEmail(login), email: login, phone: '', role: 'student' };
    }

    const isSame = account && getShortNumber(account.phone) === getShortNumber(login);
    return isSame ? account : { name: defaultName, email: '', phone: login, role: 'student' };
}

export default function LoginForm({ onLogIn, onModeChange, onWrong, onSocialClick }) {
    const { t } = useLanguage();
    const [isRemembered, setIsRemembered] = useState(true);
    const form = useForm({ login: '', password: '' }, rules);

    function logIn(values) {
        onLogIn(findUser(values.login.trim(), t(signedIn.defaultName)), isRemembered);
    }

    return (
        <form className="account-form" onSubmit={form.handleSubmit(logIn, onWrong)} noValidate>
            <h1>{t(text.title)}</h1>
            <p className="account-form-text">{t(text.text)}</p>
            <SocialLogin onClick={onSocialClick} />

            <FormField
                label={t(text.emailOrPhone)}
                icon="fa-regular fa-envelope"
                placeholder={t(text.emailOrPhonePlaceholder)}
                autoComplete="username"
                {...form.field('login')}
            />
            <FormField
                label={t(text.password)}
                icon="fa-solid fa-lock"
                type="password"
                placeholder={t(text.passwordPlaceholder)}
                autoComplete="current-password"
                {...form.field('password')}
            />

            <div className="login-options">
                <Checkbox isChecked={isRemembered} onChange={setIsRemembered}>
                    {t(text.remember)}
                </Checkbox>
                <button type="button" className="forgot-link" onClick={() => onModeChange('forgot')}>
                    {t(text.forgotPassword)}
                </button>
            </div>

            <Button type="submit" className="form-submit" icon="fa-solid fa-arrow-right">
                {t(text.button)}
            </Button>
            <p className="form-switch">
                {t(text.noAccount)}{' '}
                <button type="button" onClick={() => onModeChange('signup')}>
                    {t(text.openAccount)}
                </button>
            </p>
        </form>
    );
}
