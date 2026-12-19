# প্রযুক্তির পাঠশালা ইনস্টিটিউট — Frontend (React)

The website is being moved to the MERN stack step by step.
**Ready now:** the home page. The other pages still open on the old website.

## Start

```bash
cd client
npm install
npm run dev
```

Open http://localhost:5173

`npm run build` makes the final files in `client/dist`.

## Folders

```
client/
  public/images/      all pictures
  src/
    pages/            one file for each page. HomePage.jsx lists the sections in order
    sections/home/    one folder for each section: Hero, AboutUs, Faq ...
    blocks/           small parts used again and again: Section, Container, Columns, Button ...
    layout/           parts on every page: TopTicker, Header, Footer ...
    content/          all texts, links and pictures (Bangla and English)
    styles/           colours, spacing and basic rules
    context/          the chosen language
    hooks/            small helpers with state: typing text, counting numbers ...
    utils/            small helper functions: links, courses, search ...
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

| Block       | What you can set                        |
| ----------- | --------------------------------------- |
| `Section`   | `background` (white / light), `height`, `id` |
| `Container` | `width`, `height`                       |
| `Columns`   | `count` (2, 3 or 4), `gap`              |
| `Button`    | `link`, `color`, `size`, `icon`         |

`height`, `width` and `gap` are optional.

## Common changes

| I want to ...                    | Open this file                                   |
| -------------------------------- | ------------------------------------------------ |
| change a text, link or picture   | `src/content/home/<section>.js`                  |
| change a course                  | `src/content/courses.js`                         |
| change the menu                  | `src/content/header.js`                          |
| change the phone or social links | `src/content/site.js`, `src/content/footer.js`   |
| move or hide a section           | `src/pages/HomePage.jsx` (move or remove a line) |
| change the design of a section   | `src/sections/home/<Section>/<Section>.css`      |
| change a colour everywhere       | `src/styles/variables.css`                       |
| change the space of all sections | `--section-space` in `src/styles/variables.css`  |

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

## Next steps

1. The other pages, one by one. When a page is ready, add its link in `src/utils/pageUrl.js`.
2. `server/`: Node, Express and MongoDB.
3. A dashboard to change everything in `src/content/` without code.
   The content files are already separate, so the pages will not need to change much.
