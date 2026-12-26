# "ওয়েবসাইট এডিট": the website in this dashboard

This folder is EduEx 3.0.1 as the developer gave it, with one more item in the menu of the admin area:
**ওয়েবসাইট এডিট**. Every text, button, link and picture of the website (Next.js) is changed there.

## What was changed in the dashboard

One line, in `bootstrap/providers.php`:

```php
App\Site\SiteServiceProvider::class,
```

Everything else is in new files. After an update of EduEx only this line has to be there again.

| New files                                         | What they do                                              |
| ------------------------------------------------- | --------------------------------------------------------- |
| `app/Site/`                                       | the whole addition. `AddMenuItem.php` makes the menu item |
| `config/site.php`, `config/website.php`           | the extra fields, the address and key of the website      |
| `resources/views/site/`, `public/assets/site/`    | the pages                                                 |
| `database/migrations/2026_12_23_000001_…`         | the table `site_details`                                  |
| `tests/Site/`                                     | tests: `php vendor/bin/phpunit -c tests/Site/phpunit.xml` |
| `php-local/`, `serve-dashboard.cmd`               | only for this computer, not for the hosting               |

The course form in "ওয়েবসাইট এডিট" is the form of the instructors. If an update changes that form, the page
says so and nothing is saved in a wrong place: see `AdminCourseController.php`.

## The first page

The website from top to bottom: the header, every page with its sections, the footer. English is the first
language of these pages and of every form, Bangla the second.

- **Live / Hidden:** the ticked one counts, at once. A hidden page is "not found" (404), and the menu, the
  footer, the buttons and the sitemap leave it out.
- **Delete:** takes it off the website. "Recently deleted" at the bottom brings it back.
- **SEO:** title, description and the picture for Facebook, with a preview of Google.
- **Always live:** the home page, courses, cart, checkout and sign in. Nobody could buy a course without them.

The list comes from the API of the website: `server/src/content/layout.js`. **The website needs the version
with this file first**, an older one answers "not found" and this page says that the website does not answer.

The time of "Schedule Publishing" and of a blog post counts as Bangladesh time on the website
(`config/website.php`). The dashboard itself runs in UTC.

## The public pages

The dashboard has no public website of its own any more: `/`, `/courses`, `/blog` … go to the same page of
`WEBSITE_URL` (`app/Site/ToWebsite.php`), so signing out ends on our website.

**Staff sign in at `/ppi-admin`**, like `/wp-admin` of WordPress. Who is signed in already goes on to the
dashboard.
Students and teachers sign in on the website: `/login`, `/register` and `/become-instructor` go there.

- `/ppi-admin` and the pages for a new password have the design of the website: `resources/views/site/theme`,
  `resources/views/site/sign-in` and `public/assets/site/sign-in.css`. The texts, the logo and the menu come
  from the website (`app/Site/WebsiteTexts.php`).
- Payments, certificates and the API of the apps are not changed.
- A signed in **student** still sees the courses, bundles, events and subscriptions of the dashboard, because
  they are bought there.
- Without `WEBSITE_URL` the own public pages are back.

## One address for both

Online the website and the dashboard are both at `https://projuktirpathshala.com`. The website (Vercel) hands
`/ppi-admin`, `/admin`, `/student`, `/instructor` ... over to this server: the list is in `client/next.config.mjs`
of the website project. This server has an address of its own for that (`DASHBOARD_URL` and `EDUEX_URL` of the website);
who opens it goes to the shared address (`app/Site/OneDomain.php`).

It is on when `APP_URL` and `WEBSITE_URL` are the same. The licence is for the shared address.

## Students and teachers of the website

They sign up and sign in on the website. After that they are in their own dashboard here, already signed in:
students in `/student/dashboard`, teachers in `/instructor/dashboard` (`app/Site/AccountController.php`). Signing out
here signs out on the website too.

1. A new teacher is in **Instructors > Pending Instructors**. "Approve" opens the dashboard, "Reject" shows the
   reason on the website.
2. Teachers add their courses in their dashboard here. A new course is in **Courses > Pending Courses** until the
   admin approves it.
3. **Edit website > Orders** has the orders of the website. After "Confirm" the course is in the dashboard of the
   student at the next sign in. A later "Cancel" does not take it away: do that in **Enrollments**.

Both sides need `WEBSITE_KEY` = `DASHBOARD_KEY`, the API of the website needs `EDUEX_URL`, and `APP_URL` here has to
be the address the browser uses. These accounts have no password here, so the apps do not work with them until they
set one with "Forgot password".

## Repaired without a change in the files of EduEx 3.0.1

| Problem                                              | Repaired in                                       |
| ---------------------------------------------------- | ------------------------------------------------- |
| "Pending Instructors" of the menu was not found      | `SiteServiceProvider.php`                         |
| The address that plays videos is limited to videos   | `SafeVideoPath.php`                               |
| Support tickets: error 500, and not in the menu      | `2026_12_24_000001_add_missing_permissions.php`   |
| `/admin/courses/pending` and `/admin/users`: no page | `RepairPages.php`                                 |
| "Go to Website" of students and teachers was wrong    | `RepairPages.php`                                 |
| The picture of an admin without a photo was missing  | `public/assets/images/avatar-1.png` (a new file)  |

## Settings (.env)

| Setting       | Value                                                                       |
| ------------- | --------------------------------------------------------------------------- |
| `WEBSITE_URL` | the address of the website. On this computer: `http://localhost:5173`       |
| `WEBSITE_KEY` | a secret of at least 32 characters, the same as `DASHBOARD_KEY` of the API  |

**With the address of the live website every "Save" changes the live website at once.**

The website reads courses, mentors, posts and categories from `/api/site-content` of this dashboard. For that
the API of the website needs `EDUEX_URL`: the address of this dashboard.

## Real accounts only

Students and teachers need a Gmail address and a mobile number that is not made up. `app/Site/RealAccounts.php` checks
it at every door of the dashboard and of the API of its apps, as `server/src/utils/checkForm.js` does on the website.

## Emails

The API of the website asks this dashboard to send its emails (`app/Site/MailController.php`, the texts are in
`app/Site/SiteMail.php`): a welcome after signing up, congratulations with the time, place and device after
every sign in (a teacher also sees the course), and the link of
"Forgot password". Who signs in at a door of the dashboard, such as `/ppi-admin`, gets the same email
(`app/Site/SignInEmail.php`). When the address of an admin is not Gmail, it goes to `WEBSITE_OFFICE_EMAIL` of the `.env`.

The email account of Settings > SMTP is used. With no host there it is `MAIL_MAILER` of the `.env`: on our cPanel `sendmail`,
so the server sends the emails itself, as `MAIL_FROM_ADDRESS`. Leave the host empty there: that hosting blocks the ports
of Gmail and Zoho. In the DNS of the domain SPF, DKIM (cPanel > Email Deliverability) and DMARC allow the server to send.

`WEBSITE_REPLY_TO` in the `.env` gets the answers. Only an address of our own domain: the relay of the hosting takes an
email with a Gmail address there for spam. cPanel > Track Delivery shows why an email was refused.

When nothing can be sent, "Forgot password" says that the service is not available. Signing up and in still work.

## On this computer

`serve-dashboard.cmd` starts the dashboard at http://localhost:8011 with its own database (port 3308, folder
`D:\DMS-Projects\eduex-dashboard-mysql`). The website: `npm run dev` in its project.

## On the hosting

1. PHP 8.2 or newer and MySQL. The domain points to the folder `public`.
2. Upload the files without `.env`, `php-local`, `tests`, `serve-dashboard.cmd` and the files in `storage/logs`.
3. A new `.env`: `APP_ENV=production`, `APP_DEBUG=false`, the address, the database, a new `APP_KEY`.
4. `php artisan migrate --force`, `php artisan db:seed --force`,
   `php artisan db:seed --class=VersionUpdateSeeder --force` (without it every sign in opens the updater),
   `php artisan storage:link`. For videos: `upload_max_filesize` and `post_max_size` of PHP, at least 64M
5. Change the password of the first admin at once, and delete the demo accounts.
6. Activate the licence with the purchase code.
7. Once: `php artisan site:import https://address-of-the-website --only`. It copies the courses, mentors and
   posts of the website, and hides the demo posts and categories.
8. Once: `php artisan site:brand`. It puts our name, logo and icon into the settings of the dashboard.
9. In the API of the website: `EDUEX_URL` and `DASHBOARD_KEY`, then a new deploy.
