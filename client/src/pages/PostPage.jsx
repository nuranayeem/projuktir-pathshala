import { useState } from 'react';
import { useParams } from 'react-router-dom';
import { useLanguage } from '../context/LanguageContext';
import { postPage } from '../content/blog/pageText';
import { usePageTitle } from '../hooks/usePageTitle';
import { useToast } from '../hooks/useToast';
import { findPost, newestPosts } from '../utils/blog';
import { countComments, readOwnComments, saveOwnComments } from '../utils/comments';
import Section from '../blocks/Section/Section';
import Container from '../blocks/Container/Container';
import PostArticle from '../sections/post/PostArticle/PostArticle';
import ShareLinks from '../sections/post/ShareLinks/ShareLinks';
import AuthorBox from '../sections/post/AuthorBox/AuthorBox';
import PostNavigation from '../sections/post/PostNavigation/PostNavigation';
import Comments from '../sections/post/Comments/Comments';
import PostContents from '../sections/post/PostContents/PostContents';
import TopicCourse from '../sections/post/TopicCourse/TopicCourse';
import RelatedPosts from '../sections/post/RelatedPosts/RelatedPosts';
import BlogSidebar from '../sections/blog/BlogSidebar/BlogSidebar';
import PopularCourses from '../sections/blog/BlogSidebar/PopularCourses';
import Newsletter from '../sections/blog/Newsletter/Newsletter';
import Partners from '../sections/shared/Partners/Partners';
import SisterConcerns from '../sections/shared/SisterConcerns/SisterConcerns';
import PaymentMethods from '../sections/shared/PaymentMethods/PaymentMethods';
import './PostPage.css';

/* /blog/ai-future shows the post with id "ai-future". An unknown id shows the newest post. */
export default function PostPage() {
    const { id } = useParams();
    const post = findPost(id) || newestPosts[0];

    return (
        <>
            {/* The key starts the page again when another post is opened */}
            <Post key={post.id} post={post} />
            <Newsletter />

            <Partners background="light" />
            <SisterConcerns background="white" />
            <PaymentMethods background="light" />
        </>
    );
}

function Post({ post }) {
    const { t } = useLanguage();
    const [ownComments, setOwnComments] = useState(() => readOwnComments(post.id));
    const [toast, showToast] = useToast();

    usePageTitle({
        bn: `${post.title.bn} | ${postPage.siteName.bn}`,
        en: `${post.title.en} | ${postPage.siteName.en}`,
    });

    function changeComments(comments) {
        setOwnComments(comments);
        saveOwnComments(post.id, comments);
    }

    return (
        <>
            <Section>
                <Container className="post-layout">
                    {/* Left: the post and the comments */}
                    <div id="post">
                        <PostArticle post={post} commentCount={countComments(ownComments)} />
                        <ShareLinks post={post} onCopy={() => showToast(t(postPage.linkCopied))} />
                        <AuthorBox post={post} />
                        <PostNavigation post={post} />
                        <Comments
                            post={post}
                            ownComments={ownComments}
                            onChange={changeComments}
                            showToast={showToast}
                        />
                    </div>

                    {/* Right: contents, courses and more */}
                    <BlogSidebar
                        openPostId={post.id}
                        topBoxes={
                            <>
                                <PostContents post={post} />
                                <TopicCourse post={post} />
                            </>
                        }
                        middleBoxes={<PopularCourses />}
                    />
                </Container>
            </Section>
            <RelatedPosts post={post} />
            {toast}
        </>
    );
}
