import { legalInfo, pageInfo } from '../../../server/pageInfo';
import PageData from '../../../server/PageData';
import LegalPage from '../../../views/LegalPage';

export const generateMetadata = pageInfo(legalInfo);

export default function Page({ params }) {
    return (
        <>
            <LegalPage />
            <PageData getInfo={legalInfo} params={params} />
        </>
    );
}
