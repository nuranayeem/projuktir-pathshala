'use client';

import './ServerError.css';

/* Shown in place of the website when the server does not answer */
export default function ServerError() {
    return (
        <div className="server-error">
            <img src="/images/logo.png" alt="" />
            <h1>ওয়েবসাইটটি এখন খোলা যাচ্ছে না</h1>
            <p>সার্ভারের সাথে সংযোগ হচ্ছে না। কিছুক্ষণ পর আবার চেষ্টা করুন।</p>
            <p>We can not reach the server. Please try again in a moment.</p>
            <button type="button" onClick={() => window.location.reload()}>
                আবার চেষ্টা করুন
            </button>
        </div>
    );
}
