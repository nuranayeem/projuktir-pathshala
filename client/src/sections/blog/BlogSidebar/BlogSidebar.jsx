import { isShown } from '../../../utils/places';
import PopularPosts from './PopularPosts';
import CoursePromo from './CoursePromo';
import PopularTags from './PopularTags';
import CounsellingBox from './CounsellingBox';
import FollowUs from './FollowUs';
import './BlogSidebar.css';

/* Column next to the blog list and next to a post.

   openPostId   the open post is left out of the popular posts (optional)
   topBoxes     boxes above the shared ones
   middleBoxes  boxes after the tags (optional) */
export default function BlogSidebar({ openPostId, topBoxes, middleBoxes }) {
    return (
        <aside className="blog-sidebar">
            {topBoxes}
            {isShown('blog.popularPosts') && <PopularPosts openPostId={openPostId} />}
            {isShown('blog.coursePromo') && <CoursePromo />}
            <PopularTags />
            {middleBoxes}

            {/* These two stay on the screen while the visitor reads on */}
            <div className="sidebar-sticky">
                {isShown('blog.counselling') && <CounsellingBox />}
                {isShown('blog.followUs') && <FollowUs />}
            </div>
        </aside>
    );
}
