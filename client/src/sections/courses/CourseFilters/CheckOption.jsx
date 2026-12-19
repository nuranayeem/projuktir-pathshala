/* One line with a tick box, for example "Web Development  3" */
export default function CheckOption({ text, count, dotColor, isChecked, onChange }) {
    return (
        <label className="filter-option">
            <input type="checkbox" checked={isChecked} onChange={onChange} />
            <span className="filter-tick"></span>
            {dotColor && <span className="filter-dot" style={{ background: dotColor }}></span>}
            {text}
            <span className="filter-count">{count}</span>
        </label>
    );
}
