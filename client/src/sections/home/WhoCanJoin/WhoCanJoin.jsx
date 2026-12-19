import { useLanguage } from '../../../context/LanguageContext';
import { whoCanJoin } from '../../../content/home/whoCanJoin';
import Section from '../../../components/Section/Section';
import Container from '../../../components/Container/Container';
import Chips from '../../../components/Chips/Chips';
import TickList from '../../../components/TickList/TickList';
import Reveal from '../../../components/Reveal/Reveal';
import Button from '../../../components/Button/Button';
import './WhoCanJoin.css';

export default function WhoCanJoin() {
    const { t } = useLanguage();

    return (
        <Section>
            <Container className="join-container">
                {/* Left: text */}
                <div>
                    <h2 className="join-title">{t(whoCanJoin.title)}</h2>
                    <p className="join-text">{t(whoCanJoin.text)}</p>
                    <Chips items={whoCanJoin.people} />
                </div>

                {/* Right: white box */}
                <Reveal className="requirements-box">
                    <h3>
                        <i className="fa-solid fa-list-check"></i> {t(whoCanJoin.requirementsTitle)}
                    </h3>
                    <TickList color="blue">
                        {whoCanJoin.requirements.map((item, index) => (
                            <li key={index}>{t(item)}</li>
                        ))}
                    </TickList>
                    <Button link={whoCanJoin.button.link} iconFirst="fa-solid fa-phone">
                        {t(whoCanJoin.button.text)}
                    </Button>
                </Reveal>
            </Container>
        </Section>
    );
}
