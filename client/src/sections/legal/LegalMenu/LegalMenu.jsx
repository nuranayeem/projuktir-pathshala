import { useLanguage } from '../../../context/LanguageContext';
import { legalPages } from '../../../content/legalPages';
import SmartLink from '../../../components/SmartLink/SmartLink';
import './LegalMenu.css';

export default function LegalMenu({ openPage }) {
    const { t } = useLanguage();

    return (
        <nav className="legal-menu">
            {legalPages.map((page) => (
                <SmartLink
                    key={page.id}
                    link={`/legal/${page.id}`}
                    className={page === openPage ? 'active' : ''}
                    aria-current={page === openPage ? 'page' : undefined}
                >
                    <i className={page.icon}></i> {t(page.name)}
                </SmartLink>
            ))}
        </nav>
    );
}
