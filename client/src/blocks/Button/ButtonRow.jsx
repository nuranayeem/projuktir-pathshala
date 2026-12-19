import './Button.css';

/* One or more buttons in the centre, under the content of a section */
export default function ButtonRow({ children }) {
    return <div className="button-row">{children}</div>;
}
