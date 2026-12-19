import { useLanguage } from '../../../context/LanguageContext';
import { offersPage } from '../../../content/sections';

/* status: "live", "soon" or "ended" */
export default function StatusTag({ status, text }) {
    const { t } = useLanguage();

    return <span className={`season-status ${status}`}>{t(text || offersPage.statuses[status])}</span>;
}
