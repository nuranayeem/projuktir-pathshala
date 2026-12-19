import { mentorInfo, pageInfo } from '../../../server/pageInfo';
import MentorPage from '../../../views/MentorPage';

export const generateMetadata = pageInfo(mentorInfo);

export default function Page() {
    return <MentorPage />;
}
