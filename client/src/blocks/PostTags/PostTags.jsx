import { useLanguage } from '../../context/LanguageContext';
import { tagLink } from '../../utils/blog';
import SmartLink from '../SmartLink/SmartLink';
import './PostTags.css';

/* A click on a tag shows the posts with this tag */
export default function PostTags({ tags }) {
    const { t } = useLanguage();

    return (
        <div className="post-tags">
            {tags.map((tag) => (
                <SmartLink key={tag.bn} link={tagLink(t(tag))}>
                    #{t(tag)}
                </SmartLink>
            ))}
        </div>
    );
}
