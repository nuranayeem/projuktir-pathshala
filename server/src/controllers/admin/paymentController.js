import { checkForm, oneOf, text } from '../../utils/checkForm.js';
import { checkAccount } from '../../utils/bkash.js';

/* POST /api/admin/payments/bkash/check  { mode, appKey, appSecret, username, password }: signs in at bKash with an
   account. Gives { problem }, null when bKash accepts it. It is here and not in the dashboard, because bKash allows only
   two sign ins in an hour and the checkout needs the same one */
export async function checkBkash(request, response) {
    const { mode, ...account } = checkForm(request.body, {
        mode: oneOf(['sandbox', 'live']),
        appKey: text(1, 500),
        appSecret: text(1, 500),
        username: text(1, 500),
        password: text(1, 500),
    });
    response.json({ problem: await checkAccount(mode, account) });
}
