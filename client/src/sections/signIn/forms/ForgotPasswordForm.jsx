import { useState } from 'react';
import { useLanguage } from '../../../context/LanguageContext';
import { forgotPasswordForm as text, signInPage } from '../../../content/sections';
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

/* First the email address, then "check your email" */
export default function ForgotPasswordForm({ onSend, onModeChange, onWrong }) {
    const { t } = useLanguage();
    const [sentTo, setSentTo] = useState('');
    const [isSending, setIsSending] = useState(false);
    const form = useForm({ email: '' }, rules);

    async function send({ email }) {
        setIsSending(true);
        try {
            await onSend(email.trim());
            setSentTo(email.trim());
        } finally {
            setIsSending(false);
        }
    }

    const help = (
        <p className="form-switch">
            {t(text.needHelp)} <SmartLink link="/contact">{t(text.contact)}</SmartLink>
        </p>
    );
    const back = (
        <button type="button" className="form-back" onClick={() => onModeChange('login')}>
            <i className="fa-solid fa-arrow-left"></i> {t(text.back)}
        </button>
    );

    if (sentTo) {
        return (
            <div className="account-form" role="status">
                {back}
                <span className="form-badge">
                    <i className="fa-solid fa-envelope-circle-check"></i>
                </span>
                <h1>{t(text.sentTitle)}</h1>
                <p className="account-form-text">{t(text.sentText).replace('{email}', sentTo)}</p>
                <Button color="soft" className="form-submit" onClick={() => setSentTo('')}>
                    {t(text.sendAgain)}
                </Button>
                {help}
            </div>
        );
    }

    return (
        <form className="account-form" onSubmit={form.handleSubmit(send, onWrong)} noValidate>
            {back}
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
            <Button
                type="submit"
                className="form-submit"
                icon={isSending ? 'fa-solid fa-spinner fa-spin' : 'fa-solid fa-paper-plane'}
            >
                {t(text.button)}
            </Button>
            {help}
        </form>
    );
}
