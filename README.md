# প্রযুক্তির পাঠশালা ইনস্টিটিউট

Website of Projuktir Pathshala Institute, built with Next.js, Express and MySQL.

| Part                       | Folder    | State                                                         |
| -------------------------- | --------- | ------------------------------------------------------------- |
| Frontend (Next.js, React)  | `client/` | ready                                                         |
| Backend (Express, MySQL)   | `server/` | ready                                                         |
| Dashboard (EduEx, Laravel) | `dashboard/` | ready, see [its README](dashboard/README.md)               |

## Start

You need Node.js and MySQL (or MariaDB) on the computer, with an empty database.

The first time, in the project folder:

```bash
npm install
npm run setup
```

Copy `server/.env.example` to `server/.env` and write a secret text in `JWT_SECRET`
(the file shows how to make one) and your database in `MYSQL_URL`. Then put the first content into the database:

```bash
npm run seed
```

Every day:

```bash
npm run dev
```

This starts the server and the website together. Open http://localhost:5173

| Command                         | What it does                                                            |
| ------------------------------- | ----------------------------------------------------------------------- |
| `npm run dev`                   | starts the server (5000) and the website (5173)                         |
| `npm run seed`                  | fills empty collections. What is already in the database is not changed |
| `npm run make-admin -- <email>` | lets this account use the dashboard API                                 |
| `npm test`                      | tests the API with its own test database                                |
| `npm run build`                 | makes the final website in `client/.next`                               |
| `npm start`                     | online (`NODE_ENV=production`): one server for the API and the website  |

## Pages

| Address                     | File in `client/src/views/` |
| --------------------------- | --------------------------- |
| `/`                         | `HomePage.jsx`              |
| `/courses`                  | `CoursesPage.jsx`           |
| `/courses/3`                | `CourseDetailsPage.jsx`     |
| `/offers`                   | `OffersPage.jsx`            |
| `/about`                    | `AboutPage.jsx`             |
| `/contact`                  | `ContactPage.jsx`           |
| `/blog`                     | `BlogPage.jsx`              |
| `/blog/ai-future`           | `PostPage.jsx`              |
| `/mentors`                  | `MentorsPage.jsx`           |
| `/mentors/nipa`             | `MentorPage.jsx`            |
| `/reviews`                  | `ReviewsPage.jsx`           |
| `/success-stories`          | `StoriesPage.jsx`           |
| `/legal/privacy`            | `LegalPage.jsx`             |
| `/seminars/web-development` | `SeminarPage.jsx`           |
| `/cart`                     | `CartPage.jsx`              |
| `/checkout`                 | `CheckoutPage.jsx`          |
| `/orders`                   | `OrdersPage.jsx`            |
| `/sign-in`                  | `SignInPage.jsx`            |
| `/dashboard`                | `DashboardPage.jsx`         |

Next.js finds the page of an address in `client/src/app/`: `app/courses/[id]/page.jsx` shows
`CourseDetailsPage.jsx` for `/courses/3`. The server draws every page first, with its title and text
for Google, then the page works in the browser as before.

A seminar opens as a popup when a visitor clicks its button (`app/@popup/(.)seminars/[id]`). The same
address opened from Google or a shared link shows the whole page.

## Accounts

- **Student:** signs up and is ready at once. **Teacher:** signs up and waits until the admin approves in EduEx.
- After signing in both go to `/dashboard`, and from there to their own dashboard in EduEx, already signed in:
  `server/src/utils/dashboard.js`. It needs `EDUEX_URL` and `DASHBOARD_KEY`.
- **Admin:** `/ppi-admin`. The dashboard has the address of the website (`client/next.config.mjs`).

## Buying a course

Course page (online, offline or recorded) > cart > checkout > `/orders`.

- The cart is in the visitor's browser (`CartContext.jsx`). The checkout and `/orders` need an account.
- The student sends the money by bKash, Nagad or Rocket and writes the Transaction ID. The order is
  "pending" until our team finds the payment and confirms it with the dashboard API.
- Only the prices of the server count: `server/src/utils/prices.js`.
- The numbers for the money are in the section `checkoutPage` (`server/src/content/orderPages.js`).

## Google

- Every page comes from the server with its title and text, in the language of the visitor:
  `client/src/server/pageInfo.js`. The home page, every seminar and every policy (`/legal/...`) also
  have the photo for Facebook and details for Google (schema.org).
- `/sitemap.xml` lists all pages, also new ones from the database. `/robots.txt` points to it.
- `SITE_URL` in `server/.env` must be the address of the real website.
- When the website is online, add `/sitemap.xml` in Google Search Console.

## Folders

```
client/
  next.config.mjs  settings of Next.js. /api and /uploads go to the server
  public/images/   all pictures
  public/fonts/    the Ekush font and its licence
  src/
    app/           the addresses of the website (Next.js): which page each one shows
    server/        what the server does before a page is drawn: the content, the title for Google
    router/        links and addresses for the pages (Link, useNavigate, useParams ...)
    views/         one file for each page. It lists the sections in order
    sections/      the sections, one folder for each page (home, courses, blog ...)
    sections/shared/  sections used on more than one page: Partners, PaymentMethods ...
    components/    small parts used again and again: Section, Container, Columns, Button ...
    layout/        parts on every page: TopTicker, Header, Footer ...
    services/      api.js talks to the server
    content/       gives the pages the content that comes from the server
    styles/        fonts, colours, spacing and basic rules
    context/       the chosen language, the visitor who is signed in and the cart
    hooks/         small helpers with state: forms, countdown, typing text ...
    utils/         small helper functions: courses, blog, dates ...
```

```
server/
  .env             settings and secrets. Never on GitHub
  src/
    index.js       starts the server
    app.js         one line for each part of the API
    website.js     online the same server also shows the website (client/)
    config/        settings from .env, the start of the database
    database/      MySQL under the models: tables, search, save
    routes/        the addresses of the API
    controllers/   what happens at every address
    docs/          the description of the API for /api/docs
    content/       the first texts, links and pictures of every section (Bangla and English)
    models/        what a course, a post, a user ... has in the database
    middleware/    limits against robots, errors
    utils/         checks what visitors send, passwords, sign in cookie
    constants/     error messages in Bangla and English
    scripts/       makes an account an admin
    seed/          the first content of the database
  test/            tests of the API
  uploads/         pictures and videos from the dashboard. Not on GitHub
```

## API

| Address                       | What it does                                                              |
| ----------------------------- | ------------------------------------------------------------------------- |
| `GET /api/content`            | all sections, courses, posts, mentors, reviews, stories, offers, seminars |
| `GET /api/account`            | who is signed in                                                          |
| `POST /api/account/sign-up`   | opens an account, only with a Gmail address and a real mobile number. Teachers stay "pending" until we check them |
| `POST /api/account/sign-in`   | by email or mobile number                                                 |
| `POST /api/account/sign-out`  |                                                                           |
| `POST /api/account/forgot-password` | sends a link for a new password by email. It works once, for an hour |
| `POST /api/account/reset-password`  | the new password, from the page of the link                          |
| `GET /api/comments?post=<id>` | comments under a blog post                                                |
| `POST /api/comments`          | writes a comment                                                          |
| `PUT /api/comments/<id>/like` | likes it, or takes the like back                                          |
| `DELETE /api/comments/<id>`   | only by the visitor who wrote it                                          |
| `POST /api/messages`          | the form on the contact page                                              |
| `POST /api/registrations`     | registration for a free seminar, until it starts                          |
| `POST /api/subscribers`       | the newsletter form                                                       |
| `GET /api/orders`             | the orders of the signed in student                                       |
| `POST /api/orders`            | buys the courses of the cart                                              |
| `POST /api/orders/coupon`     | what a coupon takes off                                                   |
| `POST /api/account/dashboard` | the address that opens the own dashboard in EduEx, signed in              |

**http://localhost:5000/api/docs** shows every address of the dashboard API and can try it in the browser.
It works only on the computer of a developer, not online. The rules and examples are in
[docs/dashboard-api.md](docs/dashboard-api.md).

## How a section is made

It works like Elementor: take a Section, put a Container in it, then Columns, then the content.

```jsx
<Section background="light" height="600px">
    <Container width="1200px">
        <SectionTitle title="Our mentors" text="Learn from people who do the work" />

        <Columns count={4} gap="22px">
            <div className="mentor-card">...</div>
            <div className="mentor-card">...</div>
        </Columns>
    </Container>
</Section>
```

| Block       | What you can set                             |
| ----------- | -------------------------------------------- |
| `Section`   | `background` (white / light), `height`, `id` |
| `Container` | `width`, `height`                            |
| `Columns`   | `count` (2, 3 or 4), `gap`                   |
| `Button`    | `link`, `color`, `size`, `icon`              |

`height`, `width` and `gap` are optional.

## Common changes

All texts, links, pictures and videos can be changed with the dashboard API. What the dashboard
saves is in the **database**. The files in `server/src/content/` and `server/src/seed/data/` are the
first content: a section that was never changed in the dashboard shows its file.

| I want to ...                     | Open this                                                          |
| --------------------------------- | ------------------------------------------------------------------ |
| change a text, picture or video   | the dashboard, or the first content in `server/src/content/`       |
| change a course, post, mentor ... | the dashboard, or phpMyAdmin |
| hide a page or a section          | the dashboard, or `server/src/content/layout.js`                   |
| move a section                    | the page in `client/src/views/` (move a line)                      |
| change the design of a section    | the CSS file next to the section                                   |
| change a colour everywhere        | `client/src/styles/variables.css`                                  |
| change the space of all sections  | `--section-space` in `client/src/styles/variables.css`             |
| change the fonts                  | `client/src/styles/fonts.css`                                      |

### A new section

1. Write its first content in `server/src/content/` and add the file to `defaults.js`.
2. Add its name to `server/src/content/catalog.js` and to `client/src/content/sections.js`.
3. Add it to its page in `server/src/content/layout.js`, and in the page with `isShown('page.section')`.

## Fonts

| Where            | Bangla             | English     |
| ---------------- | ------------------ | ----------- |
| Titles (h1 - h4) | Ekush              | Google Sans |
| All other text   | Noto Serif Bengali | Google Sans |

Ekush is in `client/public/fonts`, the other two are loaded from Google Fonts in `client/src/app/layout.jsx`.

## A new page

1. Make `views/<Name>Page.jsx` and its sections in `sections/<name>/`. It starts with `'use client';`.
2. Make `app/<address>/page.jsx` that shows it, with its title (see `app/about/page.jsx`).
3. Import it in `layout/Website/Website.jsx` too, so its CSS is always there, like the other pages.
4. Add its link to the `menuItems` or `footer` section.

## Two languages

Every text has a Bangla and an English version. A new visitor, Google and shared links get English first:
`client/src/utils/firstLanguage.js`.

```js
title: { bn: 'সর্বশেষ লেখা', en: 'Latest Posts' }
```

In a component, `t(title)` gives the text in the language the visitor has chosen.

## CSS rules

- Every section has its own CSS file, next to its JSX file.
- One property on each line.
- Class names say what they are: `.mentor-card`, `.mentor-photo`.
- Desktop first, then the smaller screens at the end of the file.

## Not ready yet

- Automatic payment (SSLCommerz or bKash). Now our team checks every payment.
- The video classes of a recorded course on the website, for the students who bought it.
- The wishlist and the offer reminders are saved only in the visitor's own browser.

## Next steps

1. The rest of the dashboard: [docs/eduex-dashboard.md](docs/eduex-dashboard.md) has what comes from EduEx now.
2. The video classes for the students, and automatic payment.

**Online** everything runs on cPanel: the steps are in [docs/deploy-cpanel.md](docs/deploy-cpanel.md).

Another hosting needs Node.js 22 or newer and MySQL, with its own `MYSQL_URL`, `JWT_SECRET`, `DASHBOARD_URL`
and `NODE_ENV=production`: `npm run setup`, `npm run build`, then `npm start`. One Node.js server shows the
API and the website (Next.js) at the same address.

The pictures from the dashboard are files in `server/uploads`. The hosting needs a disk that keeps its files
after a new deploy (VPS, cPanel, or a hosting with a persistent disk). `UPLOADS_FOLDER` can point to it.
