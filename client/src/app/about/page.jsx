import { pageInfo, sectionTitle } from '../../server/pageInfo';
import AboutPage from '../../views/AboutPage';

export const generateMetadata = pageInfo(sectionTitle('aboutPage'));

export default function Page() {
    return <AboutPage />;
}
