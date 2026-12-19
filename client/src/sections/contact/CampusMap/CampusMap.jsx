import { useLanguage } from '../../../context/LanguageContext';
import { campusMap } from '../../../content/contactPage';
import Section from '../../../components/Section/Section';
import Container from '../../../components/Container/Container';
import SectionTitle from '../../../components/SectionTitle/SectionTitle';
import Button from '../../../components/Button/Button';
import './CampusMap.css';

export default function CampusMap() {
    const { t } = useLanguage();

    return (
        <Section id="map">
            <Container>
                <SectionTitle title={t(campusMap.title)} text={t(campusMap.text)} />

                <div className="campus-map">
                    <iframe
                        title={t(campusMap.title)}
                        src={campusMap.map}
                        loading="lazy"
                        referrerPolicy="no-referrer-when-downgrade"
                        allowFullScreen
                    ></iframe>
                    <div className="campus-map-card">
                        <span className="campus-map-icon">
                            <i className="fa-solid fa-location-dot"></i>
                        </span>
                        <h4>{t(campusMap.name)}</h4>
                        <p>{t(campusMap.address)}</p>
                        <Button link={campusMap.button.link} icon="fa-solid fa-diamond-turn-right">
                            {t(campusMap.button.text)}
                        </Button>
                    </div>
                </div>
            </Container>
        </Section>
    );
}
