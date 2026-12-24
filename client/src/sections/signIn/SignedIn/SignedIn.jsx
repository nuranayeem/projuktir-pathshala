import { useLanguage } from '../../../context/LanguageContext';
import { signedIn } from '../../../content/sections';
import { getFirstLetter } from '../../../utils/account';
import { findCategory } from '../../../utils/courses';
import Button from '../../../components/Button/Button';
import SmartLink from '../../../components/SmartLink/SmartLink';
import './SignedIn.css';

/* message  "You are logged in", "Your account is ready" … */
export default function SignedIn({ user, message, onLogOut }) {
    const { t, toDigits } = useLanguage();
    const isTeacher = user.role === 'teacher';
    const isPending = user.status === 'pending'; // our team has not checked this teacher yet
    const teacherText = isPending ? signedIn.teacherText : signedIn.activeTeacherText;

    return (
        <div className="my-account">
            <div className="my-account-letter">
                {getFirstLetter(user.name)}
                <i className="fa-solid fa-circle-check"></i>
            </div>
            <span className="my-account-message">
                <i className="fa-solid fa-circle-check"></i> {t(message)}
            </span>
            <span className={isTeacher ? 'my-account-role teacher' : 'my-account-role'}>
                <i className={isTeacher ? 'fa-solid fa-chalkboard-user' : 'fa-solid fa-user-graduate'}></i>{' '}
                {t(isTeacher ? signedIn.teacherAccount : signedIn.studentAccount)}
                {isPending && <em>{t(signedIn.underReview)}</em>}
            </span>

            <h1>{t(signedIn.welcome).replace('{name}', user.name)}</h1>
            <p className="my-account-text">{t(isTeacher ? teacherText : signedIn.studentText)}</p>

            <div className="my-account-info">
                {user.email && (
                    <span>
                        <i className="fa-regular fa-envelope"></i> {user.email}
                    </span>
                )}
                {user.phone && (
                    <span>
                        <i className="fa-solid fa-mobile-screen"></i> {toDigits(user.phone)}
                    </span>
                )}
                {user.subject && (
                    <span>
                        <i className="fa-solid fa-book-open"></i> {t(findCategory(user.subject)?.name)}
                    </span>
                )}
            </div>

            <div className="my-account-links">
                {signedIn.links.map((item) => (
                    <SmartLink key={item.link} link={item.link}>
                        <i className={item.icon}></i>
                        {t(item.text)}
                    </SmartLink>
                ))}
            </div>
            <Button link="/dashboard" className="form-submit" icon="fa-solid fa-arrow-right">
                {t(signedIn.dashboardButton)}
            </Button>
            <button type="button" className="log-out-button" onClick={onLogOut}>
                <i className="fa-solid fa-arrow-right-from-bracket"></i> {t(signedIn.logOut)}
            </button>
        </div>
    );
}
