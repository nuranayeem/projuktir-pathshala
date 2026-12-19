import { useLanguage } from '../../../context/LanguageContext';
import { postPage } from '../../../content/blog/pageText';
import { getRelatedPosts } from '../../../utils/blog';
import Section from '../../../blocks/Section/Section';
import Container from '../../../blocks/Container/Container';
import SectionTitle from '../../../blocks/SectionTitle/SectionTitle';
import PostCard from '../../../blocks/PostCard/PostCard';
import Button from '../../../blocks/Button/Button';
import ButtonRow from '../../../blocks/Button/ButtonRow';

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
