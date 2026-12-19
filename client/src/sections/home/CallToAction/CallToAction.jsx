import { useLanguage } from '../../../context/LanguageContext';
import { callToAction } from '../../../content/home/callToAction';
import Section from '../../../components/Section/Section';
import Container from '../../../components/Container/Container';
import Reveal from '../../../components/Reveal/Reveal';
import Button from '../../../components/Button/Button';
import ButtonRow from '../../../components/Button/ButtonRow';
import './CallToAction.css';

export default function CallToAction() {
    const { t } = useLanguage();

    return (
        <Section>
            <Container>
                <Reveal className="cta-box">
                    <h2>{t(callToAction.title)}</h2>
                    <p>{t(callToAction.text)}</p>

                    <ButtonRow>
                        <Button link={callToAction.courseButton.link} color="red">
                            {t(callToAction.courseButton.text)}
                        </Button>
                        <Button
                            link={callToAction.phoneButton.link}
                            color="white"
                            iconFirst="fa-solid fa-phone"
                        >
                            {t(callToAction.phoneButton.text)}
                        </Button>
                    </ButtonRow>
                </Reveal>
            </Container>
        </Section>
    );
}
