import { pageInfo, sectionTitle } from '../../server/pageInfo';
import ShownPage from '../../server/ShownPage';
import BlogPage from '../../views/BlogPage';

export const generateMetadata = pageInfo(sectionTitle('blogPage'), 'blog');

export default function Page() {
    return (
        <ShownPage page="blog">
            <BlogPage />
        </ShownPage>
    );
}
