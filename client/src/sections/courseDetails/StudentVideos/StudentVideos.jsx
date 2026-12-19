import { useLanguage } from '../../../context/LanguageContext';
import { studentVideos } from '../../../content/sections';
import VideoPlayer from '../../../components/VideoPlayer/VideoPlayer';
import './StudentVideos.css';

export default function StudentVideos() {
    const { t } = useLanguage();

    return (
        <div className="student-videos">
            {studentVideos.list.map((item, index) => (
                <VideoPlayer
                    key={index}
                    className="student-video"
                    video={item.video}
                    photo={item.image}
                    title={t(item.title)}
                >
                    <span className="student-video-text">
                        <b>{t(item.title)}</b>
                        <small>
                            <i className="fa-regular fa-clock"></i> {t(item.length)}
                        </small>
                    </span>
                </VideoPlayer>
            ))}
        </div>
    );
}
