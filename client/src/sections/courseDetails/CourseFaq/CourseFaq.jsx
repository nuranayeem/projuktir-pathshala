import { useState } from 'react';
import { useLanguage } from '../../../context/LanguageContext';
import { courseFaq } from '../../../content/courseDetails/pageText';
import ContentBlock from '../../../components/ContentBlock/ContentBlock';
import FaqItem from '../../../components/FaqItem/FaqItem';
import './CourseFaq.css';

export default function CourseFaq({ course }) {
    const { t, toDigits } = useLanguage();
    const [openIndex, setOpenIndex] = useState(0); // the first answer is open at the start

    function getAnswer(item) {
        return t(item.answer)
            .replace('{months}', toDigits(course.months))
            .replace('{classes}', toDigits(course.classes));
    }

    return (
        <ContentBlock id="faq" icon="fa-solid fa-circle-question" title={t(courseFaq.title)}>
            <div className="course-faq">
                {courseFaq.items.map((item, index) => (
                    <FaqItem
                        key={index}
                        question={t(item.question)}
                        answer={getAnswer(item)}
                        isOpen={index === openIndex}
                        onClick={() => setOpenIndex(index === openIndex ? null : index)}
                    />
                ))}
            </div>
        </ContentBlock>
    );
}
