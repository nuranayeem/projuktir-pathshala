import { useLanguage } from '../../context/LanguageContext';
import './Checkbox.css';

/* error  message under the checkbox, { bn, en } (optional) */
export default function Checkbox({ name, isChecked, onChange, error, children }) {
    const { t } = useLanguage();

    return (
        <>
            <label className={error ? 'checkbox wrong' : 'checkbox'}>
                <input
                    type="checkbox"
                    name={name}
                    checked={isChecked}
                    onChange={(event) => onChange(event.target.checked)}
                />
                <span></span> {children}
            </label>
            {error && <small className="form-error">{t(error)}</small>}
        </>
    );
}
