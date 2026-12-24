import { postInfo, pageInfo } from '../../../server/pageInfo';
import ShownPage from '../../../server/ShownPage';
import PostPage from '../../../views/PostPage';

export const generateMetadata = pageInfo(postInfo, 'blog');

export default function Page() {
    return (
        <ShownPage page="blog">
            <PostPage />
        </ShownPage>
    );
}
