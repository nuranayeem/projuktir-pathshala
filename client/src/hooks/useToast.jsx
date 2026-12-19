import { useRef, useState } from 'react';
import Toast from '../components/Toast/Toast';

/* Small message at the bottom of the screen for a moment:

   const [toast, showToast] = useToast();
   showToast('Link copied');
   return <div>... {toast}</div>; */
export function useToast() {
    const [message, setMessage] = useState('');
    const [isVisible, setIsVisible] = useState(false);
    const timer = useRef(null);

    function showToast(newMessage) {
        setMessage(newMessage);
        setIsVisible(true);
        clearTimeout(timer.current);
        timer.current = setTimeout(() => setIsVisible(false), 2000);
    }

    return [<Toast key="toast" message={message} isVisible={isVisible} />, showToast];
}
