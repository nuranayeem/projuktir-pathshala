import { useLanguage } from '../../../context/LanguageContext';
import { approvalList } from '../../../content/aboutPage';
import Section from '../../../components/Section/Section';
import Container from '../../../components/Container/Container';
import SectionTitle from '../../../components/SectionTitle/SectionTitle';
import Reveal from '../../../components/Reveal/Reveal';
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
