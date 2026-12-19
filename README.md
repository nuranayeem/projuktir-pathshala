# প্রযুক্তির পাঠশালা ইনস্টিটিউট

Website of Projuktir Pathshala Institute, built with the MERN stack.

| Part                       | Folder    | State        |
| -------------------------- | --------- | ------------ |
| Frontend (React, Vite)     | `client/` | ready        |
| Backend (Express, MongoDB) | `server/` | first part   |
| Dashboard                  |           | not made yet |

## Start

You need Node.js and MongoDB on the computer.

The first time, in the project folder:

```bash
npm install
npm run setup
```

Copy `server/.env.example` to `server/.env` and write a secret text in `JWT_SECRET`
(the file shows how to make one). Then put the first content into the database:

```bash
npm run seed
```

Every day:

```bash
npm run dev
```

This starts the server and the website together. Open http://localhost:5173

| Command         | What it does                                                             |
| --------------- | ------------------------------------------------------------------------ |
| `npm run dev`   | starts the server (5000) and the website (5173)                          |
| `npm run seed`  | fills empty collections. What is already in the database is not changed  |
| `npm test`      | tests the API with its own test database                                 |
| `npm run build` | makes the final website in `client/dist`                                 |
| `npm start`     | online (`NODE_ENV=production`): one server for the API and `client/dist` |

## Pages

| Address                     | File in `client/src/pages/` |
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
| `/sign-in`                  | `SignInPage.jsx`            |

A seminar opens as a popup when a visitor clicks its button. The same address opened from Google
or a shared link shows the whole page.

## Google

- `server/src/controllers/seoController.js` puts the title and text of every seminar and policy
  (`/legal/...`) into its page.
- `/sitemap.xml` lists all pages, also new ones from the database. `/robots.txt` points to it.
- `SITE_URL` in `server/.env` must be the address of the real website.
- When the website is online, add `/sitemap.xml` in Google Search Console.

## Folders

```
client/
  public/images/   all pictures
  public/fonts/    the Ekush font and its licence
  src/
    pages/         one file for each page. It lists the sections in order
    sections/      the sections, one folder for each page (home, courses, blog ...)
    sections/shared/  sections used on more than one page: Partners, PaymentMethods ...
    components/    small parts used again and again: Section, Container, Columns, Button ...
    layout/        parts on every page: TopTicker, Header, Footer ...
    services/      api.js talks to the server
    content/       all texts, links and pictures (Bangla and English)
    styles/        fonts, colours, spacing and basic rules
    context/       the chosen language and the visitor who is signed in
    hooks/         small helpers with state: forms, countdown, typing text ...
    utils/         small helper functions: courses, blog, dates ...
```

```
server/
  .env             settings and secrets. Never on GitHub
  src/
    index.js       starts the server
    app.js         one line for each part of the API
    config/        settings from .env, the connection to MongoDB
    routes/        the addresses of the API
    controllers/   what happens at every address
    models/        what a course, a post, a user ... has in the database
    middleware/    limits against robots, errors
    utils/         checks what visitors send, passwords, sign in cookie
    constants/     error messages in Bangla and English
    seed/          the first content of the database
  test/            tests of the API
```

## API

| Address                       | What it does                                                  |
| ----------------------------- | ------------------------------------------------------------- |
| `GET /api/content`            | courses, posts, mentors, reviews, stories, offers, seminars   |
| `GET /api/account`            | who is signed in                                              |
| `POST /api/account/sign-up`   | opens an account. Teachers stay "pending" until we check them |
| `POST /api/account/sign-in`   | by email or mobile number                                     |
| `POST /api/account/sign-out`  |                                                               |
| `GET /api/comments?post=<id>` | comments under a blog post                                    |
| `POST /api/comments`          | writes a comment                                              |
| `PUT /api/comments/<id>/like` | likes it, or takes the like back                              |
| `DELETE /api/comments/<id>`   | only by the visitor who wrote it                              |
| `POST /api/messages`          | the form on the contact page                                  |
| `POST /api/registrations`     | registration for a free seminar, until it starts              |
| `POST /api/subscribers`       | the newsletter form                                           |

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

Courses, blog posts, mentors, reviews, stories, offers and seminars are in the **database**.
Until the dashboard is ready, change them with MongoDB Compass (database `projuktir-pathshala`).
The files in `server/src/seed/data/` are only for an empty database.

The other paths start in `client/src/`.

| I want to ...                    | Open this                                    |
| -------------------------------- | -------------------------------------------- |
| change a text of the home page   | `content/home/<section>.js`                  |
| change the course details page   | `content/courseDetails/`                     |
| change the policies              | `content/legalPages.js`                      |
| change the menu                  | `content/header.js`                          |
| change the phone or social links | `content/site.js`, `content/footer.js`       |
| move or hide a section           | the page in `pages/` (move or remove a line) |
| change the design of a section   | the CSS file next to the section             |
| change a colour everywhere       | `styles/variables.css`                       |
| change the space of all sections | `--section-space` in `styles/variables.css`  |
| change the fonts                 | `styles/fonts.css`                           |

## Fonts

| Where            | Bangla             | English     |
| ---------------- | ------------------ | ----------- |
| Titles (h1 - h4) | Ekush              | Google Sans |
| All other text   | Noto Serif Bengali | Google Sans |

Ekush is in `client/public/fonts`, the other two are loaded from Google Fonts in `client/index.html`.

## A new page

1. Make `pages/<Name>Page.jsx` and its sections in `sections/<name>/`.
2. Add a `<Route>` in `App.jsx`.
3. Add its link in `content/header.js` or `content/footer.js`.

## Two languages

Every text has a Bangla and an English version:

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

- Password reset by email, and sign in with Google or Facebook.
- Online payment and course enrollment.
- The wishlist and the offer reminders are saved only in the visitor's own browser.
- Messages, subscribers, seminar registrations and teacher applications can be seen only in MongoDB Compass.

## Next steps

1. A dashboard for the admin: content, messages, comments, teachers and students.
2. Enrollment and online payment.

When the website goes online it needs a hosting for Node.js and an online database (MongoDB Atlas),
with its own `MONGODB_URI`, `JWT_SECRET` and `NODE_ENV=production`.
