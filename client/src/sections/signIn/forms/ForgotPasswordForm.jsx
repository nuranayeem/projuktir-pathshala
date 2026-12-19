import { useLanguage } from '../../../context/LanguageContext';
import { forgotPasswordForm as text, signInPage } from '../../../content/signInPage';
import { useForm } from '../../../hooks/useForm';
import { isEmail } from '../../../utils/validation';
import Button from '../../../components/Button/Button';
import FormField from '../../../components/FormField/FormField';
import SmartLink from '../../../components/SmartLink/SmartLink';
import './forms.css';

const rules = {
    email: (value) => {
        if (!value.trim()) return signInPage.errors.empty;
        return isEmail(value) ? null : signInPage.errors.email;
    },
};

export default function ForgotPasswordForm({ onSend, onModeChange, onWrong }) {
    const { t } = useLanguage();
    const form = useForm({ email: '' }, rules);

    return (
        <form className="account-form" onSubmit={form.handleSubmit(onSend, onWrong)} noValidate>
            <button type="button" className="form-back" onClick={() => onModeChange('login')}>
                <i className="fa-solid fa-arrow-left"></i> {t(text.back)}
            </button>
            <span className="form-badge">
                <i className="fa-solid fa-key"></i>
            </span>
            <h1>{t(text.title)}</h1>
            <p className="account-form-text">{t(text.text)}</p>

            <FormField
                label={t(text.email)}
                icon="fa-regular fa-envelope"
                type="email"
                placeholder="you@example.com"
                autoComplete="email"
                {...form.field('email')}
            />
            <Button type="submit" className="form-submit" icon="fa-solid fa-paper-plane">
                {t(text.button)}
            </Button>
            <p className="form-switch">
                {t(text.needHelp)} <SmartLink link="/contact">{t(text.contact)}</SmartLink>
            </p>
        </form>
    );
}
