import { postInfo, pageInfo } from '../../../server/pageInfo';
import PostPage from '../../../views/PostPage';

export const generateMetadata = pageInfo(postInfo);

export default function Page() {
    return <PostPage />;
}
