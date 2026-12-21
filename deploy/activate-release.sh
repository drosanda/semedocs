#!/bin/bash
# Runs on the server over SSH (see .github/workflows/deploy.yml): $1 = site dir, $2 = release name.
# Switches `current`, restarts the user service, health-checks, and rolls back on failure.
set -eu
base="$1"; release="$2"
export XDG_RUNTIME_DIR="/run/user/$(id -u)"

prev="$(readlink -f "$base/current" 2>/dev/null || true)"
switch() { ln -sfn "$1" "$base/current.tmp" && mv -Tf "$base/current.tmp" "$base/current"; }

switch "$base/releases/$release"
systemctl --user restart semedocs

for _ in $(seq 1 30); do
  if curl -fsS -o /dev/null http://127.0.0.1:3001/4.0; then
    echo "Release $release is up."
    # keep the 5 newest releases
    ls -1dt "$base"/releases/* | tail -n +6 | xargs -r rm -rf
    exit 0
  fi
  sleep 1
done

echo "Health check failed for $release" >&2
if [ -n "$prev" ] && [ -d "$prev" ]; then
  echo "Rolling back to $prev" >&2
  switch "$prev"
  systemctl --user restart semedocs
fi
exit 1
