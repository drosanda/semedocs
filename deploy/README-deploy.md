# Production deploy (SSR, GitHub Actions)

Every push to `master` runs `.github/workflows/deploy.yml`: lint, unit tests and the Playwright
tests, then (only if they pass) build, rsync to the server, restart, health check, rollback on failure.
Every pull request to `master` runs `.github/workflows/ci.yml` (lint, unit tests, Playwright).

## GitHub settings
Secrets: `SSH_HOST_PRODUCTION`, `SSH_USER_PRODUCTION`, `SSH_KEY_PRODUCTION` (private key).
Optional secret: `SSH_KNOWN_HOSTS_PRODUCTION` (output of `ssh-keyscan -t ed25519 <host>`; pins the
server, otherwise the workflow trusts the key it sees and warns).
Variables (not secrets): `BASE_URL`, `CDN_URL`, `ORIGIN_URL` (production URLs, for example
`https://seme.framework.web.id`) and optionally `GOOGLE_ANALYTICS_ID`. The deploy fails if a URL is
empty or points to localhost.

## Server, one time (as the deploy user, home dir `~`)
The site dir is `~/sites/semedocs` (`REMOTE_DIR` in the workflow; the unit uses `%h/sites/semedocs`).
```bash
# 1. Node 26 as the nvm default (run.sh uses `nvm use default`)
nvm install 26 && nvm alias default 26

# 2. Folders; add the public key of SSH_KEY_PRODUCTION to ~/.ssh/authorized_keys
mkdir -p ~/sites/semedocs/releases ~/.config/systemd/user
sudo apt install -y rsync curl

# 3. User service; linger keeps it running without a login session and across reboots
cp semedocs.service ~/.config/systemd/user/      # from deploy/ in the repo
sudo loginctl enable-linger "$USER"
systemctl --user daemon-reload && systemctl --user enable semedocs

# 4. The reverse proxy (nginx) must forward to 127.0.0.1:3001.
#    Stop the old PM2 app first (pm2 delete semedocs && pm2 save) so port 3001 is free.
```
The first deploy uploads `run.sh` and the release and starts the service.

## Operations
```bash
systemctl --user status semedocs        # state
journalctl --user -u semedocs -f        # logs
ls ~/sites/semedocs/releases            # last 5 kept
# manual rollback
ln -sfn ~/sites/semedocs/releases/<older> ~/sites/semedocs/current && systemctl --user restart semedocs
```
The old PM2 setup (`deploy.sh`, `ecosystem.config.js`) was removed; deploys only go through the workflow.
