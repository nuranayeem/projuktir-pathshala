import { useLanguage } from '../../../context/LanguageContext';
import { latestBlog } from '../../../content/home/latestBlog';
import Section from '../../../components/Section/Section';
import Container from '../../../components/Container/Container';
import Columns from '../../../components/Columns/Columns';
import SectionTitle from '../../../components/SectionTitle/SectionTitle';
import Reveal from '../../../components/Reveal/Reveal';
import SmartLink from '../../../components/SmartLink/SmartLink';
import Button from '../../../components/Button/Button';
import ButtonRow from '../../../components/Button/ButtonRow';
import './LatestBlog.css';

export default function LatestBlog() {
    const { t } = useLanguage();

    return (
        <Section background="light" id="blog">
            <Container>
                <SectionTitle title={t(latestBlog.title)} />

                <Columns count={3}>
                    {latestBlog.posts.map((post, index) => (
                        <Reveal
                            key={index}
                            tag={SmartLink}
                            link={post.link}
                            className="blog-card"
                            order={index}
                        >
                            <div className={`blog-photo ${post.color}`}>
                                <img src={post.image} alt="" loading="lazy" />
                            </div>
                            <div className="blog-card-body">
                                <span className="blog-date">{t(post.date)}</span>
                                <h3>{t(post.title)}</h3>
                                <p>{t(post.text)}</p>
                            </div>
                        </Reveal>
                    ))}
                </Columns>

                <ButtonRow>
                    <Button link={latestBlog.button.link} icon="fa-solid fa-arrow-right">
                        {t(latestBlog.button.text)}
                    </Button>
                </ButtonRow>
            </Container>
        </Section>
    );
}
