import { pageInfo, sectionTitle } from '../../server/pageInfo';
import ContactPage from '../../views/ContactPage';

export const generateMetadata = pageInfo(sectionTitle('contactPage'));

export default function Page() {
    return <ContactPage />;
}
