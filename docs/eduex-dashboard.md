# EduEx, the Laravel dashboard

Everything on the website can be changed in EduEx: every text, link and picture from the header to
the footer. The visitor sees it after opening or reloading a page. The design stays in this project.

```
EduEx  →  courses, mentors, posts, categories  →  our API  →  the website
EduEx  →  "ওয়েবসাইট এডিট": all sections and lists  →  saved in our API  →  the website
```

While EduEx is only on a computer, our API can not read from it. Then EduEx sends every saved course to our
database instead (`WEBSITE_SEND_COURSES=true` in its `.env`, without `EDUEX_URL` in our API).

## Switch it on

Write the address of EduEx in `EDUEX_URL`: in `server/.env`, or on Vercel in the API project.
Without `EDUEX_URL` everything comes from our own database, as before.

For "ওয়েবসাইট এডিট" both sides need the same secret key, at least 32 characters:

| Where                              | Setting                                       |
| ---------------------------------- | --------------------------------------------- |
| our API (`server/.env`, or Vercel) | `DASHBOARD_KEY`                               |
| EduEx (`.env`)                     | `WEBSITE_KEY`, and `WEBSITE_URL`: the website |

Who has this key can change the website, so it is never in Git, in a chat or in the browser. The two
connections work without each other.

EduEx needs our small addition first. It is in the EduEx folder: `docs/website.md`.

## What comes from where

| Content                                                      | Changed in                 | Saved in         |
| ------------------------------------------------------------ | -------------------------- | ---------------- |
| Courses, curriculum, prices, mentors, blog posts, categories | the pages of EduEx         | EduEx            |
| All sections, reviews, stories, offers, coupons, seminars    | EduEx, under ওয়েবসাইট এডিট | our own database |
| Accounts, orders, comments, messages                         | our API (dashboard-api.md) | our own database |

A new section needs no work in EduEx: its form is built from `server/src/content/`. Our API checks
every change (`checkContent.js`), so a wrong value can not break the website.

The texts of the 503 page stay in `client/src/content/errorPages.js`: it is shown when the API is off.

## Good to know

- After a teacher changes a course, EduEx sets it to "pending". It is not on the website until the
  admin approves it. Its reviews and stories are hidden too in that time.
- A mentor is on the website with a photo and an approved account.
- When EduEx does not answer, the visitors see the last content. A server that has just started has
  none yet: then the website shows its 503 page.
- An order counts the price of EduEx. The student is not enrolled in EduEx: that is the next step.

The code: `server/src/utils/eduex.js`, `lists.js` and `siteContent.js`.
