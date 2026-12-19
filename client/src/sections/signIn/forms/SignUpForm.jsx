import { useState } from 'react';
import { useLanguage } from '../../../context/LanguageContext';
import { courseCategories, signInPage, signUpForm as text } from '../../../content/sections';
import { whenFilled } from '../../../content/siteData';
import { useForm } from '../../../hooks/useForm';
import { isEmail, isPhoneNumber } from '../../../utils/validation';
import Button from '../../../components/Button/Button';
import FormField from '../../../components/FormField/FormField';
import FormRow from '../../../components/FormField/FormRow';
import Checkbox from '../../../components/FormField/Checkbox';
import PasswordStrength from '../PasswordStrength/PasswordStrength';
import RoleChoice from '../RoleChoice/RoleChoice';
import SocialLogin from './SocialLogin';
import './forms.css';

let errors; // the texts of the mistakes
whenFilled(() => (errors = signInPage.errors));

const emptyForm = {
    name: '',
    phone: '',
    email: '',
    subject: '',
    experience: '',
    password: '',
    repeatPassword: '',
    terms: false,
};

const rules = {
    name: (value) => (value.trim().length >= 3 ? null : errors.name),
    phone: (value) => {
        if (!value.trim()) return errors.empty;
        return isPhoneNumber(value) ? null : errors.phone;
    },
    email: (value) => {
        if (!value.trim()) return errors.empty;
        return isEmail(value) ? null : errors.email;
    },
    password: (value) => {
        if (!value) return errors.empty;
        return value.length >= 6 ? null : errors.shortPassword;
    },
    repeatPassword: (value, values) => {
        if (!value) return errors.empty;
        return value === values.password ? null : errors.differentPasswords;
    },
    terms: (value) => (value ? null : errors.terms),
};

/* Two more questions for teachers */
const teacherRules = {
    ...rules,
    subject: (value) => (value ? null : errors.subject),
    experience: (value) => (value ? null : errors.experience),
};

export default function SignUpForm({ startRole, onSignUp, onModeChange, onWrong, onSocialClick }) {
    const { t } = useLanguage();
    const [role, setRole] = useState(startRole);
    const isTeacher = role === 'teacher';
    const form = useForm(emptyForm, isTeacher ? teacherRules : rules);

    const subjects = [
        { value: '', text: t(text.chooseSubject) },
        ...courseCategories.map((category) => ({ value: category.id, text: t(category.name) })),
    ];
    const experiences = [
        { value: '', text: t(text.chooseExperience) },
        ...text.experiences.map((experience) => ({ value: experience.en, text: t(experience) })),
    ];

    function signUp(values) {
        return onSignUp({
            name: values.name.trim(),
            email: values.email.trim(),
            phone: values.phone.trim(),
            role,
            subject: isTeacher ? values.subject : '',
            experience: isTeacher ? values.experience : '',
            password: values.password,
        });
    }

    return (
        <form className="account-form" onSubmit={form.handleSubmit(signUp, onWrong)} noValidate>
            <h1>{t(text.title)}</h1>
            <p className="account-form-text">{t(text.text)}</p>
            <RoleChoice role={role} onChange={setRole} />
            <SocialLogin onClick={onSocialClick} />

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
            <FormField
                label={t(text.email)}
                icon="fa-regular fa-envelope"
                type="email"
                placeholder="you@example.com"
                autoComplete="email"
                required
                {...form.field('email')}
            />

            {isTeacher && (
                <div className="teacher-fields">
                    <p className="teacher-note">
                        <i className="fa-solid fa-circle-info"></i> {t(text.teacherNote)}
                    </p>
                    <FormRow>
                        <FormField
                            label={t(text.subject)}
                            icon="fa-solid fa-book-open"
                            type="select"
                            options={subjects}
                            required
                            {...form.field('subject')}
                        />
                        <FormField
                            label={t(text.experience)}
                            icon="fa-solid fa-briefcase"
                            type="select"
                            options={experiences}
                            required
                            {...form.field('experience')}
                        />
                    </FormRow>
                </div>
            )}

            <FormRow>
                <FormField
                    label={t(text.password)}
                    icon="fa-solid fa-lock"
                    type="password"
                    placeholder={t(text.passwordPlaceholder)}
                    autoComplete="new-password"
                    required
                    {...form.field('password')}
                >
                    <PasswordStrength password={form.values.password} />
                </FormField>
                <FormField
                    label={t(text.repeatPassword)}
                    icon="fa-solid fa-shield-halved"
                    type="password"
                    placeholder={t(text.repeatPlaceholder)}
                    autoComplete="new-password"
                    required
                    {...form.field('repeatPassword')}
                />
            </FormRow>

            <div className="terms-field">
                <Checkbox
                    name="terms"
                    isChecked={form.values.terms}
                    error={form.errors.terms}
                    onChange={(isChecked) => form.changeValue('terms', isChecked)}
                >
                    {t(text.terms)}
                </Checkbox>
            </div>

            <Button type="submit" className="form-submit" icon="fa-solid fa-arrow-right">
                {t(text.button)}
            </Button>
            <p className="form-switch">
                {t(text.haveAccount)}{' '}
                <button type="button" onClick={() => onModeChange('login')}>
                    {t(text.logIn)}
                </button>
            </p>
        </form>
    );
}
