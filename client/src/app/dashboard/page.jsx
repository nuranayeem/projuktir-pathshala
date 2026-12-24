import { pageInfo, sectionTitle } from '../../server/pageInfo';
import SignedInOnly from '../../components/SignedInOnly/SignedInOnly';
import DashboardPage from '../../views/DashboardPage';

// isUnknown: not for Google
export const generateMetadata = pageInfo((content) => ({ ...sectionTitle('dashboardPage')(content), isUnknown: true }));

/* Only for signed in students and teachers */
export default function Page() {
    return (
        <SignedInOnly>
            <DashboardPage />
        </SignedInOnly>
    );
}
