import { useLanguage } from '../../../context/LanguageContext';
import { contactForm as text } from '../../../content/contactPage';
import { callApi } from '../../../services/api';
import { useForm } from '../../../hooks/useForm';
import { isEmail, isPhoneNumber } from '../../../utils/validation';
import Button from '../../../components/Button/Button';
import FormField from '../../../components/FormField/FormField';
import FormRow from '../../../components/FormField/FormRow';
import './ContactForm.css';

const emptyForm = { name: '', phone: '', email: '', subject: '', message: '' };

const rules = {
    name: (value) => (value.trim().length >= 2 ? null : text.errors.empty),
    phone: (value) => (isPhoneNumber(value) ? null : text.errors.phone),
    email: (value) => (!value.trim() || isEmail(value) ? null : text.errors.email),
    subject: (value) => (value ? null : text.errors.empty),
    message: (value) => (value.trim().length >= 5 ? null : text.errors.empty),
};

export default function ContactForm({ showToast }) {
    const { t } = useLanguage();
    const form = useForm(emptyForm, rules);

    const subjects = [
        { value: '', text: t(text.chooseSubject) },
        ...text.subjects.map((subject) => ({ value: subject.en, text: t(subject) })),
    ];

    async function sendMessage(values) {
        await callApi('POST', '/messages', values);
        showToast(t(text.sentMessage));
        form.reset();
    }

    function showWrongMessage(error) {
        showToast(t(error ? error.text : text.wrongMessage));
    }

    return (
        <div className="contact-form">
            <span className="contact-form-label">
                <i className="fa-regular fa-paper-plane"></i> {t(text.label)}
            </span>
            <h2>{t(text.title)}</h2>
            <p className="contact-form-text">{t(text.text)}</p>

            <form onSubmit={form.handleSubmit(sendMessage, showWrongMessage)} noValidate>
                <FormRow>
                    <FormField
                        label={t(text.name)}
                        icon="fa-regular fa-user"
                        placeholder={t(text.namePlaceholder)}
                        autoComplete="name"
                        required
                        {...form.field('name')}
                    />
                    <FormField
                        label={t(text.phone)}
                        icon="fa-solid fa-mobile-screen"
                        type="tel"
                        placeholder={t(text.phonePlaceholder)}
                        autoComplete="tel"
                        required
                        {...form.field('phone')}
                    />
                </FormRow>
                <FormRow>
                    <FormField
                        label={t(text.email)}
                        icon="fa-regular fa-envelope"
                        type="email"
                        placeholder="you@example.com"
                        autoComplete="email"
                        {...form.field('email')}
                    />
                    <FormField
                        label={t(text.subject)}
                        icon="fa-solid fa-tag"
                        type="select"
                        options={subjects}
                        required
                        {...form.field('subject')}
                    />
                </FormRow>
                <FormField
                    label={t(text.message)}
                    type="textarea"
                    rows="5"
                    placeholder={t(text.messagePlaceholder)}
                    required
                    {...form.field('message')}
                />

                <Button type="submit" className="form-submit" icon="fa-solid fa-paper-plane">
                    {t(text.button)}
                </Button>
                <p className="form-note">
                    <i className="fa-solid fa-lock"></i> {t(text.note)}
                </p>
            </form>
        </div>
    );
}
