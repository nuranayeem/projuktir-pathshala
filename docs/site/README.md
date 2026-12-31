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
| `app/Site/`                                       | the whole addition. `AddMenuItem.php` makes the menu item, `AddBackButton.php` the button "Back" of every admin page |
| `config/site.php`, `config/website.php`           | the extra fields, the address and key of the website      |
| `resources/views/site/`, `public/assets/site/`    | the pages                                                 |
| `database/migrations/2026_12_23_000001_…`         | the table `site_details`                                  |
| `tests/Site/`                                     | tests: `php vendor/bin/phpunit -c tests/Site/phpunit.xml` |
| `php-local/`, `serve-dashboard.cmd`               | only for this computer, not for the hosting               |

Courses are in two parts, on the website and here: **Online & Offline** (bought for a batch) and **Recorded**
(videos and free courses). The field **Course type** of a course decides, see `CourseGroups.php`. It also puts
the tabs above the list in **Courses**.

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

## The videos of the students

**Edit website > Success stories > Add new:** choose the category, write the title and paste a YouTube link. The picture
comes from YouTube when none is given, and a course is only needed for the button under the video. "New category" in the
form makes a course category (the same as in **Categories**) without leaving it; a name that is there already is taken.
The list shows the category of every video, and "No video yet" where the website still plays the sample video. The switch **Home page** of a video puts it on the home page or takes it
off; the arrows change the order. Without any video there the whole part is left out of the home page.

## The public pages

The dashboard has no public website of its own any more: `/`, `/courses`, `/blog` … go to the same page of
`WEBSITE_URL` (`app/Site/ToWebsite.php`), so signing out ends on our website.
That is also so for a signed in student: courses are bought on the website. `/verify-certificate` is a page of the website.
A wrong address shows the 404 page of the website, and 403, 419, 429, 500 and 503 a page that looks like it
(`app/Site/ErrorPages.php`).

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

1. A new teacher first opens the link in our email (`server/src/utils/emailCheck.js`), and is then signed in here. The
   dashboard is locked until the approval (`app/Site/LockedTeacher.php`, also for the API of the apps): there is only
   "under review" and a form (`app/Site/TeacherFormController.php`) with the name, phone, own selfie and 30 second
   video, NID or passport, bank statement of the last 90 days, TIN, address proof (a bill of this month or a statement), CV,
   WhatsApp, a link to an older video, a note and the tick for the Privacy Policy and Terms. The video is sent before the rest.
   **Instructors > Application Form** turns the form on or off, and makes each of these required, optional or not asked. The form is on the
   page of the teacher, and **Pending Instructors** shows who has sent it. "Approve" unlocks the dashboard. "Reject" shows the
   reason, and the teacher can send the form again. Both send an email. The numbers are encrypted with `APP_KEY`, and the files are
   in `storage/app/private/site-teacher-forms`: only who may approve instructors can open them.
2. Teachers add their courses in their dashboard here. A new course is in **Courses > Pending Courses** until the
   admin approves it.
3. **Edit website > Orders** has the orders of the website. "Confirm" opens the course in the dashboard of the
   student at once, and a later "Cancel" closes it again. What the student did there is kept (`app/Site/OrderedCourses.php`).
   A course the admin closed in **Enrollments** stays closed until an order for it is confirmed again.
   A confirmed order is also a payment here, one for each course (`app/Site/OrderPayments.php`): the student sees it under
   **Transaction** with a receipt to print, the admin in **Payments**, **Reports** and the revenue. Cancelling the order makes it "Refunded". The
   teacher of the course gets a share of what was paid (`app/Site/TeacherShare.php`), 15% at the start: **Revenue Settings** has the part
   of the institute, 85%. A change there counts for new payments. A refund takes the share back, a sandbox test gives none.
   Once after the update to v1.25, for the older orders: `php artisan site:add-payments`.

Both sides need `WEBSITE_KEY` = `DASHBOARD_KEY`, the API of the website needs `EDUEX_URL`, and `APP_URL` here has to
be the address the browser uses. These accounts have no password here, so the apps do not work with them until they
set one with "Forgot password".

## Messages

**Messages** in the menu has everything visitors send with a form of the website: contact, seminar, newsletter and
blog comments. They stay in the database of the website (`server/src/controllers/admin/messagesController.js`, so the
website needs its new version first); the number in the menu is how many are not read. The answers are in the table
`site_replies` here (`app/Site/Reply.php`), their files in `storage/app/private/site-replies`.

- An answer goes by email in the name that is chosen in "Reply as": the team, an admin or an instructor. The address is
  always `MAIL_FROM_ADDRESS`, another one would be spam. What the person writes back goes to `WEBSITE_REPLY_TO`, or to
  `WEBSITE_CONTACT_EMAIL` when that is empty: it does not come back into "Messages".
- A draft, a planned answer and one that failed can still change. A sent one can not.
- **Planned answers need a timer.** cPanel > Cron Jobs, every minute (`* * * * *`):
  `cd ~/path-of-the-dashboard && /usr/local/bin/php artisan site:send-replies >/dev/null 2>&1`. Without it they wait, and
  the page says so. Who runs `artisan schedule:run` every minute has it already.
- "Delete" of a blog comment takes it off the website too.

## Batches and roll numbers

**Batches** in the menu has the batches of the online and offline courses. Recorded and free courses have none.

- A course gets a short code once, for example `WEB`. Its batches are then `WEB-01`, `WEB-02` …, online and offline
  counted together. The students the course has already go into the first batch. A number never changes.
- The admin gives the days, times and seats, and chooses draft, upcoming or open. The dates do the rest: classes
  running from the first day, finished after the last one. The last day comes from the length of the course (the fields
  "Length in months" or "Length in days") and can be changed.
- On the website an order holds its seat from the moment it is made, also before "Confirm" (`server/src/utils/heldSeats.js`).
  "Cancel" gives it back, so cancel the orders of students who do not come to pay.
- When a batch is full or its classes start, the admission closes and a draft of the next batch is made with the same
  times and seats.
- A student goes into the batch of the order, or the next open one of the same kind. When there is none, the student is
  under "Without batch" and the admin chooses. Cancelling the order gives the seat back.

The website shows the numbered batches that are open or upcoming, and sells one online and one offline batch of a course
at a time: the lowest number that is open. While none is open, the course can not be ordered. The order and its emails
have the batch, and after the payment also the roll number. A course without a code keeps the dates of "Upcoming
batches" in "Edit website", which are the same for all courses.

**Roll numbers** look like `PPI-12260026`: PPI, the month and year, and a serial number that never starts again. A
student gets one with the first paid course, for all courses. A number is never used twice, also when the student is
deleted. Paid means a course that is not free: `Roll.php`.

The teachers have "Batches" for their own courses, the students see both on their first page and in "My Courses"
(`AddBatches.php`). The rules are in `Batch.php`, the pages in `BatchController.php`, the tests in `BatchTest.php`.

## Repaired without a change in the files of EduEx 3.0.1

| Problem                                              | Repaired in                                       |
| ---------------------------------------------------- | ------------------------------------------------- |
| "Pending Instructors" of the menu was not found      | `SiteServiceProvider.php`                         |
| The address that plays videos is limited to videos   | `SafeVideoPath.php`                               |
| Support tickets: error 500, and not in the menu      | `2026_12_24_000001_add_missing_permissions.php`   |
| `/admin/courses/pending` and `/admin/users`: no page | `RepairPages.php`                                 |
| "Go to Website" of students and teachers was wrong    | `RepairPages.php`                                 |
| EPS: `customerState` missing, numbers with letters   | `EpsPayments.php`                                 |
| EPS: another amount counted as paid                  | `EpsPayments.php`                                 |
| EPS: "Success" in the address counted as paid        | `EpsReturn.php`                                   |
| The picture of an admin without a photo was missing  | `public/assets/images/avatar-1.png` (a new file)  |

## EPS and bKash: on, off, sandbox and live

**Settings > Payment Gateways > EPS** and **bKash** decide how the students pay on the website. Each has its own
switch and its own two accounts (`GatewaySettings.php`, `AddGatewayForms.php`,
`GatewayController.php`). Both accounts are kept there, encrypted with the `APP_KEY`, and one click changes between them. The
website asks for them at `/api/site/payment-settings` with the secret key; the `EPS_...` lines of its `.env` do nothing.

- **Sandbox** takes no real money. On the real website only the email addresses under "Who may test" see it.
- An order keeps the account it was made with, also after a change. A test has a badge in **Orders**, and a note in its payment.
- "Save and check the connection" only signs in, it makes no payment. For bKash the website does it
  (`server/src/utils/bkash.js`): bKash allows two sign ins in an hour, and closes for an hour after more. So a refused
  account is asked again after 30 minutes, or at once after a field changed.
- With a new `APP_KEY` both accounts have to be typed again.

## A change here is also a change on the website

The website is told first. When it refuses or does not answer, nothing changes here, and the message says why
(`WebsiteApi.php`). Tests: `tests/Site/SyncTest.php` and `server/test/sync.test.js`.

- **People** (`AccountSync.php`): name, email, phone, password and deleting. A new password signs the person out of the
  website on every device. The password is only on the website.
- **Enrollments and Payments** (`OrderSync.php`): "Cancel" or "Refund" closes that course of the order, and the student can
  buy it again. The order is cancelled when no course of it is open. A closed course is also a refunded payment. Approving
  it again opens it again. "Pending" pages say how many orders of the website wait (`AddPendingOrders.php`).
- **Coupons** (`CouponAnswer.php`): work in the checkout, once for each student.
- **Payment Gateways > Offline**: off means no "Cash" on the website. The website sees it after 5 seconds.
- **Reviews** (`StudentReviewController.php`): students write them in "Reviews". They are on the page of the course after
  the approval, and wait again after a change.
- Pages that do nothing for the website are not in the menus (`HideUnused.php`), but still open with their address.
  `WEBSITE_SHOW_UNUSED=true` shows them.

## Settings (.env)

| Setting       | Value                                                                       |
| ------------- | --------------------------------------------------------------------------- |
| `WEBSITE_URL` | the address of the website. On this computer: `http://localhost:5173`       |
| `WEBSITE_KEY` | a secret of at least 32 characters, the same as `DASHBOARD_KEY` of the API  |

**With the address of the live website every "Save" changes the live website at once.**

The website reads courses, mentors, posts and categories from `/api/site-content` of this dashboard. For that
the API of the website needs `EDUEX_URL`: the address of this dashboard.

## Real accounts only

Students and teachers need an email address, of any domain, and a mobile number that is not made up. `app/Site/RealAccounts.php` checks
it at every door of the dashboard and of the API of its apps, as `server/src/utils/checkForm.js` does on the website.

## Emails

The API of the website asks this dashboard to send its emails (`app/Site/MailController.php`, the texts are in
`app/Site/SiteMail.php`): a welcome after signing up, congratulations with the time, place and device after
every sign in (a teacher also sees the course), and the link of
"Forgot password". Who signs in at a door of the dashboard, such as `/ppi-admin`, gets the same email
(`app/Site/SignInEmail.php`). 
`WEBSITE_OFFICE_EMAIL` of the `.env` is the main address of the office. It gets a notice of its own whenever a student,
teacher or admin signs up or in (`app/Site/OfficeNotice.php`): name, role, email address, time, place and device. It also gets one for
every new order of the website: a cash order at once, an EPS or bKash order when it is paid.
The messages of the contact page go to `WEBSITE_CONTACT_EMAIL`. Without it they go to `info@projuktirpathshala.com` (`config/website.php`).
Who wrote the message and gave an email address gets a thank you, in the language of the website (`message-received`).
A student gets an email after ordering, and when the order is confirmed or cancelled, in the language of the website on the day
of the order. A teacher gets one after the approval, in English (`app/Site/PersonNotice.php`).
After a change in the `.env`: `php artisan config:cache`.

The pictures of the emails are on the website (`client/public/images/email`), so the website needs its new version first.
The social icons are the links of "Edit website": one without an address (`#`) is left out.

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
