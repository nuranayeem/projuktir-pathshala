#!/usr/bin/env bash
# Builds the website and puts it in the branch "website", ready for cPanel: docs/deploy-cpanel.md
set -euo pipefail
cd "$(dirname "$0")/.."
[ -z "$(git status --porcelain)" ] || { echo 'Commit your changes first'; exit 1; }

export DASHBOARD_URL=https://dashboard.projuktirpathshala.com SITE_URL=https://projuktirpathshala.com
npm run build --prefix client

folder=$(mktemp -d)
git worktree prune
if git show-ref --quiet refs/heads/website; then git worktree add --quiet "$folder/site" website
else git worktree add --quiet --orphan -b website "$folder/site"; fi
site="$folder/site"
find "$site" -mindepth 1 -maxdepth 1 ! -name .git -exec rm -rf {} +

git archive HEAD server client/public client/package.json client/package-lock.json client/next.config.mjs |
    tar -x -C "$site" --exclude=server/test
tar -c --exclude=.next/cache --exclude=.next/dev --exclude=.next/trace* --exclude=.next/diagnostics -C client .next |
    tar -x -C "$site/client"
cp docs/update-website.sh "$site/update.sh"
printf 'node_modules\n.env\n*.log\ntmp\n' > "$site/.gitignore"

git -C "$site" add -A
git -C "$site" commit --quiet -m "Website from $(git rev-parse --short HEAD)" || echo 'Nothing new'
git worktree remove --force "$site"
git log -1 --stat --format='%h %s' website | tail -1
