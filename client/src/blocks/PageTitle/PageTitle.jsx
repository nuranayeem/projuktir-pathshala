import './PageTitle.css';

/* Title at the top of a page without a dark top part.

   highlight  last words of the title, in blue (optional)
   text       line under the title (optional) */
export default function PageTitle({ title, highlight, text }) {
    return (
        <div className="page-title">
            <h1>
                {title} {highlight && <span>{highlight}</span>}
            </h1>
            {text && <p>{text}</p>}
        </div>
    );
}
