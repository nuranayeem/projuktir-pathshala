import { useState } from 'react';
import { useNow } from '../../../context/BrowserContext';
import { useLanguage } from '../../../context/LanguageContext';
import { contactForm, seminarForm as text } from '../../../content/sections';
import { whenFilled } from '../../../content/siteData';
import { useForm } from '../../../hooks/useForm';
import { callApi } from '../../../services/api';
import { isSeminarOver } from '../../../utils/seminars';
import { isEmail, isPhoneNumber } from '../../../utils/validation';
import Button from '../../../components/Button/Button';
import FormField from '../../../components/FormField/FormField';
import './SeminarForm.css';

let errors; // the texts of the mistakes
whenFilled(() => (errors = contactForm.errors));

const rules = {
    name: (value) => (value.trim().length >= 2 ? null : errors.empty),
    phone: (value) => (isPhoneNumber(value) ? null : errors.phone),
    email: (value) => (!value.trim() || isEmail(value) ? null : errors.email),
};

export default function SeminarForm({ seminar }) {
    const { t } = useLanguage();
    const form = useForm({ name: '', phone: '', email: '' }, rules);
    const [isDone, setIsDone] = useState(false);
    const [serverError, setServerError] = useState(null); // { bn, en }
    const now = useNow();

    async function register(values) {
        await callApi('POST', '/registrations', { ...values, seminar: seminar.id });
        setIsDone(true);
    }

    if (isDone) {
        return <FormMessage icon="fa-solid fa-circle-check" color="green" message={text.done} />;
    }

    if (isSeminarOver(seminar, now)) {
        return (
            <FormMessage icon="fa-regular fa-calendar-xmark" color="red" message={text.over}>
                <Button link={text.over.button.link}>{t(text.over.button.text)}</Button>
            </FormMessage>
        );
    }

    return (
        <form
            className="seminar-form"
            onSubmit={form.handleSubmit(register, (error) => setServerError(error?.text))}
            noValidate
        >
            <h2>{t(text.title)}</h2>
            <p className="seminar-form-text">{t(text.text)}</p>

            <FormField
                label={t(contactForm.name)}
                icon="fa-regular fa-user"
                placeholder={t(contactForm.namePlaceholder)}
                autoComplete="name"
                required
                {...form.field('name')}
            />
            <FormField
                label={t(contactForm.phone)}
                icon="fa-solid fa-mobile-screen"
                type="tel"
                placeholder={t(contactForm.phonePlaceholder)}
                autoComplete="tel"
                required
                {...form.field('phone')}
            />
            <FormField
                label={t(contactForm.email)}
                icon="fa-regular fa-envelope"
                type="email"
                placeholder="you@example.com"
                autoComplete="email"
                {...form.field('email')}
            />

            {serverError && (
                <p className="seminar-form-error" role="alert">
                    {t(serverError)}
                </p>
            )}
            <Button type="submit" className="form-submit" icon="fa-solid fa-arrow-right">
                {t(text.button)}
            </Button>
            <p className="form-note">
                <i className="fa-solid fa-lock"></i> {t(contactForm.note)}
            </p>
        </form>
    );
}

/* Shown in place of the form. children: a button under the text (optional) */
function FormMessage({ icon, color, message, children }) {
    const { t } = useLanguage();

    return (
        <div className={`seminar-form seminar-form-message ${color}`} role="status">
            <i className={icon}></i>
            <h2>{t(message.title)}</h2>
            <p className="seminar-form-text">{t(message.text)}</p>
            {children}
        </div>
    );
}
