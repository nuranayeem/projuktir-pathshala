import { useLanguage } from '../../../context/LanguageContext';
import { liveClass } from '../../../content/home/liveClass';
import Section from '../../../components/Section/Section';
import Container from '../../../components/Container/Container';
import Reveal from '../../../components/Reveal/Reveal';
import Chips from '../../../components/Chips/Chips';
import Button from '../../../components/Button/Button';
import './LiveClass.css';

export default function LiveClass() {
    const { t } = useLanguage();

    return (
        <Section>
            <Container>
                <Reveal className="live-class-box">
                    <div>
                        <h2>{t(liveClass.title)}</h2>
                        <p>{t(liveClass.text)}</p>
                        <Chips items={liveClass.chips} onDark />
                    </div>
                    <Button link={liveClass.button.link} color="white" icon="fa-solid fa-arrow-right">
                        {t(liveClass.button.text)}
                    </Button>
                </Reveal>
            </Container>
        </Section>
    );
}
