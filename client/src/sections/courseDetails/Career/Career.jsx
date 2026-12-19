import { useLanguage } from '../../../context/LanguageContext';
import { career } from '../../../content/courseDetails/pageText';
import { categoryDetails } from '../../../content/courseDetails/categoryDetails';
import { logo } from '../../../content/site';
import ContentBlock from '../../../components/ContentBlock/ContentBlock';
import './Career.css';

/* Jobs after the course, and the certificate */
export default function Career({ course }) {
    const { t } = useLanguage();

    return (
        <ContentBlock icon="fa-solid fa-briefcase" title={t(career.title)} text={t(career.text)}>
            <div className="career-jobs">
                {categoryDetails[course.category].jobs.map((job, index) => (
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
                        <b>CERTIFICATE</b>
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
