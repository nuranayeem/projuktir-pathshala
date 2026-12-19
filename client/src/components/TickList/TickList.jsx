import './TickList.css';

/* List with tick marks. color: "red" or "blue" */
export default function TickList({ color = 'red', children }) {
    return <ul className={`tick-list ${color}`}>{children}</ul>;
}
