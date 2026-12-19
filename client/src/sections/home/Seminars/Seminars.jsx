import { useLanguage } from '../../../context/LanguageContext';
import { seminars } from '../../../content/home/seminars';
import Section from '../../../blocks/Section/Section';
import Container from '../../../blocks/Container/Container';
import SectionTitle from '../../../blocks/SectionTitle/SectionTitle';
import Reveal from '../../../blocks/Reveal/Reveal';
import Button from '../../../blocks/Button/Button';
import ButtonRow from '../../../blocks/Button/ButtonRow';
import './Seminars.css';

export default function Seminars() {
    const { t } = useLanguage();

    return (
        <Section background="light" id="seminar">
            <Container>
                <SectionTitle title={t(seminars.title)} text={t(seminars.text)} />

                <Reveal className="seminar-box">
                    <table className="seminar-table">
                        <thead>
                            <tr>
                                {seminars.tableHeadings.map((heading, index) => (
                                    <th key={index}>{t(heading)}</th>
                                ))}
                            </tr>
                        </thead>
                        <tbody>
                            {seminars.rows.map((row, index) => (
                                <SeminarRow key={index} seminar={row} />
                            ))}
                        </tbody>
                    </table>
                </Reveal>

                <ButtonRow>
                    <Button link={seminars.allButton.link} color="outline">
                        {t(seminars.allButton.text)}
                    </Button>
                    <Button link={seminars.liveButton.link} color="red">
                        <span className="live-dot"></span>
                        {t(seminars.liveButton.text)}
                    </Button>
                </ButtonRow>
            </Container>
        </Section>
    );
}

function SeminarRow({ seminar }) {
    const { t } = useLanguage();

    return (
        <tr>
            <td>
                <b>{t(seminar.course)}</b>
            </td>
            <td>{t(seminar.date)}</td>
            <td>{t(seminar.time)}</td>
            <td>
                <span className={`venue ${seminar.venue}`}>{t(seminars.venueNames[seminar.venue])}</span>
            </td>
            <td>
                <Button link={seminar.link} size="small">
                    {t(seminars.registerText)}
                </Button>
            </td>
        </tr>
    );
}
