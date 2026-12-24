import { homeInfo, pageInfo } from '../server/pageInfo';
import PageData from '../server/PageData';
import HomePage from '../views/HomePage';

export const generateMetadata = pageInfo(homeInfo, 'home');

export default function Page() {
    return (
        <>
            <HomePage />
            <PageData getInfo={homeInfo} />
        </>
    );
}
