import { createHmac, randomInt } from 'node:crypto';
import { config } from '../config/env.js';
import { messages } from '../constants/messages.js';
import { ApiError } from './ApiError.js';
import { getAccount } from './paymentSettings.js';

/* EPS (Easy Payment System): cards, bKash, Nagad ... on the page of EPS.

   1. startPayment gives the address of the page where the student pays.
   2. EPS sends the student back to /api/orders/eps/<transactionId>. Anybody can open that address, so
      it says nothing about the money: only the answer of readPayment counts.

   mode: "sandbox" or "live". An order keeps the one it was made with, also when the admin changes it later. */

const SERVERS = { sandbox: 'https://sandboxpgapi.eps.com.bd', live: 'https://pgapi.eps.com.bd' };

const SECOND = 1000;
const WAIT_FOR = 20 * SECOND;
const tokens = new Map(); // one for each account: { token, until }

/* Only digits, a new one for every try: 20261226132345 and 6 more */
export function makeTransactionId() {
    const time = new Date().toISOString().replace(/\D/g, '').slice(0, 14);
    return `${time}${randomInt(100000, 1000000)}`;
}

/* Gives { payUrl }, the page of EPS. order: { mode, transactionId, total, name, phone, email, items } */
export async function startPayment({ mode, transactionId, total, name, phone, email, items }) {
    const returnUrl = `${config.siteUrl}/api/orders/eps/${transactionId}`;
    const eps = await getEps(mode);
    const answer = await askEps(eps, 'POST', '/v1/EPSEngine/InitializeEPS', transactionId, {
        merchantId: eps.merchantId,
        storeId: eps.storeId,
        CustomerOrderId: transactionId,
        merchantTransactionId: transactionId,
        transactionTypeId: 1, // a website
        financialEntityId: 0,
        transitionStatusId: 0,
        totalAmount: total,
        version: '1',
        successUrl: returnUrl,
        failUrl: `${returnUrl}/back`,
        cancelUrl: `${returnUrl}/back`,
        customerName: name,
        customerEmail: email,
        customerPhone: phone,
        // EPS needs an address, our students do not write one
        customerAddress: 'Bangladesh',
        customerCity: 'Dhaka',
        customerState: 'Dhaka',
        customerPostcode: '1000',
        customerCountry: 'BD',
        productName: items.map(({ title }) => title).join(', ').slice(0, 100),
        noOfItem: String(items.length),
    });

    if (!/^https:\/\//.test(answer.RedirectURL ?? '')) fail('InitializeEPS', answer.ErrorMessage);
    return { payUrl: answer.RedirectURL };
}

/* What EPS knows about the payment: { answer }, which is "paid", "waiting", "failed",
   or "wrong": there is money, but not the amount of the order. Our team has to look at it */
export async function readPayment({ mode, transactionId, total }) {
    const path = `/v1/EPSEngine/CheckMerchantTransactionStatus?merchantTransactionId=${transactionId}`;
    const answer = await askEps(await getEps(mode), 'GET', path, transactionId);
    const status = String(answer.Status ?? '').toLowerCase();

    if (status === 'success') {
        const isOurs = answer.MerchantTransactionId === transactionId && Number(answer.TotalAmount) === total;
        if (isOurs) return { answer: 'paid' };
        console.error(`EPS: payment ${transactionId} is not the ${total} taka of the order`);
        return { answer: 'wrong' };
    }
    // "Cancel" is also the answer while the page of EPS is still open and nobody has paid yet. So it says
    // nothing by itself: the order ends when the student comes back, or after a day (paymentOrders.js)
    return { answer: /^(fail|declin|expire)/.test(status) ? 'failed' : 'waiting' };
}

async function getEps(mode) {
    const account = await getAccount('eps', mode);
    if (!account) throw new ApiError(503, messages.onlineOff);
    return { ...account, url: config.epsTestUrl || SERVERS[mode] };
}

async function askEps(eps, method, path, textToSign, body) {
    const token = await getToken(eps);
    return send(eps, method, path, textToSign, body, { Authorization: `Bearer ${token}` });
}

/* EPS refuses too many requests (429), so the questions of the same moment use one token */
async function getToken(eps) {
    const key = JSON.stringify(eps);
    const saved = tokens.get(key);
    if (saved && Date.now() < saved.until) return saved.token;

    const { token, errorMessage } = await send(eps, 'POST', '/v1/Auth/GetToken', eps.username, {
        userName: eps.username,
        password: eps.password,
    });
    if (!token) fail('GetToken', errorMessage);
    tokens.set(key, { token, until: Math.min(Date.now() + 20 * SECOND, readEnd(token) - 5 * SECOND) });
    return token;
}

/* The token is a JWT and says how long it counts: about a minute. 0 when it does not say */
function readEnd(token) {
    try {
        return JSON.parse(Buffer.from(token.split('.')[1], 'base64url')).exp * SECOND || 0;
    } catch {
        return 0;
    }
}

async function send(eps, method, path, textToSign, body, headers) {
    try {
        const response = await fetch(eps.url + path, {
            method,
            headers: {
                'Content-Type': 'application/json',
                'x-hash': createHmac('sha512', eps.hashKey).update(textToSign).digest('base64'),
                ...headers,
            },
            body: body && JSON.stringify(body),
            signal: AbortSignal.timeout(WAIT_FOR),
        });
        if (!response.ok) throw new Error(`status ${response.status}`);
        return await response.json();
    } catch (error) {
        return fail(path.split('?')[0], error.message);
    }
}

function fail(what, reason) {
    console.error(`EPS, ${what}:`, reason);
    throw new ApiError(503, messages.epsFailed);
}
