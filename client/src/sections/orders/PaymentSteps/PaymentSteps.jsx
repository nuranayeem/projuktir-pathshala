import { useState } from 'react';
import { useLanguage } from '../../../context/LanguageContext';
import { checkoutPage } from '../../../content/sections';
import './PaymentSteps.css';

/* The student chooses bKash, Nagad or Rocket and sees where to send the money */
export default function PaymentSteps({ method, onChange, total }) {
    const { t, formatNumber } = useLanguage();
    const [isCopied, setIsCopied] = useState(false);

    function choose(newMethod) {
        onChange(newMethod);
        setIsCopied(false);
    }

    async function copyNumber() {
        try {
            await navigator.clipboard.writeText(method.number.replace(/[\s-]/g, ''));
            setIsCopied(true);
        } catch {
            // the browser does not allow it: the number is on the screen
        }
    }

    function fillStep(step) {
        return t(step)
            .replace('{method}', t(method.name))
            .replace('{total}', `৳${formatNumber(total)}`);
    }

    return (
        <div className="payment-steps" style={{ '--method': method.color }}>
            <p className="payment-question">{t(checkoutPage.chooseMethod)}</p>
            <div className="payment-choice">
                {checkoutPage.paymentMethods.map((item) => (
                    <button
                        key={item.id}
                        type="button"
                        className={item.id === method.id ? 'active' : ''}
                        aria-pressed={item.id === method.id}
                        style={{ '--method': item.color }}
                        onClick={() => choose(item)}
                    >
                        <img src={item.logo} alt="" />
                        {t(item.name)}
                    </button>
                ))}
            </div>

            <div className="payment-number">
                <ol>
                    {checkoutPage.steps.map((step) => (
                        <li key={step.en}>{fillStep(step)}</li>
                    ))}
                </ol>
                <div>
                    <b>{method.number}</b>
                    <button type="button" onClick={copyNumber}>
                        <i className={isCopied ? 'fa-solid fa-check' : 'fa-regular fa-copy'}></i>{' '}
                        {t(isCopied ? checkoutPage.copied : checkoutPage.copy)}
                    </button>
                </div>
            </div>
        </div>
    );
}
