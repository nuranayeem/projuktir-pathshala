import { pageInfo, seminarInfo } from '../../../../server/pageInfo';
import SeminarPage from '../../../../views/SeminarPage';

export const generateMetadata = pageInfo(seminarInfo);

/* A seminar button opens the seminar over the page the visitor is on (components/SeminarButton).
   The back button, the X or the Esc key closes it again. */
export default function Page() {
    return <SeminarPage isPopup />;
}
