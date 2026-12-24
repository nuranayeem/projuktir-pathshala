# Dashboard API

For the developer who builds the dashboard. The dashboard is a separate app. It changes the
content of the website only through this API. The design stays in the code of the website.

A change is on the website as soon as a visitor opens or reloads a page.

**See and try every request in the browser: http://localhost:5000/api/docs**
Postman and code generators can read http://localhost:5000/api/docs/openapi.json

## Start

1. Start the website: see [README](../README.md). The API runs at `http://localhost:5000/api`.
2. Open an account at http://localhost:5173/sign-in?mode=signup
3. Make it an admin, in the project folder:

    ```bash
    npm run make-admin -- someone@example.com
    ```

4. Run the dashboard at `http://localhost:5174`. For another address, write it in `DASHBOARD_URL`
   in `server/.env` and start the server again.

## Sign in

The server keeps the session in a cookie that JavaScript can not read. Send it with every request:
`credentials: 'include'`.

```js
const API = 'http://localhost:5000/api';

async function callApi(method, path, data) {
    const isForm = data instanceof FormData;
    const response = await fetch(API + path, {
        method,
        credentials: 'include',
        headers: data && !isForm ? { 'Content-Type': 'application/json' } : undefined,
        body: isForm ? data : data && JSON.stringify(data),
    });
    const answer = await response.json();
    if (!response.ok) throw Object.assign(new Error(answer.message.en), answer);
    return answer;
}

await callApi('POST', '/account/sign-in', { login: 'someone@example.com', password, isRemembered: true });
const { user } = await callApi('GET', '/account'); // user.role must be "admin"
await callApi('POST', '/account/sign-out');
```

**Online** the dashboard must be on the same domain as the website, for example
`admin.projuktirpathshalabd.com`, and both need `https`. On another domain the browser does not
send the cookie.

## Errors

Every error has the same shape. `fields` is there when the problem is in a field.

```json
{
    "message": { "bn": "লাল চিহ্নিত ঘরগুলো ঠিক করুন", "en": "Please fix the fields marked in red" },
    "fields": { "cards.0.title": { "bn": "…", "en": "Please fill in this field" } }
}
```

| Status | Meaning                                                    |
| ------ | ---------------------------------------------------------- |
| 400    | wrong data, see `fields`                                   |
| 401    | not signed in                                              |
| 403    | signed in, but not an admin                                |
| 404    | not found                                                  |
| 409    | the id is already used, or the item is used somewhere else |
| 413    | the file is too big                                        |
| 429    | too many tries to sign in                                  |

## Two languages

Most texts have both languages, and both are needed: `{ "bn": "হোম", "en": "Home" }`.
Some names are one plain text, such as `"Facebook"`. Keep the kind that the API gives.

Words like `{number}` or `{query}` in a text are replaced by the website. Keep them.

## 1. Sections: every text, link, picture and video

Everything from the moving strip and the header to the footer is a section, 100 in all.

| Request                      | What it does                                                       |
| ---------------------------- | ------------------------------------------------------------------ |
| `GET /admin/sections`        | all pages with their sections and names: the menu of the dashboard |
| `GET /admin/sections/:id`    | `{ id, content, firstContent, openLists, fixedLists }`             |
| `PUT /admin/sections/:id`    | `{ content }`: saves the **whole** section, not only what changed  |
| `DELETE /admin/sections/:id` | brings the first content back ("Reset")                            |

```js
const { content } = await callApi('GET', '/admin/sections/hero');
content.title.bn = 'নতুন শিরোনাম';
await callApi('PUT', '/admin/sections/hero', { content });
```

**One form for all sections.** Build the form from `content`, not 99 forms by hand:

| Value in `content`                                      | Field in the form                                                                         |
| ------------------------------------------------------- | ----------------------------------------------------------------------------------------- |
| `{ bn, en }`                                            | two text boxes                                                                            |
| text                                                    | one text box                                                                              |
| starts with `/images/`, `/uploads/` or ends with `.mp4` | upload button                                                                             |
| `link`                                                  | link: `/courses`, `/#seminar`, `https://…`, `tel:…`, `mailto:…`, or `#` for "no page yet" |
| starts with `fa-`                                       | icon of [Font Awesome 6 Free](https://fontawesome.com/search?o=r&m=free)                  |
| `color`, `tagColor`                                     | design: only the values that `firstContent` has in that list                              |
| number, true / false                                    | number box, switch                                                                        |
| list                                                    | items that can be added, removed and moved                                                |
| object                                                  | a group of fields                                                                         |

Rules the server checks, so a mistake can not break the website:

- The fields and their kinds must be the same as in `firstContent`. A field that only some items
  of a list have, such as `submenu` in `menuItems`, is optional.
- A list needs at least one item.
- The `id` and `code` values belong to the design. Show them, but do not let people change them.
  New ids can only be added in `courseCategories`, `categoryDetails`, `blogCategories`, `legalPages` and
  `checkoutPage.paymentMethods`.
- These lists always have the same number of items: `seminars.tableHeadings`, `learningApp.phones`,
  `aboutUs.photos`, `aboutUs.badges` and `signUpForm.passwordStrength`.

**A new course category:** first add it to `categoryDetails` (what its courses teach), then to
`courseCategories`, with the same `id`. To delete one, first move its courses, then do it the other
way round.

### Hide, delete and SEO

`server/src/content/layout.js` has the website from top to bottom: the header, every page with its sections,
the footer. A section can be on more than one page, so a place is `page.section`, such as `about.partners`.

| Request                         | What it does                                                                    |
| ------------------------------- | ------------------------------------------------------------------------------- |
| `GET /admin/layout`             | `{ groups }` in their order, with `status`, `changedAt`, `canHide` and `hasSeo` |
| `PUT /admin/layout/home.hero`   | `{ status }`: `live`, `hidden` or `deleted`                                     |
| `GET`, `PUT /admin/seo/about`   | `{ title, description, image }`: what Google and Facebook show                  |

- `deleted` only takes it off the website. Its content stays, and `live` brings it back.
- A hidden page is "not found" (404). Links to it disappear from the menu, the footer and the buttons, and it
  is not in the sitemap.
- Pages that are needed to buy a course and to sign in have `canHide: false`.

## 2. Lists: courses, posts, mentors …

The same requests work for `courses`, `posts`, `mentors`, `reviews`, `stories`, `offers` and `seminars`.

| Request                     | What it does                                                       |
| --------------------------- | ------------------------------------------------------------------ |
| `GET /admin/courses`        | `{ items }`                                                        |
| `GET /admin/courses/3`      | `{ item }`                                                         |
| `POST /admin/courses`       | adds an item at the end, gives `{ item }`                          |
| `PUT /admin/courses/3`      | changes only the sent fields. `null` makes an optional field empty |
| `DELETE /admin/courses/3`   | 409 while something uses it, or when it is the last one            |
| `POST /admin/courses/order` | `{ ids: [3, 1, 2] }`: all ids in their new order                   |

The fields of every list, with comments: [`server/src/models/`](../server/src/models).

- **id:** posts, mentors, offers and seminars need an `id` when they are added. It is the address of
  the page (`/blog/ai-future`) and can not change later: small English letters, digits and hyphens.
  The others get their id from the server. A course can also be sent with its own number, for example
  `24`, when it is still free: EduEx does that.
- **courses:** `category` is an id of `courseCategories`. `type` is `live`, `offline`, `video` or
  `free`. `price` is 0 for a free course. `details` (`description`, `learn`, `tools`, `modules`,
  `jobs`) is optional: what is not there comes from `categoryDetails`. `video` and `freeVideos` are optional.
- **posts:** `category` is an id of `blogCategories`, `author` the id of a mentor, `courseId` the id
  of a course. `date` is `2026-12-19`. Deleting a post also deletes its comments.
- **offers:** either `everyYear: { start: '12-01', end: '12-31' }` or
  `dates: [{ start: '2026-12-01', end: '2026-12-31' }]`. `colors` are two colours.
  `coupon` works in the checkout while the offer runs. It takes `discount` percent off the **regular**
  price (`oldPrice`). With `modeDiscounts: { online: 30, offline: 10, recorded: 0 }` every way to learn
  has its own percent.
- **seminars:** `date` is the day and time with the time zone: `2026-12-21T20:30:00+06:00`.
  Registration closes by itself when the seminar starts.
- **stories:** `video` is optional. Without it the sample video is shown.

## 3. Pictures and videos

| Request                              | What it does                                         |
| ------------------------------------ | ---------------------------------------------------- |
| `POST /admin/media`                  | uploads one `file`, gives `{ item: { id, url, … } }` |
| `GET /admin/media?kind=image&page=1` | the uploaded files, `kind` is `image` or `video`     |
| `DELETE /admin/media/:id`            | 409 while the website shows the file                 |

```js
const form = new FormData();
form.append('file', input.files[0]);
const { item } = await callApi('POST', '/admin/media', form);
content.image = item.url; // "/uploads/1a2b3c.webp": save the url as it is
```

- Pictures: JPG, PNG, WebP or GIF, up to 5 MB. Videos: MP4 or WebM, up to 100 MB.
- In every video field a **YouTube link** works too. It is better for long videos.

**Online on Vercel** the files are kept in Vercel Blob and `item.url` is a full `https://…` address.
A request to Vercel can bring at most 4.5 MB, so `POST /admin/media` takes files up to 4 MB there.
Send bigger files (videos) from the browser straight to Vercel Blob, then save them in the list:

```js
import { upload } from '@vercel/blob/client';

const blob = await upload(`uploads/${file.name}`, file, {
    access: 'public',
    handleUploadUrl: `${API}/api/admin/media/upload-token`, // checks that an admin asks
});
const { item } = await callApi('POST', '/admin/media/blob', { url: blob.url, name: file.name });
content.video = item.url;
```

| Request                          | What it does (only when `BLOB_READ_WRITE_TOKEN` is set)   |
| -------------------------------- | --------------------------------------------------------- |
| `POST /admin/media/upload-token` | the permission for `upload()`. Same file types and sizes  |
| `POST /admin/media/blob`         | `{ url, name }`: saves an uploaded file, gives `{ item }` |

- To show a picture in the dashboard, put the address of the server in front of `/uploads/…`
  (`http://localhost:5000`) and the address of the website in front of `/images/…`
  (`http://localhost:5173`). Online both are the same.

## 4. Orders

A student chooses online, offline or recorded, sends the money by bKash, Nagad or Rocket and writes the
Transaction ID in the checkout. Our team looks for the payment and confirms the order.

| Request                            | What it does                                          |
| ---------------------------------- | ----------------------------------------------------- |
| `GET /admin/orders?status=pending` | orders with the student, courses, total and `payment` |
| `PUT /admin/orders/:id`            | `{ status }`: `confirmed`, `cancelled` or `pending`   |

- Compare `payment.method`, `payment.sender`, `payment.transactionId` and `total` with the real payment
  before `confirmed`. The website can not check it.
- Orders can not be deleted. After `cancelled` the student can order the course again.
- The numbers for the money are in the section `checkoutPage`, in `paymentMethods`.
- The prices come from the course: online and offline add `extraPrice` of the section `batches`,
  recorded is `batches.recorded.discount` percent cheaper.

## 5. What visitors send

Long lists come in pages of 50, the newest first: `{ items, total, page, pages }`. Use `?page=2`.

| Request                                          | What it does                                       |
| ------------------------------------------------ | -------------------------------------------------- |
| `GET /admin/summary`                             | numbers for the first page: new orders, messages … |
| `GET /admin/messages?isRead=false`               | from the contact form                              |
| `PUT /admin/messages/:id`                        | `{ isRead: true }`                                 |
| `DELETE /admin/messages/:id`                     |                                                    |
| `GET /admin/registrations?seminar=ai-automation` | who comes to a seminar                             |
| `DELETE /admin/registrations/:id`                |                                                    |
| `GET /admin/subscribers`, `DELETE …/:id`         | newsletter                                         |
| `GET /admin/comments?post=ai-future`             | comments of the blog                               |
| `POST /admin/comments/:id/reply`                 | `{ mentor: 'hasan', message }`: answer of a mentor |
| `DELETE /admin/comments/:id`                     | with its replies                                   |
| `GET /admin/users?role=teacher&status=pending`   | accounts. Both filters are optional                |
| `PUT /admin/users/:id`                           | `{ status: 'active' }` accepts a teacher           |

## Not in the dashboard

- The design: colours, fonts, spaces and the order of the sections. (Sections can be hidden.)
- The message when the server is down (`client/src/layout/ServerError`), because it can not come from the server.
- The error messages of the forms that the server checks: `server/src/constants/messages.js`.
- Names of days and months: `client/src/content/dates.js`.
- Making someone an admin: only with `npm run make-admin`.
