import { createHash } from 'node:crypto';
import { config } from '../config/env.js';
import { messages } from '../constants/messages.js';
import mongoose from '../database/index.js';
import { PaymentToken } from '../models/PaymentToken.js';
import { ApiError } from './ApiError.js';
import { oneAtATime } from './oneAtATime.js';
import { getAccount } from './paymentSettings.js';

/* bKash, "Tokenized Checkout without agreement", version 2: https://developer.bka.sh/docs/tokenized-without-agreement

   1. startPayment gives the address of the page of bKash. The student types the number, OTP and PIN there.
   2. bKash sends the student back to /api/orders/bkash/<transactionId>?paymentID=…&status=success. No money has moved yet.
   3. takePayment takes it. That works only once for each payment.
   4. readPayment asks what happened. Only this answer counts, never what stands in the address.

   mode: "sandbox" or "live", see eps.js */

const SERVERS = { sandbox: 'https://tokenized.sandbox.bka.sh', live: 'https://tokenized.pay.bka.sh' };
const PATH = '/v2/tokenized-checkout';
const SECOND = 1000;
const MINUTE = 60 * SECOND;
const WAIT_FOR = 30 * SECOND; // what bKash asks for

/* order: { mode, transactionId, total } Gives { payUrl, paymentId } */
export async function startPayment({ mode, transactionId, total }) {
    const answer = await ask(mode, '/payment/create', {
        payerReference: transactionId,
        callbackURL: `${config.siteUrl}/api/orders/bkash/${transactionId}`,
        amount: total.toFixed(2),
        currency: 'BDT',
        intent: 'sale',
        merchantInvoiceNumber: transactionId,
    });
    const payUrl = answer.bkashURL ?? answer.bKashURL; // the guide has both names
    if (!answer.paymentId || !/^https:\/\//.test(payUrl ?? '')) fail('create', readProblem(answer));
    return { payUrl, paymentId: answer.paymentId };
}

/* The student typed the PIN. false: bKash did not take the money. true: it did, or the answer got lost. Then readPayment
   knows more, at once or later */
export async function takePayment({ mode, paymentId }) {
    const answer = await ask(mode, '/payment/execute', { paymentId }).catch(() => null);
    if (!answer || answer.transactionStatus === 'Completed') return true;
    console.error('bKash, execute:', readProblem(answer));
    return false;
}

/* What bKash knows about the payment: { answer: "paid", "waiting" or "wrong", trxId }. See readPayment in eps.js */
export async function readPayment({ mode, transactionId, paymentId, total }) {
    const answer = await ask(mode, '/query/payment', { paymentId });
    if (answer.paymentId !== paymentId) fail('query', readProblem(answer));
    if (answer.transactionStatus !== 'Completed') return { answer: 'waiting' };

    const invoice = answer.merchantInvoice ?? answer.merchantInvoiceNumber;
    if (invoice === transactionId && Number(answer.amount) === total && answer.currency === 'BDT') {
        return { answer: 'paid', trxId: answer.trxId };
    }
    console.error(`bKash: payment ${paymentId} is not the ${total} taka of the order`);
    return { answer: 'wrong' };
}

/* For the dashboard: signs in with this account. null when bKash accepts it, or the problem. Throws when nobody answers */
export async function checkAccount(mode, account) {
    try {
        await getToken(mode, account);
        return null;
    } catch (error) {
        if (!error.problem) throw error;
        return error.problem;
    }
}

async function ask(mode, path, body) {
    const account = await getAccount('bkash', mode);
    if (!account) throw new ApiError(503, messages.onlineOff);

    const token = await getToken(mode, account);
    const { status, data } = await send(mode, path, { Authorization: token, 'X-App-Key': account.appKey }, body);
    if (status === 401 || status === 403) await PaymentToken.deleteOne({ _id: makeKey(mode, account) });
    return data;
}

/* More than two sign ins in an hour, and bKash is closed for an hour. So one token is for 50 minutes, and after a
   refusal the same account waits */
function getToken(mode, account) {
    const key = makeKey(mode, account);

    return oneAtATime(`bkash ${key}`, async () => {
        const saved = await PaymentToken.findById(key).lean();
        if (saved && saved.until > Date.now()) return saved.token || refuse(saved.problem);

        const { data } = await send(
            mode,
            '/auth/grant-token',
            { username: account.username, password: account.password },
            { app_key: account.appKey, app_secret: account.appSecret }
        );
        const { id_token: token, expires_in: seconds } = data;
        const problem = token ? undefined : readProblem(data);
        const minutes = token ? Math.min(50, (Number(seconds) || 3600) / 60 - 5) : 30;
        await PaymentToken.deleteMany({ until: mongoose.trusted({ $lte: new Date() }) });
        await PaymentToken.create({ _id: key, token, problem, until: new Date(Date.now() + minutes * MINUTE) }).catch(
            (error) => {
                if (error.code !== 11000) throw error; // another process of the server was faster
            }
        );
        return token || refuse(problem);
    });
}

function refuse(problem) {
    console.error('bKash, sign in:', problem);
    throw Object.assign(new ApiError(503, messages.bkashFailed), { problem });
}

function makeKey(mode, account) {
    return createHash('sha256').update(JSON.stringify(['bkash', mode, account])).digest('hex');
}

async function send(mode, path, headers, body) {
    try {
        const response = await fetch((config.bkashTestUrl || SERVERS[mode]) + PATH + path, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json', ...headers },
            body: JSON.stringify(body),
            signal: AbortSignal.timeout(WAIT_FOR),
        });
        // A mistake is JSON too, but some have a line break inside a text, which JSON does not allow
        const text = (await response.text()).replace(/[\u0000-\u001f]+/g, ' ');
        return { status: response.status, data: JSON.parse(text) };
    } catch (error) {
        return fail(path, error.message);
    }
}

function readProblem({ externalCode, errorMessageEn, statusCode, statusMessage, message }) {
    return [externalCode ?? statusCode, String(errorMessageEn ?? statusMessage ?? message ?? 'no reason given').trim()].filter(Boolean).join(' ');
}

function fail(what, reason) {
    console.error(`bKash, ${what}:`, reason);
    throw new ApiError(503, messages.bkashFailed);
}
