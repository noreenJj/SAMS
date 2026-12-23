#!/usr/bin/env bash
# Build the map app and put it where SAMS serves it (public/ground-map).
set -euo pipefail
cd "$(dirname "$0")"
[ -d node_modules ] || npm ci
npx next build
rsync -a --delete out/ ../../public/ground-map/
