import { pageInfo, sectionTitle } from '../../server/pageInfo';
import SignedInOnly from '../../components/SignedInOnly/SignedInOnly';
import OrdersPage from '../../views/OrdersPage';

export const generateMetadata = pageInfo(sectionTitle('ordersPage'));

/* Only for signed in students */
export default function Page() {
    return (
        <SignedInOnly>
            <OrdersPage />
        </SignedInOnly>
    );
}
