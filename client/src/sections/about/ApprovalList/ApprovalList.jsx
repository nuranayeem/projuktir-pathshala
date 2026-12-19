import { useLanguage } from '../../../context/LanguageContext';
import { approvalList } from '../../../content/aboutPage';
import Section from '../../../blocks/Section/Section';
import Container from '../../../blocks/Container/Container';
import SectionTitle from '../../../blocks/SectionTitle/SectionTitle';
import Reveal from '../../../blocks/Reveal/Reveal';
import './ApprovalList.css';

export default function ApprovalList() {
    const { t } = useLanguage();

    return (
        <Section background="light">
            <Container>
                <Reveal>
                    <SectionTitle title={t(approvalList.title)} text={t(approvalList.text)} />
                </Reveal>

                <Reveal tag="ul" className="approval-list">
                    {approvalList.logos.map((logo, index) => (
                        <li key={index}>
                            <span>
                                <img src={logo.image} alt="" loading="lazy" />
                            </span>
                            <b>{t(logo.name)}</b>
                        </li>
                    ))}
                </Reveal>
            </Container>
        </Section>
    );
}
