/* White box with a title */
export default function SidebarBox({ icon, title, className = '', children }) {
    return (
        <div className={`sidebar-box ${className}`}>
            <h4>
                <i className={icon}></i> {title}
            </h4>
            {children}
        </div>
    );
}
