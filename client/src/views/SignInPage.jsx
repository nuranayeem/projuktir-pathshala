'use client';

import { useEffect, useState } from 'react';
import { Navigate, useLocation, useNavigate, useSearchParams } from '../router/router';
import { useLanguage } from '../context/LanguageContext';
import { useAccount } from '../context/AccountContext';
import { forgotPasswordForm, signedIn, signInPage } from '../content/sections';
import { getDescription } from '../utils/places';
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
   /sign-in?mode=out                  signed out in the dashboard: here too, then the home page

   After signing in everybody goes to the own dashboard (/dashboard).
   A link with state={{ next: '/checkout' }} goes to that page. */
export default function SignInPage() {
    const { t } = useLanguage();
    const { user, signIn, signUp, signOut } = useAccount();
    const { state } = useLocation();
    const navigate = useNavigate();
    const [address, setAddress] = useSearchParams();
    const [isLeaving, setIsLeaving] = useState(false); // signed in here just now
    const [toast, showToast] = useToast();
    usePageTitle(signInPage.pageTitle, getDescription('signIn'));

    const mode = address.get('mode') || 'login'; // "login", "signup" or "forgot"

    useEffect(() => {
        if (mode !== 'out') return;
        signOut()
            .catch(() => {}) // the home page shows who is signed in
            .finally(() => navigate('/', { replace: true }));
    }, []);

    function showMode(newMode) {
        setAddress(newMode === 'login' ? {} : { mode: newMode }, { replace: true, state });
    }

    async function logIn(form) {
        setIsLeaving(true);
        await signIn(form);
    }

    async function openAccount(form) {
        setIsLeaving(true);
        await signUp(form);
    }

    async function logOut() {
        try {
            setIsLeaving(false);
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

    if (user && (isLeaving || state?.next)) {
        // A teacher has no use for the page of a student, such as the checkout
        const next = user.role === 'student' && state?.next;
        return <Navigate to={next || '/dashboard'} replace />;
    }

    if (mode === 'out') return <section className="sign-in-section"></section>;

    const formProps = { onModeChange: showMode, onWrong: showWrongMessage };

    return (
        <section className="sign-in-section">
            <Container>
                <div className="sign-in">
                    <WelcomePanel />

                    <div className="sign-in-main">
                        {user && <SignedIn user={user} message={signedIn.loggedIn} onLogOut={logOut} />}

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
