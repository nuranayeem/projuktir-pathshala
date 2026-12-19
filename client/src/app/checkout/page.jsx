import { pageInfo, sectionTitle } from '../../server/pageInfo';
import SignedInOnly from '../../components/SignedInOnly/SignedInOnly';
import CheckoutPage from '../../views/CheckoutPage';

export const generateMetadata = pageInfo(sectionTitle('checkoutPage'));

/* Only for signed in students */
export default function Page() {
    return (
        <SignedInOnly>
            <CheckoutPage />
        </SignedInOnly>
    );
}
