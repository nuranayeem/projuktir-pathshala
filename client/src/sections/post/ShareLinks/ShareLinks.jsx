import { useEffect, useState } from 'react';
import { useLanguage } from '../../../context/LanguageContext';
import { postPage } from '../../../content/sections';
import PostTags from '../../../components/PostTags/PostTags';
import SmartLink from '../../../components/SmartLink/SmartLink';
import './ShareLinks.css';

export default function ShareLinks({ post, onCopy }) {
    const { t } = useLanguage();
    const [pageLink, setPageLink] = useState(''); // the server does not know the full address
    const address = encodeURIComponent(pageLink);
    const title = encodeURIComponent(t(post.title));

    useEffect(() => {
        setPageLink(window.location.href);
    });

    function copyLink() {
        navigator.clipboard?.writeText(window.location.href);
        onCopy();
    }

    return (
        <div className="tags-and-share">
            <PostTags tags={post.tags} />

            <div className="share-links">
                <span>{t(postPage.share)}:</span>
                <SmartLink
                    link={`https://www.facebook.com/sharer/sharer.php?u=${address}`}
                    className="share-facebook"
                    aria-label="Facebook"
                >
                    <i className="fa-brands fa-facebook-f"></i>
                </SmartLink>
                <SmartLink
                    link={`https://www.linkedin.com/sharing/share-offsite/?url=${address}`}
                    className="share-linkedin"
                    aria-label="LinkedIn"
                >
                    <i className="fa-brands fa-linkedin-in"></i>
                </SmartLink>
                <SmartLink
                    link={`https://wa.me/?text=${title}%20${address}`}
                    className="share-whatsapp"
                    aria-label="WhatsApp"
                >
                    <i className="fa-brands fa-whatsapp"></i>
                </SmartLink>
                <button
                    type="button"
                    className="share-copy"
                    aria-label={t(postPage.copyLink)}
                    title={t(postPage.copyLink)}
                    onClick={copyLink}
                >
                    <i className="fa-solid fa-link"></i>
                </button>
            </div>
        </div>
    );
}
