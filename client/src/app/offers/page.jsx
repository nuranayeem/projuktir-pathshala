import { pageInfo, sectionTitle } from '../../server/pageInfo';
import OffersPage from '../../views/OffersPage';

export const generateMetadata = pageInfo(sectionTitle('offersPage'));

export default function Page() {
    return <OffersPage />;
}
