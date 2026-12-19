import { useLocation } from '../../router/router';
import { seminarLink } from '../../utils/seminars';
import Button from '../Button/Button';

/* Opens the page of a seminar as a popup over this page, see app/@popup.
   Everything else (color, size, icon) goes to the button. */
export default function SeminarButton({ seminar, children, ...buttonProps }) {
    const location = useLocation();

    return (
        <Button link={seminarLink(seminar)} state={{ pageBehind: location }} {...buttonProps}>
            {children}
        </Button>
    );
}
