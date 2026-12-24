import { pageInfo, sectionTitle } from '../../server/pageInfo';
import ShownPage from '../../server/ShownPage';
import MentorsPage from '../../views/MentorsPage';

export const generateMetadata = pageInfo(sectionTitle('mentorsPage'), 'mentors');

export default function Page() {
    return (
        <ShownPage page="mentors">
            <MentorsPage />
        </ShownPage>
    );
}
