#!/usr/bin/env bash
#
# One-shot deploy for the DITF timetable (+ award-night page).
#
#   bash deploy.sh                       # uses a default commit message
#   bash deploy.sh "your commit message" # custom message
#
# Steps: build static export -> stage into repo-root /timetable -> commit -> push -> pull on server.
# You'll be prompted for your GitHub credentials (if not cached) and the server SSH password.
#
set -euo pipefail

MSG="${1:-Update DITF timetable}"
SERVER="tantrade-admin@10.1.79.139"
APP_DIR="/var/www/tradefair.tantrade.go.tz"

# Homebrew/nvm node isn't on a plain bash PATH
export PATH="/opt/homebrew/bin:/usr/local/bin:$PATH"
command -v npm >/dev/null || { echo "npm not found — install Node or fix PATH"; exit 1; }

cd "$(dirname "$0")"                       # ditf-timetable-next/
REPO_ROOT="$(cd .. && pwd)"
TARGET="$REPO_ROOT/timetable"

echo "==> 1/5 Installing dependencies..."
npm install --legacy-peer-deps

echo "==> 2/5 Building static export..."
npm run build                              # output:export -> ./out

echo "==> 3/5 Staging into $TARGET ..."
rm -rf "$TARGET"
mkdir -p "$TARGET"
cp -R out/* "$TARGET"/

echo "==> 4/5 Commit & push..."
cd "$REPO_ROOT"
rm -f .git/index.lock
git add ditf-timetable-next timetable
if git diff --cached --quiet; then
  echo "    (nothing new to commit — pushing anything already committed)"
else
  git commit -m "$MSG"
fi
git push origin main

echo "==> 5/5 Pulling on the server..."
ssh -t "$SERVER" "cd $APP_DIR && git pull origin main"

echo
echo "Done ✅"
echo "  Closing Ceremony : https://tradefair.tantrade.go.tz/timetable/"
echo "  Awards Night     : https://tradefair.tantrade.go.tz/timetable/?event=award-night"
echo
echo "Tip: hard-refresh (Cmd+Shift+R) — index.html isn't content-hashed and may be cached."
