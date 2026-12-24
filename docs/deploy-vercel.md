# Online on Vercel

The website and the API are two Vercel projects from this same repository.

| Vercel project            | Root Directory | Runs                                                                                                               |
| ------------------------- | -------------- | ------------------------------------------------------------------------------------------------------------------ |
| `projuktir-pathshala-api` | `server`       | the API, as one Vercel Function (`server/index.js`)                                                                |
| `projuktir-pathshala`     | `client`       | the website (Next.js). `/api`, `/uploads`, `robots.txt` and `sitemap.xml` go to the API (`client/next.config.mjs`) |

The database is MongoDB Atlas. Pictures and videos from the dashboard are kept in Vercel Blob,
because a Vercel Function has no disk that stays.

## Settings

API project (`server`), Framework Preset **Express**:

| Name                    | Value                                                        |
| ----------------------- | ------------------------------------------------------------ |
| `MONGODB_URI`           | the address from MongoDB Atlas, with `/projuktir-pathshala`  |
| `JWT_SECRET`            | a long secret text (see `server/.env.example`)               |
| `SITE_URL`              | `https://projuktirpathshala.com`                             |
| `DASHBOARD_URL`         | the address of the dashboard, when there is one              |
| `EDUEX_URL`             | the address of EduEx, when it is online (eduex-dashboard.md) |
| `DASHBOARD_KEY`         | the secret key for the editor in EduEx (eduex-dashboard.md)  |
| `BLOB_READ_WRITE_TOKEN` | set by Vercel when a Blob store (Public) is connected        |

Website project (`client`), Framework Preset **Next.js**:

| Name       | Value                                                  |
| ---------- | ------------------------------------------------------ |
| `API_URL`  | the address of the API project: `https://….vercel.app` |
| `SITE_URL` | `https://projuktirpathshala.com`                       |
| `DASHBOARD_URL` | the server of the dashboard. `/ppi-admin`, `/admin`, `/student` ... of the website come from it (`next.config.mjs`). Needs a new deploy |

`NODE_ENV` is `production` on Vercel by itself. Vercel does not allow `TZ`: the website sets
`Asia/Dhaka` itself in `client/src/instrumentation.js`.

## The first content

From a computer, with the Atlas address in `server/.env` as `MONGODB_URI`:

```bash
npm run seed
npm run make-admin -- <email>
```

## Good to know

- `server/src/index.js` (`npm start`) still works for a normal Node.js server with a disk.
- The limits against robots (`middleware/rateLimit.js`) count in the memory of one function
  instance. Vercel can run more than one, so they are softer there.
