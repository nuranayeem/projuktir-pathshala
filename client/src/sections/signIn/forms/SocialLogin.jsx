import { useLanguage } from '../../../context/LanguageContext';
import { signInPage } from '../../../content/signInPage';

/* Google and Facebook do not work without a server: a click shows a message */
export default function SocialLogin({ onClick }) {
    const { t } = useLanguage();

    return (
        <>
            <div className="social-login">
                <button type="button" className="social-login-button" onClick={() => onClick('Google')}>
                    <img src="/images/google.svg" alt="" width="20" height="20" /> Google
                </button>
                <button type="button" className="social-login-button" onClick={() => onClick('Facebook')}>
                    <i className="fa-brands fa-facebook"></i> Facebook
                </button>
            </div>
            <div className="form-or">
                <span>{t(signInPage.or)}</span>
            </div>
        </>
    );
}
