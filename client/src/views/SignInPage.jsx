'use client';

import { useState } from 'react';
import { Navigate, useLocation, useSearchParams } from '../router/router';
import { useLanguage } from '../context/LanguageContext';
import { useAccount } from '../context/AccountContext';
import { forgotPasswordForm, signedIn, signInPage } from '../content/sections';
import { usePageTitle } from '../hooks/usePageTitle';
import { useToast } from '../hooks/useToast';
import Container from '../components/Container/Container';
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

   A link with state={{ next: '/checkout' }} goes to that page after signing in. */
export default function SignInPage() {
    const { t } = useLanguage();
    const { user, signIn, signUp, signOut } = useAccount();
    const { state } = useLocation();
    const [address, setAddress] = useSearchParams();
    const [message, setMessage] = useState(signedIn.loggedIn);
    const [toast, showToast] = useToast();
    usePageTitle(signInPage.pageTitle);

    const mode = address.get('mode') || 'login'; // "login", "signup" or "forgot"

    function showMode(newMode) {
        setAddress(newMode === 'login' ? {} : { mode: newMode }, { replace: true, state });
    }

    async function logIn(form) {
        const newUser = await signIn(form);
        setMessage(signedIn.loggedIn);
        showToast(t(signedIn.welcome).replace('{name}', newUser.name));
    }

    async function openAccount(form) {
        const newUser = await signUp(form);
        const newMessage = newUser.role === 'teacher' ? signedIn.teacherApplied : signedIn.accountCreated;
        setMessage(newMessage);
        showToast(t(newMessage));
    }

    async function logOut() {
        try {
            await signOut();
            showMode('login');
            showToast(t(signedIn.loggedOut));
        } catch (error) {
            showToast(t(error.text));
        }
    }

    // The server can not send emails yet
    function showResetMessage() {
        showToast(t(forgotPasswordForm.soon));
    }

    function showWrongMessage(error) {
        showToast(t(error ? error.text : signInPage.wrongMessage));
    }

    function showSocialMessage(name) {
        showToast(t(signInPage.socialSoon).replace('{name}', name));
    }

    if (user && state?.next) return <Navigate to={state.next} replace />;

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
                            <ForgotPasswordForm {...formProps} onSend={showResetMessage} />
                        )}
                    </div>
                </div>
            </Container>
            {toast}
        </section>
    );
}
