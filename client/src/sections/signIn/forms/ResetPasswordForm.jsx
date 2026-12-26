import { useState } from 'react';
import { useLanguage } from '../../../context/LanguageContext';
import { resetPasswordForm as text, signInPage, signUpForm } from '../../../content/sections';
import { whenFilled } from '../../../content/siteData';
import { useForm } from '../../../hooks/useForm';
import Button from '../../../components/Button/Button';
import FormField from '../../../components/FormField/FormField';
import PasswordStrength from '../PasswordStrength/PasswordStrength';
import './forms.css';

let errors; // the texts of the mistakes
whenFilled(() => (errors = signInPage.errors));

const rules = {
    password: (value) => {
        if (!value) return errors.empty;
        return value.length >= 6 ? null : errors.shortPassword;
    },
    repeatPassword: (value, values) => {
        if (!value) return errors.empty;
        return value === values.password ? null : errors.differentPasswords;
    },
};

/* The page of the link in the email: a new password */
export default function ResetPasswordForm({ onReset, onModeChange, onWrong }) {
    const { t } = useLanguage();
    const [isOld, setIsOld] = useState(false); // the link does not work any more
    const form = useForm({ password: '', repeatPassword: '' }, rules);

    function showWrong(error) {
        if (error?.status === 410) setIsOld(true);
        onWrong(error);
    }

    return (
        <form
            className="account-form"
            onSubmit={form.handleSubmit(({ password }) => onReset(password), showWrong)}
            noValidate
        >
            <span className="form-badge">
                <i className="fa-solid fa-key"></i>
            </span>
            <h1>{t(text.title)}</h1>
            <p className="account-form-text">{t(text.text)}</p>

            <FormField
                label={t(text.password)}
                icon="fa-solid fa-lock"
                type="password"
                placeholder={t(signUpForm.passwordPlaceholder)}
                autoComplete="new-password"
                {...form.field('password')}
            >
                <PasswordStrength password={form.values.password} />
            </FormField>
            <FormField
                label={t(signUpForm.repeatPassword)}
                icon="fa-solid fa-shield-halved"
                type="password"
                placeholder={t(signUpForm.repeatPlaceholder)}
                autoComplete="new-password"
                {...form.field('repeatPassword')}
            />
            {isOld ? (
                <Button className="form-submit" onClick={() => onModeChange('forgot')}>
                    {t(text.newLink)}
                </Button>
            ) : (
                <Button type="submit" className="form-submit" icon="fa-solid fa-arrow-right">
                    {t(text.button)}
                </Button>
            )}
        </form>
    );
}
