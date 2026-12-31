import { config } from '../config/env.js';
import { askDashboard, hasDashboard } from './dashboard.js';

/* The settings of EPS and bKash. The admin has them in the dashboard: Settings > Payment Gateways
   (app/Site/GatewaySettings.php there). Without a dashboard there is only EPS, from .env.

   { cash, eps, bkash }. cash is { isOn }, the others { isOn, mode, testers, accounts: { sandbox, live } }
   mode      which account takes new payments: "sandbox" for tests, without real money, or "live"
   testers   the email addresses that may use the sandbox on the real website
   accounts  null while something is missing
             eps    { merchantId, storeId, username, password, hashKey }
             bkash  { appKey, appSecret, username, password } */

const KEEP_FOR = 5 * 1000; // a change in the dashboard counts after 5 seconds at most
const EPS_FIELDS = ['merchantId', 'storeId', 'username', 'password', 'hashKey'];
const NOTHING = { isOn: false, mode: 'sandbox', testers: [], accounts: {} };

let settings = null;
let loadedAt = 0;
let loading = null;

/* When the dashboard does not answer, the last settings stay. Without any there is only cash */
async function getSettings(method) {
    if (method === 'cash') return hasDashboard ? { ...(await loadSettings())?.cash } : {};
    if (!hasDashboard) return method === 'eps' ? readEnv() : NOTHING;
    return (await loadSettings())?.[method] ?? NOTHING;
}

async function loadSettings() {
    if (!settings || Date.now() - loadedAt >= KEEP_FOR) {
        loading ??= askDashboard('/api/site/payment-settings', {})
            .then((answer) => {
                settings = answer;
                loadedAt = Date.now();
            })
            .catch(() => {}) // askDashboard wrote it in the log
            .finally(() => (loading = null));
        await loading;
    }
    return settings;
}

/* The switch "Offline" there. Without an answer it is on */
export async function isCashOn() {
    return (await getSettings('cash')).isOn ?? true;
}

/* How this student can pay with it now: "live", "sandbox" or null. The sandbox takes no real money, so on the
   real website it would give everybody the courses for nothing: there it is only for the testers */
export async function findMode(method, user) {
    const { isOn, mode, testers, accounts } = await getSettings(method);
    if (!isOn || !accounts[mode]) return null;
    if (mode === 'live') return mode;
    return !config.isOnline || testers.includes(user?.email?.toLowerCase()) ? mode : null;
}

/* null when something is missing */
export async function getAccount(method, mode) {
    return (await getSettings(method)).accounts[mode] ?? null;
}

function readEnv() {
    const { mode, ...account } = config.eps;
    const isComplete = EPS_FIELDS.every((field) => account[field]);
    return { isOn: isComplete, mode, testers: [], accounts: { [mode]: isComplete ? account : null } };
}
