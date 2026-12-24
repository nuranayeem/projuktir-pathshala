import { pageInfo, sectionTitle } from '../../server/pageInfo';
import ShownPage from '../../server/ShownPage';
import ContactPage from '../../views/ContactPage';

export const generateMetadata = pageInfo(sectionTitle('contactPage'), 'contact');

export default function Page() {
    return (
        <ShownPage page="contact">
            <ContactPage />
        </ShownPage>
    );
}
