# Online on cPanel

Everything is on one cPanel account: the website, its API, the dashboard (EduEx) and both databases.

We work only in the branch `main`: `client/` and `server/` are the website, `dashboard/` is EduEx. The two other
branches are what the server gets. A script fills them, never change them by hand.

| Folder on the server | What it is                                                              |
| -------------------- | ----------------------------------------------------------------------- |
| `~/website`          | the website and its API: the branch `website`, already built            |
| `~/website-uploads`  | the pictures and videos from the dashboard. Not in Git: keep a backup   |
| `~/dashboard`        | EduEx: the branch `dashboard`, the same as the folder `dashboard/`      |

Visitors only see `https://projuktirpathshala.com`. LiteSpeed gives every visit to one Node.js program
(`server/app.cjs`). It answers the API itself, shows the website (Next.js), and gets `/ppi-admin`, `/admin`,
`/student`, `/instructor` ... from `https://dashboard.projuktirpathshala.com` (`client/next.config.mjs`).

The server has 1 GB of memory, so the website is built on our computer, not there.

## The Node.js program

cPanel > **Setup Node.js App**: Node.js 24, mode Production, application root `website/server`, address
`projuktirpathshala.com`, startup file `app.cjs`. **Restart** there starts a new version.

## Settings: `~/website/server/.env`

| Name             | Value                                                                    |
| ---------------- | ------------------------------------------------------------------------ |
| `NODE_ENV`       | `production`                                                             |
| `MYSQL_URL`      | `mysql://user:password@localhost/database?socketPath=/var/lib/mysql/mysql.sock`: this server refuses `127.0.0.1`. EduEx has another database: both have a table `users` |
| `JWT_SECRET`     | a long secret text                                                       |
| `SITE_URL`       | `https://projuktirpathshala.com`                                         |
| `EDUEX_URL`      | `https://dashboard.projuktirpathshala.com`                               |
| `DASHBOARD_URL`  | the same address                                                         |
| `DASHBOARD_KEY`  | the same as `WEBSITE_KEY` in `~/dashboard/.env`                          |
| `UPLOADS_FOLDER` | `/home/<account>/website-uploads`                                        |

## A new version of the website

1. On our computer: `npm test`, then `bash docs/build-website.sh`. It builds the website and commits it to the
   branch `website`. Push that branch.
2. In the Terminal of cPanel: `bash ~/website/update.sh`. It gets the branch, installs the packages and starts
   the website again.

The API makes new tables and columns by itself when it starts. It never deletes any.

## A new version of the dashboard

1. On our computer: change the files in `dashboard/`, commit, then `bash docs/publish-dashboard.sh`.
2. In the Terminal of cPanel: `cd ~/dashboard && git fetch origin dashboard && git reset --hard FETCH_HEAD`.
   The settings and uploaded files there are not in Git, so they stay.
