import { useState } from 'react';
import { useLanguage } from '../../../context/LanguageContext';
import { faq } from '../../../content/sections';
import Section from '../../../components/Section/Section';
import Container from '../../../components/Container/Container';
import SectionTitle from '../../../components/SectionTitle/SectionTitle';
import FaqItem from '../../../components/FaqItem/FaqItem';
import './Faq.css';

export default function Faq() {
    const { t } = useLanguage();
    const [openItem, setOpenItem] = useState(null); // all answers are closed at the start

    const half = Math.ceil(faq.items.length / 2);
    const leftItems = faq.items.slice(0, half);
    const rightItems = faq.items.slice(half);

    function toggleItem(item) {
        setOpenItem(item === openItem ? null : item);
    }

    return (
        <Section background="light">
            <Container>
                <SectionTitle title={t(faq.title)} text={t(faq.text)} />

                <div className="faq">
                    {[leftItems, rightItems].map((items, index) => (
                        <div key={index} className="faq-column">
                            {items.map((item) => (
                                <FaqItem
                                    key={t(item.question)}
                                    question={t(item.question)}
                                    answer={t(item.answer)}
                                    isOpen={item === openItem}
                                    onClick={() => toggleItem(item)}
                                />
                            ))}
                        </div>
                    ))}
                </div>
            </Container>
        </Section>
    );
}
