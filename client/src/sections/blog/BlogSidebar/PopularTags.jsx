import { useLanguage } from '../../../context/LanguageContext';
import { blogSidebar } from '../../../content/blog/pageText';
import { getPopularTags } from '../../../utils/blog';
import PostTags from '../../../components/PostTags/PostTags';
import SidebarBox from './SidebarBox';

export default function PopularTags() {
    const { t } = useLanguage();

    return (
        <SidebarBox icon="fa-solid fa-hashtag" title={t(blogSidebar.tags)}>
            <PostTags tags={getPopularTags(14)} />
        </SidebarBox>
    );
}
