'use client';

import { useParams } from '../router/router';
import { useLanguage } from '../context/LanguageContext';
import { postPage } from '../content/sections';
import { useComments } from '../hooks/useComments';
import { isShown } from '../utils/places';
import { usePageTitle } from '../hooks/usePageTitle';
import { useToast } from '../hooks/useToast';
import { findPost, newestPosts } from '../utils/blog';
import Section from '../components/Section/Section';
import Container from '../components/Container/Container';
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
            {isShown('blog.newsletter') && <Newsletter />}

            {isShown('blog.partners') && <Partners background="light" />}
            {isShown('blog.sisterConcerns') && <SisterConcerns background="white" />}
            {isShown('blog.paymentMethods') && <PaymentMethods background="light" />}
        </>
    );
}

function Post({ post }) {
    const { t } = useLanguage();
    const postComments = useComments(post.id);
    const [toast, showToast] = useToast();

    usePageTitle({
        bn: `${post.title.bn} | ${postPage.siteName.bn}`,
        en: `${post.title.en} | ${postPage.siteName.en}`,
    });

    return (
        <>
            <Section>
                <Container className="post-layout">
                    {/* Left: the post and the comments */}
                    <div id="post">
                        <PostArticle post={post} commentCount={postComments.comments?.length} />
                        <ShareLinks post={post} onCopy={() => showToast(t(postPage.linkCopied))} />
                        <AuthorBox post={post} />
                        <PostNavigation post={post} />
                        {isShown('blog.commentText') && <Comments postComments={postComments} showToast={showToast} />}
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
