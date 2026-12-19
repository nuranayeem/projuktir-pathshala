import { useEffect, useState } from 'react';
import { callApi } from '../services/api';

/* The comments under one blog post.

   comments  null until they come from the server, then a list of
             { id, name, text, time, replyTo, mentor, likes, isLiked, isMine } */
export function useComments(postId) {
    const [comments, setComments] = useState(null);

    useEffect(() => {
        let isOpen = true;

        callApi('GET', `/comments?post=${postId}`)
            .then((answer) => isOpen && setComments(answer.comments))
            .catch(() => isOpen && setComments([]));

        return () => {
            isOpen = false;
        };
    }, [postId]);

    /* form: { name, email, message } */
    async function addComment(form) {
        const { comment } = await callApi('POST', '/comments', { ...form, post: postId });
        setComments((list) => [...(list || []), comment]);
        return comment;
    }

    async function removeComment(id) {
        await callApi('DELETE', `/comments/${id}`);
        setComments((list) => list.filter((comment) => comment.id !== id));
    }

    async function toggleLike(oldComment) {
        const { comment } = await callApi('PUT', `/comments/${oldComment.id}/like`, {
            isLiked: !oldComment.isLiked,
        });
        setComments((list) => list.map((item) => (item.id === comment.id ? comment : item)));
    }

    return { comments, addComment, removeComment, toggleLike };
}
