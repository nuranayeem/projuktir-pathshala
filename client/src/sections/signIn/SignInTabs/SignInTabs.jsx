import { useLanguage } from '../../../context/LanguageContext';
import { signInPage } from '../../../content/signInPage';
import './SignInTabs.css';

export default function SignInTabs({ mode, onModeChange }) {
    const { t } = useLanguage();

    return (
        <div className={mode === 'signup' ? 'sign-in-tabs on-sign-up' : 'sign-in-tabs'} role="tablist">
            {signInPage.tabs.map((tab) => (
                <button
                    key={tab.id}
                    type="button"
                    role="tab"
                    aria-selected={tab.id === mode}
                    className={tab.id === mode ? 'active' : ''}
                    onClick={() => onModeChange(tab.id)}
                >
                    <i className={tab.icon}></i> {t(tab.text)}
                </button>
            ))}
            {/* White box that slides behind the active tab */}
            <span className="sign-in-tabs-slider"></span>
        </div>
    );
}
