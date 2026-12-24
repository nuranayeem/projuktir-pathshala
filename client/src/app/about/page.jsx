import { pageInfo, sectionTitle } from '../../server/pageInfo';
import ShownPage from '../../server/ShownPage';
import AboutPage from '../../views/AboutPage';

export const generateMetadata = pageInfo(sectionTitle('aboutPage'), 'about');

export default function Page() {
    return (
        <ShownPage page="about">
            <AboutPage />
        </ShownPage>
    );
}
