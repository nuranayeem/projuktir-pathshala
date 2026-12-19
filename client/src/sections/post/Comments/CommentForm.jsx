import { useEffect, useRef } from 'react';
import { useLanguage } from '../../../context/LanguageContext';
import { commentText } from '../../../content/blog/comments';
import { useForm } from '../../../hooks/useForm';
import { isEmail } from '../../../utils/validation';
import Button from '../../../components/Button/Button';
import FormField from '../../../components/FormField/FormField';
import FormRow from '../../../components/FormField/FormRow';
import './CommentForm.css';

const emptyForm = { name: '', email: '', message: '' };

const rules = {
    name: (value) => (value.trim().length >= 2 ? null : commentText.errors.name),
    email: (value) => (!value.trim() || isEmail(value) ? null : commentText.errors.email),
    message: (value) => (value.trim().length >= 3 ? null : commentText.errors.message),
};

/* replyTo  { name } of the person the visitor answers: the message starts with @name
   onSend   gets { name, email, message }
   onWrong  gets the error when the server says no */
export default function CommentForm({ replyTo, onSend, onWrong }) {
    const { t } = useLanguage();
    const form = useForm(emptyForm, rules);
    const formRef = useRef(null);

    useEffect(() => {
        if (!replyTo) return;

        const oldMessage = form.values.message.replace(/^@\S+(\s\S+)?\s/, '');
        form.changeValue('message', `@${replyTo.name} ${oldMessage}`);

        const messageField = formRef.current.elements.message;
        messageField.scrollIntoView({ behavior: 'smooth', block: 'center' });
        messageField.focus({ preventScroll: true });
    }, [replyTo]);

    async function send(values) {
        await onSend(values);
        form.reset();
    }

    return (
        <form ref={formRef} className="comment-form" onSubmit={form.handleSubmit(send, onWrong)} noValidate>
            <h4>
                <i className="fa-regular fa-pen-to-square"></i> {t(commentText.formTitle)}
            </h4>
            <p className="comment-form-note">{t(commentText.note)}</p>

            <FormRow>
                <FormField
                    label={t(commentText.name)}
                    icon="fa-regular fa-user"
                    placeholder={t(commentText.namePlaceholder)}
                    maxLength="60"
                    autoComplete="name"
                    required
                    {...form.field('name')}
                />
                <FormField
                    label={t(commentText.email)}
                    icon="fa-regular fa-envelope"
                    type="email"
                    placeholder="you@example.com"
                    maxLength="100"
                    autoComplete="email"
                    {...form.field('email')}
                />
            </FormRow>
            <FormField
                label={t(commentText.message)}
                type="textarea"
                rows="4"
                maxLength="1500"
                placeholder={t(commentText.messagePlaceholder)}
                required
                {...form.field('message')}
            />
            <Button type="submit" iconFirst="fa-regular fa-paper-plane">
                {t(commentText.button)}
            </Button>
        </form>
    );
}
