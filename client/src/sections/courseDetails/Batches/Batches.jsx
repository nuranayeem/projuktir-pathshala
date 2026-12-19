import { useLanguage } from '../../../context/LanguageContext';
import { batches, pageText } from '../../../content/courseDetails/pageText';
import { findType, isSelfPaced } from '../../../utils/courses';
import Button from '../../../components/Button/Button';
import ContentBlock from '../../../components/ContentBlock/ContentBlock';
import './Batches.css';

export default function Batches({ course, onBook, onEnroll }) {
    const { t } = useLanguage();
    const selfPaced = isSelfPaced(course);

    return (
        <ContentBlock
            id="batches"
            icon="fa-solid fa-calendar-check"
            title={t(batches.title)}
            text={t(selfPaced ? batches.selfPaced.text : batches.text)}
        >
            <div className="batches">
                {selfPaced && <SelfPacedBatch course={course} onEnroll={onEnroll} />}
                {!selfPaced &&
                    batches.list.map((batch) => (
                        <Batch key={batch.id} batch={batch} course={course} onBook={() => onBook(batch)} />
                    ))}
            </div>
        </ContentBlock>
    );
}

function Batch({ batch, course, onBook }) {
    const { t, formatNumber } = useLanguage();
    const takenSeats = 100 - (batch.seatsLeft / batch.seats) * 100; // percent

    return (
        <div className="batch">
            <span className={`course-type ${batch.type}`}>
                {batch.type === 'offline' && <i className="fa-solid fa-school"></i>}
                {t(batch.name)}
            </span>
            <h3>{t(batch.title)}</h3>

            <ul>
                <li>
                    <i className="fa-regular fa-calendar"></i>
                    {t(batches.startText)}: <b>{t(batch.startDate)}</b>
                </li>
                <li>
                    <i className="fa-regular fa-clock"></i>
                    {t(batch.time)}
                </li>
                <li>
                    <i className="fa-solid fa-tag"></i>
                    <b>৳{formatNumber(course.price + batch.extraPrice)}</b>
                </li>
            </ul>

            <div className="batch-seats">
                <span>
                    <b>{formatNumber(batch.seatsLeft)}</b> {t(batches.seatsLeftText)}
                </span>
                <span>
                    {formatNumber(batch.seats)} {t(batches.seatsTotalText)}
                </span>
            </div>
            <div className="batch-seats-bar">
                <span style={{ width: `${takenSeats}%` }}></span>
            </div>

            <Button color={batch.id === 'online' ? 'red' : 'primary'} onClick={onBook}>
                {t(batches.bookText)}
            </Button>
        </div>
    );
}

/* Recorded and free courses start at any time */
function SelfPacedBatch({ course, onEnroll }) {
    const { t, formatNumber } = useLanguage();
    const { selfPaced } = batches;
    const type = findType(course.type);

    return (
        <div className="batch">
            <span className={`course-type ${course.type}`}>
                <i className={type.icon}></i>
                {t(type.name)}
            </span>
            <h3>{t(selfPaced.title)}</h3>

            <ul>
                <li>
                    <i className="fa-solid fa-play"></i>
                    {t(selfPaced.start)}
                </li>
                <li>
                    <i className="fa-solid fa-infinity"></i>
                    {t(selfPaced.access)}
                </li>
                <li>
                    <i className="fa-solid fa-tag"></i>
                    <b>{course.price === 0 ? t(pageText.free) : `৳${formatNumber(course.price)}`}</b>
                </li>
            </ul>

            <Button color="red" onClick={onEnroll}>
                {t(selfPaced.button)}
            </Button>
        </div>
    );
}
