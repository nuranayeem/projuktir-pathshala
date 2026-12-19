import { useInView } from '../../hooks/useInView';
import './Reveal.css';

const VIEW_OPTIONS = { threshold: 0.12, rootMargin: '0px 0px -40px 0px' };

/* Fades its content in when it is scrolled into view.

   <Reveal className="feature-card" order={2}>

   order  number of the card in the list: the cards appear one after another
   tag    "div" if not given, for example "li" inside a list */
export default function Reveal({ tag: Tag = 'div', className = '', order = 0, children, ...rest }) {
    const [ref, isInView] = useInView(VIEW_OPTIONS);
    const delay = (order % 4) * 80;

    return (
        <Tag
            ref={ref}
            className={`reveal ${isInView ? 'visible' : ''} ${className}`}
            style={{ '--reveal-delay': `${delay}ms` }}
            {...rest}
        >
            {children}
        </Tag>
    );
}
