import { useLanguage } from '../../../context/LanguageContext';
import { postPage } from '../../../content/blog/pageText';
import { getRelatedPosts } from '../../../utils/blog';
import Section from '../../../components/Section/Section';
import Container from '../../../components/Container/Container';
import SectionTitle from '../../../components/SectionTitle/SectionTitle';
import PostCard from '../../../components/PostCard/PostCard';
import Button from '../../../components/Button/Button';
import ButtonRow from '../../../components/Button/ButtonRow';

export default function RelatedPosts({ post }) {
    const { t } = useLanguage();

    return (
        <Section background="light" className="related-posts">
            <Container>
                <SectionTitle title={t(postPage.relatedPosts)} />
                <div className="post-grid three">
                    {getRelatedPosts(post).map((item, index) => (
                        <PostCard key={item.id} post={item} order={index} />
                    ))}
                </div>
                <ButtonRow>
                    <Button link="/blog" color="outline" iconFirst="fa-solid fa-arrow-left">
                        {t(postPage.backToBlog)}
                    </Button>
                </ButtonRow>
            </Container>
        </Section>
    );
}
