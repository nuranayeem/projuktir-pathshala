import { useLanguage } from '../../../context/LanguageContext';
import { categories } from '../../../content/home/categories';
import Section from '../../../blocks/Section/Section';
import Container from '../../../blocks/Container/Container';
import Columns from '../../../blocks/Columns/Columns';
import SectionTitle from '../../../blocks/SectionTitle/SectionTitle';
import SmartLink from '../../../blocks/SmartLink/SmartLink';
import Reveal from '../../../blocks/Reveal/Reveal';
import IconBox from '../../../blocks/IconBox/IconBox';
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
