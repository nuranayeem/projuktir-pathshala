import { useEffect, useState } from 'react';

/* Types the words one after another, like a typewriter */
export function useTypingText(words) {
    const [text, setText] = useState('');

    useEffect(() => {
        let timer;
        let wordIndex = 0;
        let letterCount = 0;
        let isDeleting = false;

        function typeNextLetter() {
            const letters = Array.from(words[wordIndex]);
            let delay;

            setText(letters.slice(0, letterCount).join(''));

            if (!isDeleting && letterCount < letters.length) {
                letterCount += 1;
                delay = 110;
            } else if (!isDeleting) {
                isDeleting = true;
                delay = 1600; // the full word stays for a moment
            } else if (letterCount > 0) {
                letterCount -= 1;
                delay = 55;
            } else {
                isDeleting = false;
                wordIndex = (wordIndex + 1) % words.length;
                delay = 300;
            }

            timer = setTimeout(typeNextLetter, delay);
        }

        typeNextLetter();
        return () => clearTimeout(timer);
    }, [words]);

    return text;
}
