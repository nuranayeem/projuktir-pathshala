import { pageInfo, sectionTitle } from '../../server/pageInfo';
import CoursesPage from '../../views/CoursesPage';

export const generateMetadata = pageInfo(sectionTitle('coursesPage'), 'courses');

export default function Page() {
    return <CoursesPage />;
}
