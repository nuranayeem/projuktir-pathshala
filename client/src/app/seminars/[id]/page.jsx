import { pageInfo, seminarInfo } from '../../../server/pageInfo';
import PageData from '../../../server/PageData';
import SeminarPage from '../../../views/SeminarPage';

export const generateMetadata = pageInfo(seminarInfo);

/* A visitor with the link, or Google, gets the whole page.
   A seminar button on the website opens it as a popup: app/@popup/(.)seminars/[id] */
export default function Page({ params }) {
    return (
        <>
            <SeminarPage />
            <PageData getInfo={seminarInfo} params={params} />
        </>
    );
}
