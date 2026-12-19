import { useState } from 'react';
import { useLanguage } from '../../../context/LanguageContext';
import { newsletter } from '../../../content/blog/pageText';
import { useToast } from '../../../hooks/useToast';
import { callApi } from '../../../services/api';
import { isEmail } from '../../../utils/validation';
import Section from '../../../components/Section/Section';
import Container from '../../../components/Container/Container';
import Button from '../../../components/Button/Button';
import './Newsletter.css';

export default function Newsletter() {
    const { t } = useLanguage();
    const [email, setEmail] = useState('');
    const [isWrong, setIsWrong] = useState(false);
    const [toast, showToast] = useToast();

    async function subscribe(event) {
        event.preventDefault();
        setIsWrong(!isEmail(email));

        if (!isEmail(email)) {
            showToast(t(newsletter.wrongEmail));
            return;
        }

        try {
            await callApi('POST', '/subscribers', { email });
            setEmail('');
            showToast(t(newsletter.subscribed));
        } catch (error) {
            showToast(t(error.text));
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
