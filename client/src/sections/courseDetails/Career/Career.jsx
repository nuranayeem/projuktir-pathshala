import { useLanguage } from '../../../context/LanguageContext';
import { career, logo } from '../../../content/sections';
import { getCourseDetails } from '../../../utils/courses';
import ContentBlock from '../../../components/ContentBlock/ContentBlock';
import './Career.css';

/* Jobs after the course, and the certificate */
export default function Career({ course }) {
    const { t } = useLanguage();

    return (
        <ContentBlock icon="fa-solid fa-briefcase" title={t(career.title)} text={t(career.text)}>
            <div className="career-jobs">
                {getCourseDetails(course).jobs.map((job, index) => (
                    <span key={index}>
                        <i className="fa-solid fa-user-tie"></i>
                        {t(job)}
                    </span>
                ))}
            </div>

            <div className="certificate">
                <div className="certificate-paper">
                    <div>
                        <img src={logo.image} alt="" />
                        <b>{t(career.certificateLabel)}</b>
                        <small>{course.title}</small>
                    </div>
                </div>
                <div>
                    <h3>{t(career.certificateTitle)}</h3>
                    <p>{t(career.certificateText)}</p>
                </div>
            </div>
        </ContentBlock>
    );
}
