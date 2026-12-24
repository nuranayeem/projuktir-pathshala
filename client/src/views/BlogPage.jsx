'use client';

import { useSearchParams } from '../router/router';
import { useLanguage } from '../context/LanguageContext';
import { blogPage } from '../content/sections';
import { getDescription, isShown } from '../utils/places';
import { usePageTitle } from '../hooks/usePageTitle';
import { filterPosts } from '../utils/blog';
import Section from '../components/Section/Section';
import Container from '../components/Container/Container';
import PageTitle from '../components/PageTitle/PageTitle';
import BlogCategories from '../sections/blog/BlogCategories/BlogCategories';
import FeaturedPost from '../sections/blog/FeaturedPost/FeaturedPost';
import PostList from '../sections/blog/PostList/PostList';
import BlogSidebar from '../sections/blog/BlogSidebar/BlogSidebar';
import CategoryList from '../sections/blog/BlogSidebar/CategoryList';
import Newsletter from '../sections/blog/Newsletter/Newsletter';
import Partners from '../sections/shared/Partners/Partners';
import SisterConcerns from '../sections/shared/SisterConcerns/SisterConcerns';
import PaymentMethods from '../sections/shared/PaymentMethods/PaymentMethods';
import './BlogPage.css';

/* /blog                  all posts
   /blog?category=design  posts of one category
   /blog?search=SEO       posts with a tag or a word */
export default function BlogPage() {
    const { t } = useLanguage();
    const [address, setAddress] = useSearchParams();
    usePageTitle(blogPage.pageTitle, getDescription('blog'));

    const category = address.get('category') || '';
    const search = address.get('search') || '';
    const isFiltered = category !== '' || search !== '';

    const posts = filterPosts(category, search);
    const featuredPost = isFiltered ? null : posts.find((post) => post.isFeatured);

    function showCategory(id) {
        setAddress(id ? { category: id } : {}, { replace: true });
    }

    return (
        <>
            <Section background="light" className="blog-page">
                <Container>
                    <PageTitle title={t(blogPage.title)} />
                    <BlogCategories activeId={search ? null : category} onChange={showCategory} />
                    {featuredPost && <FeaturedPost post={featuredPost} />}

                    <div className="blog-layout">
                        <PostList
                            posts={posts.filter((post) => post !== featuredPost)}
                            count={posts.length}
                            onShowAll={() => showCategory('')}
                        />
                        <BlogSidebar topBoxes={<CategoryList activeId={category} />} />
                    </div>
                </Container>
            </Section>
            {isShown('blog.newsletter') && <Newsletter />}

            {isShown('blog.partners') && <Partners background="light" />}
            {isShown('blog.sisterConcerns') && <SisterConcerns background="white" />}
            {isShown('blog.paymentMethods') && <PaymentMethods background="light" />}
        </>
    );
}
