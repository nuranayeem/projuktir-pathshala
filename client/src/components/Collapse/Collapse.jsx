import './Collapse.css';

/* <Collapse isOpen={isOpen}>This part opens and closes smoothly</Collapse> */
export default function Collapse({ isOpen, children }) {
    return (
        <div className={isOpen ? 'collapse open' : 'collapse'}>
            <div>{children}</div>
        </div>
    );
}
