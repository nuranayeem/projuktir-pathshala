# প্রযুক্তির পাঠশালা ইনস্টিটিউট

Website of Projuktir Pathshala Institute, built with the MERN stack.

| Part                        | Folder    | State        |
| --------------------------- | --------- | ------------ |
| Frontend (React, Vite)      | `client/` | ready        |
| Backend (Express, MongoDB)  | `server/` | not made yet |
| Dashboard                   |           | not made yet |

## Start

```bash
cd client
npm install
npm run dev
```

Open http://localhost:5173

`npm run build` makes the final files in `client/dist`.

## Pages

| Address            | File in `client/src/pages/` |
| ------------------ | --------------------------- |
| `/`                | `HomePage.jsx`              |
| `/courses`         | `CoursesPage.jsx`           |
| `/courses/3`       | `CourseDetailsPage.jsx`     |
| `/offers`          | `OffersPage.jsx`            |
| `/about`           | `AboutPage.jsx`             |
| `/contact`         | `ContactPage.jsx`           |
| `/blog`            | `BlogPage.jsx`              |
| `/blog/ai-future`  | `PostPage.jsx`              |
| `/mentors`         | `MentorsPage.jsx`           |
| `/mentors/nipa`    | `MentorPage.jsx`            |
| `/reviews`         | `ReviewsPage.jsx`           |
| `/success-stories` | `StoriesPage.jsx`           |
| `/legal/privacy`   | `LegalPage.jsx`             |
| `/sign-in`         | `SignInPage.jsx`            |

## Folders

```
client/
  public/images/   all pictures
  public/fonts/    the Ekush font and its licence
  src/
    pages/         one file for each page. It lists the sections in order
    sections/      the sections, one folder for each page (home, courses, blog ...)
    sections/shared/  sections used on more than one page: Partners, PaymentMethods ...
    blocks/        small parts used again and again: Section, Container, Columns, Button ...
    layout/        parts on every page: TopTicker, Header, Footer ...
    content/       all texts, links and pictures (Bangla and English)
    styles/        fonts, colours, spacing and basic rules
    context/       the chosen language and the visitor who is signed in
    hooks/         small helpers with state: forms, countdown, typing text ...
    utils/         small helper functions: courses, blog, dates ...
```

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

All paths start in `client/src/`.

| I want to ...                    | Open this file                                                   |
| -------------------------------- | ---------------------------------------------------------------- |
| change a text of the home page   | `content/home/<section>.js`                                      |
| change a course                  | `content/courses.js`                                             |
| change the course details page   | `content/courseDetails/`                                         |
| change a blog post               | `content/blog/posts.js`                                          |
| change a mentor                  | `content/mentors.js`                                             |
| change an offer                  | `content/offersPage.js`                                          |
| change reviews or stories        | `content/studentReviews.js`, `content/studentStories.js`         |
| change the policies              | `content/legalPages.js`                                          |
| change the menu                  | `content/header.js`                                              |
| change the phone or social links | `content/site.js`, `content/footer.js`                           |
| move or hide a section           | the page in `pages/` (move or remove a line)                     |
| change the design of a section   | the CSS file next to the section                                 |
| change a colour everywhere       | `styles/variables.css`                                           |
| change the space of all sections | `--section-space` in `styles/variables.css`                      |
| change the fonts                 | `styles/fonts.css`                                               |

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

## What does not work without a backend yet

- Sign in and sign up only save a name in the visitor's own browser. Passwords are not checked or saved.
- Comments and the wishlist are also saved only in the visitor's own browser.
- The contact form and the newsletter form send nothing.
- There is no online payment.

## Next steps

1. `server/`: Node, Express and MongoDB.
2. A dashboard to change everything in `content/` without code.

When the React site goes online, the hosting must use `client` as its root folder
and open `index.html` for every address, so that links such as `/courses/3` work.
