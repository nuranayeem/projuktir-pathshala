import { useLanguage } from '../../../context/LanguageContext';
import { curriculum, pageText } from '../../../content/sections';
import Button from '../../../components/Button/Button';
import Collapse from '../../../components/Collapse/Collapse';
import Video from '../../../components/Video/Video';

/* A free lesson opens a video, a locked one asks to enroll */
export default function Lesson({ title, number, video, photo, isFree, isOpen, onClick, onEnroll }) {
    const { t, toDigits } = useLanguage();

    return (
        <div className={`lesson ${isFree ? 'free' : 'locked'} ${isOpen ? 'open' : ''}`}>
            <button type="button" className="lesson-heading" aria-expanded={isOpen} onClick={onClick}>
                <span className="lesson-icon">
                    <i className={isFree ? 'fa-solid fa-play' : 'fa-solid fa-lock'}></i>
                </span>
                <span className="lesson-title">
                    <b>{title}</b>
                    <small>
                        {t(curriculum.classes)} {toDigits(number)} · {t(curriculum.videoClass)}
                    </small>
                </span>
                <span className={isFree ? 'lesson-tag' : 'lesson-tag locked'}>
                    {t(isFree ? curriculum.freePreview : curriculum.locked)}
                </span>
                <i className="fa-solid fa-chevron-down lesson-arrow"></i>
            </button>

            <Collapse isOpen={isOpen}>
                {isFree ? (
                    <div className="lesson-video">
                        <Video video={video} poster={photo} title={title} />
                    </div>
                ) : (
                    <div className="lesson-locked">
                        <i className="fa-solid fa-lock"></i>
                        <div>
                            <b>{t(curriculum.lockedTitle)}</b>
                            <p>{t(curriculum.lockedText)}</p>
                        </div>
                        <Button color="red" onClick={onEnroll}>
                            {t(pageText.enroll)}
                        </Button>
                    </div>
                )}
            </Collapse>
        </div>
    );
}
