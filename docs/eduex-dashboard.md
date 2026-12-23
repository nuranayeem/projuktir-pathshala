# EduEx, the Laravel dashboard

The courses, mentors, blog posts and their categories can come from EduEx. A change there is on the
website within 5 seconds, when a visitor opens or reloads a page. The design stays in this project.

```
EduEx (Laravel)  →  our API (server)  →  the website (client)
```

## Switch it on

Write the address of EduEx in `EDUEX_URL`: in `server/.env`, or on Vercel in the API project.
Without `EDUEX_URL` everything comes from our own database, as before.

EduEx needs our small addition first. It is in the EduEx folder: `docs/website.md`.

## What comes from where

| Content                                                         | Place                               |
| --------------------------------------------------------------- | ----------------------------------- |
| Courses, curriculum, prices, mentors, blog posts, categories    | EduEx                               |
| Texts of the pages, reviews, stories, offers, coupons, seminars | our own database (dashboard-api.md) |
| Accounts, orders, comments, messages                            | our own database                    |

## Good to know

- After a teacher changes a course, EduEx sets it to "pending". It is not on the website until the
  admin approves it. Its reviews and stories are hidden too in that time.
- A mentor is on the website with a photo and an approved account.
- When EduEx does not answer, the visitors see the last content. A server that has just started has
  none yet: then the website shows its 503 page.
- An order counts the price of EduEx. The student is not enrolled in EduEx: that is the next step.

The code: `server/src/utils/eduex.js`, `lists.js` and `siteContent.js`.
