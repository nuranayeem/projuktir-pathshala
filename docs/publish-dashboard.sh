#!/usr/bin/env bash
# Puts the folder "dashboard" of main in the branch "dashboard", where cPanel gets it: docs/deploy-cpanel.md
set -euo pipefail
cd "$(dirname "$0")/.."
[ -z "$(git status --porcelain)" ] || { echo 'Commit your changes first'; exit 1; }

git fetch --quiet origin dashboard
new=$(git rev-parse HEAD:dashboard)
if [ "$new" = "$(git rev-parse 'origin/dashboard^{tree}')" ]; then
    echo 'Nothing new'
    exit
fi
commit=$(git commit-tree "$new" -p origin/dashboard -m "Dashboard from $(git rev-parse --short HEAD)")
git push --quiet origin "$commit:refs/heads/dashboard"
git log -1 --stat --format='%h %s' "$commit" | tail -1
