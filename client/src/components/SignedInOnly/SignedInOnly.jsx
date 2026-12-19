'use client';

import { Navigate, useLocation } from '../../router/router';
import { useAccount } from '../../context/AccountContext';

/* A page that needs an account. Others sign in first and then come back to it */
export default function SignedInOnly({ children }) {
    const { user } = useAccount();
    const { pathname } = useLocation();

    return user ? children : <Navigate to="/sign-in" state={{ next: pathname }} replace />;
}
