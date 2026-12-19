import { useEffect, useRef } from 'react';
import { useLanguage } from '../../../context/LanguageContext';
import { commentText } from '../../../content/blog/comments';
import { getFirstLetter } from '../../../utils/account';
import { getNameColor } from '../../../utils/comments';
import { getDateText } from '../../../utils/dates';

/* type      "mine" for a comment of this visitor, "reply" for an answer of the author (optional)
   isNew     just written: the page moves to it and it is green for a moment
   onReply   no reply button without it
   onRemove  no remove button without it */
export default function Comment({ comment, type = '', isNew = false, isLiked, onLike, onReply, onRemove }) {
    const { t, toDigits } = useLanguage();
    const ref = useRef(null);
    const name = t(comment.name);
    const likes = (comment.likes || 0) + (isLiked ? 1 : 0);

    useEffect(() => {
        if (isNew) ref.current.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }, [isNew]);

    function getTimeText() {
        const minutes = Math.floor((Date.now() - comment.time) / 60000);

        if (minutes < 1) return t(commentText.justNow);
        if (minutes < 60) return `${toDigits(minutes)} ${t(commentText.minutesAgo)}`;
        if (minutes < 24 * 60) return `${toDigits(Math.floor(minutes / 60))} ${t(commentText.hoursAgo)}`;
        return t(getDateText(comment.time));
    }

    return (
        <div ref={ref} className={`comment ${type} ${isNew ? 'new' : ''}`}>
            <div className="comment-photo">
                {comment.image ? (
                    <img src={comment.image} alt="" />
                ) : (
                    <span style={{ background: getNameColor(name) }}>{getFirstLetter(name)}</span>
                )}
            </div>

            <div className="comment-body">
                <div className="comment-top">
                    <b>{name}</b>
                    {type && (
                        <span className="comment-badge">
                            {t(type === 'mine' ? commentText.you : commentText.author)}
                        </span>
                    )}
                    <time>{getTimeText()}</time>
                </div>
                <p>{t(comment.text)}</p>

                <div className="comment-buttons">
                    <button type="button" className={isLiked ? 'active' : ''} onClick={onLike}>
                        <i className={isLiked ? 'fa-solid fa-thumbs-up' : 'fa-regular fa-thumbs-up'}></i>{' '}
                        {t(commentText.like)} {likes > 0 && <em>{toDigits(likes)}</em>}
                    </button>
                    {onReply && (
                        <button type="button" onClick={onReply}>
                            <i className="fa-solid fa-reply"></i> {t(commentText.reply)}
                        </button>
                    )}
                    {onRemove && (
                        <button type="button" className="comment-remove" onClick={onRemove}>
                            <i className="fa-regular fa-trash-can"></i> {t(commentText.remove)}
                        </button>
                    )}
                </div>
            </div>
        </div>
    );
}
