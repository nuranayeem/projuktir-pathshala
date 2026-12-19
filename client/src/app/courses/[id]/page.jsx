import { courseInfo, pageInfo } from '../../../server/pageInfo';
import CourseDetailsPage from '../../../views/CourseDetailsPage';

export const generateMetadata = pageInfo(courseInfo);

export default function Page() {
    return <CourseDetailsPage />;
}
