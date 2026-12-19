import { useState } from 'react';
import { useLanguage } from '../../../context/LanguageContext';
import { loginForm as text, signInPage } from '../../../content/sections';
import { whenFilled } from '../../../content/siteData';
import { useForm } from '../../../hooks/useForm';
import { isEmail, isPhoneNumber } from '../../../utils/validation';
import Button from '../../../components/Button/Button';
import FormField from '../../../components/FormField/FormField';
import Checkbox from '../../../components/FormField/Checkbox';
import SocialLogin from './SocialLogin';
import './forms.css';

let errors; // the texts of the mistakes
whenFilled(() => (errors = signInPage.errors));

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

export default function LoginForm({ onLogIn, onModeChange, onWrong, onSocialClick }) {
    const { t } = useLanguage();
    const [isRemembered, setIsRemembered] = useState(true);
    const form = useForm({ login: '', password: '' }, rules);

    function logIn(values) {
        return onLogIn({ ...values, isRemembered });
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
