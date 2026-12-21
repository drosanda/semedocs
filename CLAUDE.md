@AGENTS.md

## Claude Code
- Project instructions live in `AGENTS.md` (imported above); edit that file, not this one, for shared guidance. Put only Claude-specific notes here.
- Prefer the dedicated Read/Edit/Grep tools over shell equivalents.
- Before finishing, run `yarn lint` and `yarn test:unit`; add `yarn test:e2e` when pages, layouts or config change.
- After changing pages, layouts or `app/data/`, start `yarn dev` (or `yarn build && yarn start`) and check the affected route rather than assuming it works.
