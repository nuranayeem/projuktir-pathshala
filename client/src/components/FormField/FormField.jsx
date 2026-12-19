import { useId, useState } from 'react';
import { useLanguage } from '../../context/LanguageContext';
import { formText } from '../../content/sections';
import './FormField.css';

/* One field of a form: name, icon, input and error message.

   <FormField label="Your name" icon="fa-regular fa-user" required {...form.field('name')} />

   type      "text", "email", "tel", "password", "textarea" or "select"
   options   choices of a select: [{ value, text }]
   error     message under the field, { bn, en }
   children  anything under the input (optional)
   Everything else (placeholder, rows, autoComplete) goes to the input itself. */
export default function FormField({
    label,
    icon,
    type = 'text',
    options,
    required = false,
    error,
    children,
    ...inputProps
}) {
    const { t } = useLanguage();
    const id = useId();
    const [isPasswordVisible, setIsPasswordVisible] = useState(false);

    return (
        <div className={error ? 'form-field wrong' : 'form-field'}>
            <label htmlFor={id}>
                {label} {required && <b>*</b>}
            </label>

            <div className={type === 'textarea' ? 'form-input form-textarea' : 'form-input'}>
                {icon && <i className={icon}></i>}

                {type === 'textarea' && <textarea id={id} {...inputProps}></textarea>}

                {type === 'select' && (
                    <select id={id} {...inputProps}>
                        {options.map((option) => (
                            <option key={option.value} value={option.value}>
                                {option.text}
                            </option>
                        ))}
                    </select>
                )}

                {type !== 'textarea' && type !== 'select' && (
                    <input id={id} type={isPasswordVisible ? 'text' : type} {...inputProps} />
                )}

                {type === 'password' && (
                    <button
                        type="button"
                        className="show-password"
                        aria-label={t(isPasswordVisible ? formText.hidePassword : formText.showPassword)}
                        onClick={() => setIsPasswordVisible(!isPasswordVisible)}
                    >
                        <i
                            className={isPasswordVisible ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye'}
                        ></i>
                    </button>
                )}
            </div>

            {children}
            {error && <small className="form-error">{t(error)}</small>}
        </div>
    );
}
