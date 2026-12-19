import { pageInfo, sectionTitle } from '../../server/pageInfo';
import BlogPage from '../../views/BlogPage';

export const generateMetadata = pageInfo(sectionTitle('blogPage'));

export default function Page() {
    return <BlogPage />;
}
