import { useEffect, useState } from 'react';

const DURATION = 1800; // milliseconds

/* Counts from 0 to the target once "isStarted" becomes true */
export function useCountUp(target, isStarted) {
    const [value, setValue] = useState(0);

    useEffect(() => {
        if (!isStarted) return;

        const startTime = performance.now();
        let frame;

        function update(now) {
            const progress = Math.max(0, Math.min((now - startTime) / DURATION, 1));
            const slowedProgress = 1 - Math.pow(1 - progress, 3); // fast first, slow at the end

            setValue(target * slowedProgress);

            if (progress < 1) {
                frame = requestAnimationFrame(update);
            }
        }

        frame = requestAnimationFrame(update);
        return () => cancelAnimationFrame(frame);
    }, [target, isStarted]);

    return value;
}
