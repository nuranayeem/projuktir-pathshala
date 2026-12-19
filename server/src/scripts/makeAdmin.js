import { closeDatabase, connectDatabase } from '../config/database.js';
import { User } from '../models/User.js';

/* npm run make-admin -- someone@example.com: this account may use the dashboard.
   First open the account on the website: /sign-in?mode=signup */
const email = String(process.argv[2] || '')
    .trim()
    .toLowerCase();

await connectDatabase();
const user = email && (await User.findOneAndUpdate({ email }, { role: 'admin', status: 'active' }));
await closeDatabase();

if (user) {
    console.log(`${email} is an admin now`);
} else {
    console.error(`No account with the email "${email}". Use: npm run make-admin -- someone@example.com`);
    process.exitCode = 1;
}
