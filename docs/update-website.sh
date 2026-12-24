#!/usr/bin/env bash
# On the server: gets the newest version of the website and starts it. docs/deploy-cpanel.md
set -euo pipefail
cd "$(dirname "$0")"
export PATH=/opt/alt/alt-nodejs24/root/usr/bin:$PATH

git fetch --quiet --depth 1 origin website
git reset --quiet --hard FETCH_HEAD
for part in server client; do
    # Only when the packages changed
    sum=$(sha256sum "$part/package-lock.json" | cut -d' ' -f1)
    [ "$(cat "$part/node_modules/.sum" 2>/dev/null || true)" = "$sum" ] && continue
    # The optional packages are only for the build, and big
    npm ci --omit=dev --omit=optional --ignore-scripts --no-audit --no-fund --prefix "$part"
    echo "$sum" > "$part/node_modules/.sum"
done
mkdir -p server/tmp
touch server/tmp/restart.txt
echo "The website is $(git log -1 --format='%h %s')"
