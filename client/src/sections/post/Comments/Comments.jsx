import { useState } from 'react';
import { useLanguage } from '../../../context/LanguageContext';
import { commentText } from '../../../content/blog/comments';
import { countComments, getSampleComments, readLikes, saveLikes } from '../../../utils/comments';
import Comment from './Comment';
import CommentForm from './CommentForm';
import './Comments.css';

/* ownComments  the comments this visitor wrote, kept in PostPage.jsx
   onChange     gets the new list when one is added or removed */
export default function Comments({ post, ownComments, onChange, showToast }) {
    const { t, toDigits } = useLanguage();
    const [likes, setLikes] = useState(readLikes);
    const [newId, setNewId] = useState(null); // the comment that was just written
    const [replyTo, setReplyTo] = useState(null); // whom the visitor answers

    function addComment({ name, text }) {
        const comment = { id: `u${Date.now()}`, name, text, time: Date.now() };
        onChange([...ownComments, comment]);
        setNewId(comment.id);
        showToast(t(commentText.posted));
    }

    function removeComment(id) {
        onChange(ownComments.filter((comment) => comment.id !== id));
        showToast(t(commentText.removed));
    }

    function toggleLike(id) {
        const key = `${post.id}:${id}`;
        const newLikes = likes.includes(key) ? likes.filter((like) => like !== key) : [...likes, key];
        setLikes(newLikes);
        saveLikes(newLikes);
    }

    /* What every comment needs */
    function getProps(comment) {
        return {
            comment,
            isLiked: likes.includes(`${post.id}:${comment.id}`),
            onLike: () => toggleLike(comment.id),
        };
    }

    return (
        <section className="comments" id="comments">
            <h3 className="comments-title">
                <i className="fa-regular fa-comments"></i> {t(commentText.title)}{' '}
                <span>{toDigits(countComments(ownComments))}</span>
            </h3>

            <div className="comments-list">
                {[...ownComments].reverse().map((comment) => (
                    <div key={comment.id} className="comment-thread">
                        <Comment
                            {...getProps(comment)}
                            type="mine"
                            isNew={comment.id === newId}
                            onReply={() => setReplyTo({ name: comment.name })}
                            onRemove={() => removeComment(comment.id)}
                        />
                    </div>
                ))}

                {getSampleComments(post).map((comment) => (
                    <div key={comment.id} className="comment-thread">
                        <Comment
                            {...getProps(comment)}
                            onReply={() => setReplyTo({ name: t(comment.name) })}
                        />
                        {comment.reply && <Comment {...getProps(comment.reply)} type="reply" />}
                    </div>
                ))}
            </div>

            <CommentForm replyTo={replyTo} onSend={addComment} />
        </section>
    );
}
