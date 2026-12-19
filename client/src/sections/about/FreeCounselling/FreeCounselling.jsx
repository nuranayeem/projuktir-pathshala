import { useLanguage } from '../../../context/LanguageContext';
import { freeCounselling } from '../../../content/aboutPage';
import Section from '../../../components/Section/Section';
import Container from '../../../components/Container/Container';
import Reveal from '../../../components/Reveal/Reveal';
import Button from '../../../components/Button/Button';
import './FreeCounselling.css';

export default function FreeCounselling() {
    const { t } = useLanguage();
    const { phoneButton, courseButton } = freeCounselling;

    return (
        <Section>
            <Container>
                <Reveal className="counselling">
                    <div>
                        <h2>{t(freeCounselling.title)}</h2>
                        <p>{t(freeCounselling.text)}</p>
                    </div>
                    <div className="counselling-buttons">
                        <Button link={phoneButton.link} color="red" iconFirst="fa-solid fa-phone">
                            {t(phoneButton.text)}
                        </Button>
                        <Button link={courseButton.link} color="white" icon="fa-solid fa-arrow-right">
                            {t(courseButton.text)}
                        </Button>
                    </div>
                </Reveal>
            </Container>
        </Section>
    );
}
