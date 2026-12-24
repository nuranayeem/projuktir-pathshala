import { pageInfo, sectionTitle } from '../../server/pageInfo';
import ShownPage from '../../server/ShownPage';
import OffersPage from '../../views/OffersPage';

export const generateMetadata = pageInfo(sectionTitle('offersPage'), 'offers');

export default function Page() {
    return (
        <ShownPage page="offers">
            <OffersPage />
        </ShownPage>
    );
}
