import { pageInfo, sectionTitle } from '../../server/pageInfo';
import MentorsPage from '../../views/MentorsPage';

export const generateMetadata = pageInfo(sectionTitle('mentorsPage'));

export default function Page() {
    return <MentorsPage />;
}
