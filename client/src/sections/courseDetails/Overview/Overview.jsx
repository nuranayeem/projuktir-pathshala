import { useLanguage } from '../../../context/LanguageContext';
import { overview } from '../../../content/courseDetails/pageText';
import { categoryDetails } from '../../../content/courseDetails/categoryDetails';
import ContentBlock from '../../../components/ContentBlock/ContentBlock';
import IconBox from '../../../components/IconBox/IconBox';
import ToolLogo from '../../../components/ToolLogo/ToolLogo';
import VideoPlayer from '../../../components/VideoPlayer/VideoPlayer';
import './Overview.css';

export default function Overview({ course }) {
    const { t } = useLanguage();
    const details = categoryDetails[course.category];

    return (
        <ContentBlock id="overview" icon="fa-solid fa-circle-play" title={t(overview.title)}>
            <VideoPlayer
                className="overview-video"
                video={overview.video}
                photo={course.image}
                title={t(overview.title)}
                tag={t(overview.videoTag)}
            >
                <span className="overview-video-text">
                    <b>{course.title}</b>
                    <small>{t(overview.videoText)}</small>
                </span>
                <span className="overview-video-length">
                    <i className="fa-regular fa-clock"></i> {t(overview.videoLength)}
                </span>
            </VideoPlayer>

            <h2 className="line-above">
                <i className="fa-solid fa-lightbulb"></i>
                {t(overview.learnTitle)}
            </h2>
            <ul className="learn-list">
                {details.learn.map((item, index) => (
                    <li key={index}>
                        <i className="fa-solid fa-circle-check"></i>
                        {t(item)}
                    </li>
                ))}
            </ul>

            <div className="benefits">
                {overview.benefits.map((benefit) => (
                    <div key={benefit.icon} className="benefit">
                        <IconBox icon={benefit.icon} color={benefit.color} />
                        <div>
                            <b>{t(benefit.title)}</b>
                            <small>{t(benefit.text)}</small>
                        </div>
                    </div>
                ))}
            </div>

            <p className="tools-title">{t(overview.toolsTitle)}</p>
            <div className="tools">
                {details.tools.map((tool) => (
                    <span key={tool}>
                        <ToolLogo name={tool} />
                        {tool}
                    </span>
                ))}
            </div>
        </ContentBlock>
    );
}
