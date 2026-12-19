import { pageInfo, sectionTitle } from '../../server/pageInfo';
import ReviewsPage from '../../views/ReviewsPage';

export const generateMetadata = pageInfo(sectionTitle('reviewsPage'));

export default function Page() {
    return <ReviewsPage />;
}
