import './Columns.css';

/* Puts cards side by side. Tablets show 2 columns, phones show 1.

   <Columns count={4} gap="22px">

   count  2, 3 or 4
   gap    space between the cards (optional, 22px if not given) */
export default function Columns({ count, gap, children }) {
    return (
        <div className={`columns columns-${count}`} style={{ gap }}>
            {children}
        </div>
    );
}
