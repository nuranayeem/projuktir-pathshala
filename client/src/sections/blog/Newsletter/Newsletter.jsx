import { useState } from 'react';
import { useLanguage } from '../../../context/LanguageContext';
import { newsletter } from '../../../content/blog/pageText';
import { useToast } from '../../../hooks/useToast';
import { isEmail } from '../../../utils/validation';
import Section from '../../../blocks/Section/Section';
import Container from '../../../blocks/Container/Container';
import Button from '../../../blocks/Button/Button';
import './Newsletter.css';

export default function Newsletter() {
    const { t } = useLanguage();
    const [email, setEmail] = useState('');
    const [isWrong, setIsWrong] = useState(false);
    const [toast, showToast] = useToast();

    // There is no server yet: the email is not saved anywhere
    function subscribe(event) {
        event.preventDefault();

        if (isEmail(email)) {
            setIsWrong(false);
            setEmail('');
            showToast(t(newsletter.subscribed));
        } else {
            setIsWrong(true);
            showToast(t(newsletter.wrongEmail));
        }
    }

    return (
        <Section>
            <Container>
                <div className="newsletter">
                    <div className="newsletter-icon">
                        <i className="fa-regular fa-envelope-open"></i>
                    </div>
                    <div>
                        <h2>{t(newsletter.title)}</h2>
                        <p>{t(newsletter.text)}</p>
                    </div>
                    <form className="newsletter-form" onSubmit={subscribe} noValidate>
                        <input
                            type="email"
                            className={isWrong ? 'wrong' : ''}
                            placeholder={t(newsletter.placeholder)}
                            aria-label={t(newsletter.placeholder)}
                            value={email}
                            onChange={(event) => setEmail(event.target.value)}
                        />
                        <Button type="submit" color="red" icon="fa-solid fa-paper-plane">
                            {t(newsletter.button)}
                        </Button>
                    </form>
                </div>
            </Container>
            {toast}
        </Section>
    );
}
