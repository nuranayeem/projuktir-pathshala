import { pageInfo, sectionTitle } from '../../server/pageInfo';
import StoriesPage from '../../views/StoriesPage';

export const generateMetadata = pageInfo(sectionTitle('storiesPage'));

export default function Page() {
    return <StoriesPage />;
}
