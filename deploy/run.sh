#!/bin/bash
# Started by systemd (deploy/semedocs.service). systemd does not load nvm, so do it here;
# this way a Node upgrade through nvm needs no change to the unit.
export NVM_DIR="${NVM_DIR:-$HOME/.nvm}"
# shellcheck disable=SC1091
. "$NVM_DIR/nvm.sh" --no-use
nvm use --silent default >/dev/null
export NODE_ENV=production HOST=127.0.0.1 PORT=3001
exec node "$(dirname "$0")/current/server/index.mjs"
