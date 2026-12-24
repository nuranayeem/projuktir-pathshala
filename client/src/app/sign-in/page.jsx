import { pageInfo, sectionTitle } from '../../server/pageInfo';
import SignInPage from '../../views/SignInPage';

export const generateMetadata = pageInfo(sectionTitle('signInPage'), 'signIn');

export default function Page() {
    return <SignInPage />;
}
