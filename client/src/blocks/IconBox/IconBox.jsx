import './IconBox.css';

/* color: "blue", "red", "sky", "dark" or "glass" */
export default function IconBox({ icon, color }) {
    return (
        <span className={`icon-box icon-box-${color}`}>
            <i className={icon}></i>
        </span>
    );
}
