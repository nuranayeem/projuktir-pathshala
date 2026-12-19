import { useLanguage } from '../../../context/LanguageContext';
import { careerPaths } from '../../../content/home/careerPaths';
import Section from '../../../components/Section/Section';
import Container from '../../../components/Container/Container';
import Columns from '../../../components/Columns/Columns';
import SectionTitle from '../../../components/SectionTitle/SectionTitle';
import Reveal from '../../../components/Reveal/Reveal';
import IconBox from '../../../components/IconBox/IconBox';
import SmartLink from '../../../components/SmartLink/SmartLink';
import './CareerPaths.css';

export default function CareerPaths() {
    const { t } = useLanguage();

    return (
        <Section background="light">
            <Container>
                <SectionTitle title={t(careerPaths.title)} text={t(careerPaths.text)} />

                <Columns count={3}>
                    {careerPaths.paths.map((path, index) => (
                        <Reveal key={index} className="career-card" order={index}>
                            <span className="career-number">{t(path.number)}</span>
                            <IconBox icon={path.icon} color={path.color} />
                            <h3>{t(path.title)}</h3>
                            <p>{t(path.text)}</p>
                        </Reveal>
                    ))}

                    {careerPaths.freeCourses.map((course, index) => (
                        <Reveal key={index} className="career-card" order={index}>
                            <span className="free-label">{careerPaths.freeLabel}</span>
                            <IconBox icon={course.icon} color={course.color} />
                            <h3>{t(course.title)}</h3>
                            <p>{t(course.text)}</p>
                            <SmartLink link={course.link} className="career-link">
                                {t(careerPaths.freeLinkText)}
                                <i className="fa-solid fa-arrow-right"></i>
                            </SmartLink>
                        </Reveal>
                    ))}
                </Columns>
            </Container>
        </Section>
    );
}
