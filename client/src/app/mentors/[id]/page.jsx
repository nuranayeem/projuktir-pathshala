import { mentorInfo, pageInfo } from '../../../server/pageInfo';
import ShownPage from '../../../server/ShownPage';
import MentorPage from '../../../views/MentorPage';

export const generateMetadata = pageInfo(mentorInfo, 'mentors');

export default function Page() {
    return (
        <ShownPage page="mentors">
            <MentorPage />
        </ShownPage>
    );
}
