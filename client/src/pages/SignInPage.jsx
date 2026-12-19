import { useState } from 'react';
import { useSearchParams } from 'react-router-dom';
import { useLanguage } from '../context/LanguageContext';
import { useAccount } from '../context/AccountContext';
import { forgotPasswordForm, signedIn, signInPage } from '../content/signInPage';
import { usePageTitle } from '../hooks/usePageTitle';
import { useToast } from '../hooks/useToast';
import { saveAccount } from '../utils/account';
import Container from '../blocks/Container/Container';
import WelcomePanel from '../sections/signIn/WelcomePanel/WelcomePanel';
import SignInTabs from '../sections/signIn/SignInTabs/SignInTabs';
import LoginForm from '../sections/signIn/forms/LoginForm';
import SignUpForm from '../sections/signIn/forms/SignUpForm';
import ForgotPasswordForm from '../sections/signIn/forms/ForgotPasswordForm';
import SignedIn from '../sections/signIn/SignedIn/SignedIn';
import './SignInPage.css';

/* /sign-in                           log in
   /sign-in?mode=signup               open an account
   /sign-in?mode=signup&role=teacher  open an account as a teacher
   /sign-in?mode=forgot               forgot password

   There is no server yet: the forms work, but only in the visitor's own browser. */
export default function SignInPage() {
    const { t } = useLanguage();
    const { user, signIn, signOut } = useAccount();
    const [address, setAddress] = useSearchParams();
    const [message, setMessage] = useState(signedIn.loggedIn);
    const [toast, showToast] = useToast();
    usePageTitle(signInPage.pageTitle);

    const mode = address.get('mode') || 'login'; // "login", "signup" or "forgot"

    function showMode(newMode) {
        setAddress(newMode === 'login' ? {} : { mode: newMode }, { replace: true });
    }

    function logIn(newUser, isRemembered) {
        signIn(newUser, isRemembered);
        setMessage(signedIn.loggedIn);
        showToast(t(signedIn.welcome).replace('{name}', newUser.name));
    }

    function openAccount(newUser) {
        const newMessage = newUser.role === 'teacher' ? signedIn.teacherApplied : signedIn.accountCreated;
        saveAccount(newUser);
        signIn(newUser, true);
        setMessage(newMessage);
        showToast(t(newMessage));
    }

    function logOut() {
        signOut();
        showMode('login');
        showToast(t(signedIn.loggedOut));
    }

    function sendResetLink() {
        showMode('login');
        showToast(t(forgotPasswordForm.sent));
    }

    function showWrongMessage() {
        showToast(t(signInPage.wrongMessage));
    }

    function showSocialMessage(name) {
        showToast(t(signInPage.socialSoon).replace('{name}', name));
    }

    const formProps = { onModeChange: showMode, onWrong: showWrongMessage, onSocialClick: showSocialMessage };

    return (
        <section className="sign-in-section">
            <Container>
                <div className="sign-in">
                    <WelcomePanel />

                    <div className="sign-in-main">
                        {user && <SignedIn user={user} message={message} onLogOut={logOut} />}

                        {!user && mode !== 'forgot' && <SignInTabs mode={mode} onModeChange={showMode} />}
                        {!user && mode === 'login' && <LoginForm {...formProps} onLogIn={logIn} />}
                        {!user && mode === 'signup' && (
                            <SignUpForm
                                {...formProps}
                                startRole={address.get('role') === 'teacher' ? 'teacher' : 'student'}
                                onSignUp={openAccount}
                            />
                        )}
                        {!user && mode === 'forgot' && (
                            <ForgotPasswordForm {...formProps} onSend={sendResetLink} />
                        )}
                    </div>
                </div>
            </Container>
            {toast}
        </section>
    );
}
