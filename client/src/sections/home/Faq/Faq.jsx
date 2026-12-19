import { useState } from 'react';
import { useLanguage } from '../../../context/LanguageContext';
import { faq } from '../../../content/home/faq';
import Section from '../../../blocks/Section/Section';
import Container from '../../../blocks/Container/Container';
import SectionTitle from '../../../blocks/SectionTitle/SectionTitle';
import './Faq.css';

const half = Math.ceil(faq.items.length / 2);
const leftItems = faq.items.slice(0, half);
const rightItems = faq.items.slice(half);

export default function Faq() {
    const { t } = useLanguage();
    const [openItem, setOpenItem] = useState(faq.items[0]); // the first answer is open at the start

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
                                    item={item}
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

function FaqItem({ item, isOpen, onClick }) {
    const { t } = useLanguage();

    return (
        <div className={isOpen ? 'faq-item open' : 'faq-item'}>
            <button type="button" className="faq-question" aria-expanded={isOpen} onClick={onClick}>
                {t(item.question)}
                <i className="fa-solid fa-plus"></i>
            </button>
            <div className="faq-answer">
                <div>
                    <p>{t(item.answer)}</p>
                </div>
            </div>
        </div>
    );
}
