import { pageInfo, sectionTitle } from '../../server/pageInfo';
import ShownPage from '../../server/ShownPage';
import ReviewsPage from '../../views/ReviewsPage';

export const generateMetadata = pageInfo(sectionTitle('reviewsPage'), 'reviews');

export default function Page() {
    return (
        <ShownPage page="reviews">
            <ReviewsPage />
        </ShownPage>
    );
}
