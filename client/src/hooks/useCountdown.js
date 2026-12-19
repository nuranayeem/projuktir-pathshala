import { useEffect, useState } from 'react';
import { useNow } from '../context/BrowserContext';

const SECOND = 1000;
const MINUTE = 60 * SECOND;
const HOUR = 60 * MINUTE;
const DAY = 24 * HOUR;

/* Time left until a date, new every second:
   { days: 3, hours: 5, minutes: 20, seconds: 9, isOver: false } */
export function useCountdown(date) {
    const [now, setNow] = useState(useNow());

    useEffect(() => {
        setNow(Date.now()); // the first draw had the time of the visit
        const timer = setInterval(() => setNow(Date.now()), SECOND);
        return () => clearInterval(timer);
    }, []);

    const timeLeft = Math.max(0, new Date(date) - now);

    return {
        days: Math.floor(timeLeft / DAY),
        hours: Math.floor((timeLeft % DAY) / HOUR),
        minutes: Math.floor((timeLeft % HOUR) / MINUTE),
        seconds: Math.floor((timeLeft % MINUTE) / SECOND),
        isOver: timeLeft === 0,
    };
}
