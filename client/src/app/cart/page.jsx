import { pageInfo, sectionTitle } from '../../server/pageInfo';
import CartPage from '../../views/CartPage';

export const generateMetadata = pageInfo(sectionTitle('cartPage'));

export default function Page() {
    return <CartPage />;
}
