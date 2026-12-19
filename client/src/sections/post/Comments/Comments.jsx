import { useState } from 'react';
import { useLanguage } from '../../../context/LanguageContext';
import { commentText } from '../../../content/blog/comments';
import Comment from './Comment';
import CommentForm from './CommentForm';
import './Comments.css';

/* postComments  from useComments(), kept in PostPage.jsx */
export default function Comments({ postComments, showToast }) {
    const { t, toDigits } = useLanguage();
    const [newId, setNewId] = useState(null); // the comment that was just written
    const [replyTo, setReplyTo] = useState(null); // whom the visitor answers

    const comments = postComments.comments || [];
    const ownComments = comments.filter((comment) => comment.isMine).reverse();
    const otherComments = comments.filter((comment) => !comment.isMine && !comment.replyTo);

    async function addComment(form) {
        const comment = await postComments.addComment(form);
        setNewId(comment.id);
        showToast(t(commentText.posted));
    }

    async function removeComment(id) {
        try {
            await postComments.removeComment(id);
            showToast(t(commentText.removed));
        } catch (error) {
            showToast(t(error.text));
        }
    }

    async function toggleLike(comment) {
        try {
            await postComments.toggleLike(comment);
        } catch (error) {
            showToast(t(error.text));
        }
    }

    return (
        <section className="comments" id="comments">
            <h3 className="comments-title">
                <i className="fa-regular fa-comments"></i> {t(commentText.title)}{' '}
                <span>{toDigits(comments.length)}</span>
            </h3>

            <div className="comments-list">
                {ownComments.map((comment) => (
                    <div key={comment.id} className="comment-thread">
                        <Comment
                            comment={comment}
                            type="mine"
                            isNew={comment.id === newId}
                            onLike={() => toggleLike(comment)}
                            onReply={() => setReplyTo({ name: t(comment.name) })}
                            onRemove={() => removeComment(comment.id)}
                        />
                    </div>
                ))}

                {otherComments.map((comment) => (
                    <div key={comment.id} className="comment-thread">
                        <Comment
                            comment={comment}
                            onLike={() => toggleLike(comment)}
                            onReply={() => setReplyTo({ name: t(comment.name) })}
                        />
                        {comments
                            .filter((reply) => reply.replyTo === comment.id)
                            .map((reply) => (
                                <Comment
                                    key={reply.id}
                                    comment={reply}
                                    type="reply"
                                    onLike={() => toggleLike(reply)}
                                />
                            ))}
                    </div>
                ))}
            </div>

            <CommentForm
                replyTo={replyTo}
                onSend={addComment}
                onWrong={(error) => error && showToast(t(error.text))}
            />
        </section>
    );
}
