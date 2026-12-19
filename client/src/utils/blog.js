import { blogCategories, popularPosts } from '../content/sections';
import { blogPosts, whenFilled } from '../content/siteData';
import { findMentor } from './mentors';

/* All posts, the newest one first */
export const newestPosts = [];
whenFilled(() => {
    const sorted = [...blogPosts].sort((a, b) => b.date.localeCompare(a.date));
    newestPosts.splice(0, newestPosts.length, ...sorted);
});

export function findPost(id) {
    return blogPosts.find((post) => post.id === id);
}

export function findPostCategory(id) {
    return blogCategories.find((category) => category.id === id);
}

export function findAuthor(post) {
    return findMentor(post.author);
}

export function postLink(post) {
    return `/blog/${post.id}`;
}

export function categoryLink(categoryId) {
    return `/blog?category=${categoryId}`;
}

export function tagLink(tag) {
    return `/blog?search=${encodeURIComponent(tag)}`;
}

export function countPosts(categoryId) {
    return blogPosts.filter((post) => post.category === categoryId).length;
}

/* Posts of one category, or posts with the searched words. Both can be empty. */
export function filterPosts(categoryId, search) {
    const words = search.toLowerCase();

    return newestPosts.filter((post) => {
        if (categoryId && post.category !== categoryId) return false;

        const category = findPostCategory(post.category);
        const texts = [post.title, post.excerpt, category.name, ...post.tags];
        return texts.some((text) => `${text.bn} ${text.en}`.toLowerCase().includes(words));
    });
}

/* Posts for the "Popular posts" box, without the post that is open */
export function getPopularPosts(openPostId) {
    return popularPosts
        .filter((id) => id !== openPostId)
        .map(findPost)
        .filter(Boolean) // a post can be deleted from the database
        .slice(0, 4);
}

/* Three more posts: first from the same category */
export function getRelatedPosts(post) {
    const others = newestPosts.filter((item) => item !== post);
    const sameCategory = others.filter((item) => item.category === post.category);
    const otherCategories = others.filter((item) => item.category !== post.category);

    return [...sameCategory, ...otherCategories].slice(0, 3);
}

/* The first tags of all posts, each tag once */
export function getPopularTags(count) {
    const tags = new Map();
    blogPosts.forEach((post) => post.tags.forEach((tag) => tags.set(tag.bn, tags.get(tag.bn) || tag)));

    return [...tags.values()].slice(0, count);
}
