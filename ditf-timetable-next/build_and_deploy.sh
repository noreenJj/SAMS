#!/usr/bin/env bash
#
# Build the Next.js timetable (static export) and stage it into the Laravel public folder.
# Run on your Mac:  bash build_and_deploy.sh
#
set -euo pipefail
cd "$(dirname "$0")"                      # ditf-timetable-next/
REPO_ROOT="$(cd .. && pwd)"
TARGET="$REPO_ROOT/public/timetable"

echo "==> Installing dependencies..."
npm install --legacy-peer-deps

echo "==> Building static export..."
npm run build                             # output:export -> ./out

echo "==> Copying export into $TARGET ..."
rm -rf "$TARGET"
mkdir -p "$TARGET"
cp -R out/* "$TARGET"/

echo
echo "Done. Static site staged at public/timetable/"
echo "Next steps:"
echo "  cd \"$REPO_ROOT\""
echo "  git add ditf-timetable-next public/timetable"
echo "  git commit -m 'Add Next.js (daisyUI + HeroUI) timetable, static export at /timetable'"
echo "  git push origin main"
echo "Then on the server:  cd /var/www/tradefair.tantrade.go.tz && git pull origin main"
echo "Live URL:  https://tradefair.tantrade.go.tz/timetable/"
