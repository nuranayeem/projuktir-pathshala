import './Container.css';

/* Holds the content of a section, with the same space on the left and right.

   <Container width="1200px" height="400px">

   width   largest width (optional, full width if not given)
   height  smallest height (optional) */
export default function Container({ width, height, className = '', children }) {
    return (
        <div className={`container ${className}`} style={{ maxWidth: width, minHeight: height }}>
            {children}
        </div>
    );
}
