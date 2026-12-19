import { useEffect, useRef } from 'react';
import './ReadingProgress.css';

/* Line under the header on the page of a blog post: the more is read, the longer the line */
export default function ReadingProgress() {
    const ref = useRef(null);

    useEffect(() => {
        function updateLine() {
            const post = document.getElementById('post')?.getBoundingClientRect();
            if (!post) return;

            const total = Math.max(1, post.height - window.innerHeight * 0.6);
            const part = Math.min(1, Math.max(0, -post.top / total));
            ref.current.style.transform = `scaleX(${part})`;
        }

        updateLine();
        window.addEventListener('scroll', updateLine, { passive: true });
        return () => window.removeEventListener('scroll', updateLine);
    }, []);

    return <div ref={ref} className="reading-progress"></div>;
}
