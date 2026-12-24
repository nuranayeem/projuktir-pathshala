import { pageInfo, sectionTitle } from '../../server/pageInfo';
import ShownPage from '../../server/ShownPage';
import StoriesPage from '../../views/StoriesPage';

export const generateMetadata = pageInfo(sectionTitle('storiesPage'), 'stories');

export default function Page() {
    return (
        <ShownPage page="stories">
            <StoriesPage />
        </ShownPage>
    );
}
