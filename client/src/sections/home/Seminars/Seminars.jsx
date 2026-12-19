import { useNow } from '../../../context/BrowserContext';
import { useLanguage } from '../../../context/LanguageContext';
import { seminars as text } from '../../../content/sections';
import { seminars } from '../../../content/siteData';
import { getClock, getDayName, getDayText } from '../../../utils/dates';
import { isSeminarOver } from '../../../utils/seminars';
import Section from '../../../components/Section/Section';
import Container from '../../../components/Container/Container';
import SectionTitle from '../../../components/SectionTitle/SectionTitle';
import Reveal from '../../../components/Reveal/Reveal';
import Button from '../../../components/Button/Button';
import ButtonRow from '../../../components/Button/ButtonRow';
import SeminarButton from '../../../components/SeminarButton/SeminarButton';
import './Seminars.css';

export default function Seminars() {
    const { t } = useLanguage();

    return (
        <Section background="light" id="seminar">
            <Container>
                <SectionTitle title={t(text.title)} text={t(text.text)} />

                <Reveal className="seminar-box">
                    <table className="seminar-table">
                        <thead>
                            <tr>
                                {text.tableHeadings.map((heading, index) => (
                                    <th key={index}>{t(heading)}</th>
                                ))}
                            </tr>
                        </thead>
                        <tbody>
                            {seminars.map((seminar) => (
                                <SeminarRow key={seminar.id} seminar={seminar} />
                            ))}
                        </tbody>
                    </table>
                </Reveal>

                <ButtonRow>
                    <Button link={text.allButton.link} color="outline">
                        {t(text.allButton.text)}
                    </Button>
                    <Button link={text.liveButton.link} color="red">
                        <span className="live-dot"></span>
                        {t(text.liveButton.text)}
                    </Button>
                </ButtonRow>
            </Container>
        </Section>
    );
}

function SeminarRow({ seminar }) {
    const { t } = useLanguage();
    const date = new Date(seminar.date);
    const isOver = isSeminarOver(seminar, useNow());

    return (
        <tr>
            <td>
                <b>{t(seminar.topic)}</b>
            </td>
            <td>
                {t(getDayName(date))}, {t(getDayText(date))}
            </td>
            <td>{t(getClock(date))}</td>
            <td>
                <span className={`venue ${seminar.venue}`}>{t(text.venueNames[seminar.venue])}</span>
            </td>
            <td>
                <SeminarButton seminar={seminar} size="small" color={isOver ? 'soft' : 'primary'}>
                    {t(isOver ? text.detailsText : text.registerText)}
                </SeminarButton>
            </td>
        </tr>
    );
}
