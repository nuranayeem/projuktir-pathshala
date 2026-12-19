import { useLanguage } from '../../context/LanguageContext';
import { useAccount } from '../../context/AccountContext';
import { headerText } from '../../content/sections';
import { getFirstLetter } from '../../utils/account';
import Button from '../../components/Button/Button';
import SmartLink from '../../components/SmartLink/SmartLink';
import './AccountButton.css';

/* "Sign in", or the name of the visitor who is signed in.
   Phones show only the round icon, bigger screens show the button. */
export default function AccountButton() {
    const { t } = useLanguage();
    const { user } = useAccount();
    const letter = user && <span className="account-letter">{getFirstLetter(user.name)}</span>;
    const signedInClass = user ? 'signed-in' : '';

    return (
        <>
            <SmartLink
                link={headerText.signInLink}
                className={`icon-button account-icon ${signedInClass}`}
                aria-label={t(headerText.account)}
            >
                {letter || <i className="fa-regular fa-user"></i>}
            </SmartLink>

            <Button link={headerText.signInLink} size="small" className={`sign-in-button ${signedInClass}`}>
                {letter}
                {user ? user.name.split(' ')[0] : t(headerText.signIn)}
            </Button>
        </>
    );
}
