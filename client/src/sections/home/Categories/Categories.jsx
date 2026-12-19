import { useLanguage } from '../../../context/LanguageContext';
import { categories } from '../../../content/home/categories';
import Section from '../../../components/Section/Section';
import Container from '../../../components/Container/Container';
import Columns from '../../../components/Columns/Columns';
import SectionTitle from '../../../components/SectionTitle/SectionTitle';
import SmartLink from '../../../components/SmartLink/SmartLink';
import Reveal from '../../../components/Reveal/Reveal';
import IconBox from '../../../components/IconBox/IconBox';
import './Categories.css';

export default function Categories() {
    const { t } = useLanguage();

    return (
        <Section>
            <Container>
                <SectionTitle title={t(categories.title)} text={t(categories.text)} />

                <Columns count={4}>
                    {categories.cards.map((card, index) => (
                        <Reveal
                            key={index}
                            tag={SmartLink}
                            link={card.link}
                            className={`category-card ${card.color}`}
                            order={index}
                        >
                            <IconBox icon={card.icon} color={card.color} />
                            <span className="category-count">{t(card.courseCount)}</span>
                            <h3>{t(card.title)}</h3>
                            <span className="category-link">
                                {t(categories.linkText)}
                                <i className="fa-solid fa-arrow-right"></i>
                            </span>
                        </Reveal>
                    ))}
                </Columns>
            </Container>
        </Section>
    );
}
