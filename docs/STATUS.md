# Status

## Now

A UI refresh and backend cleanup is planned in seven slices. No code has changed yet.

## Done

- 2026-12-07: Reviewed the project and wrote the plan, `docs/plans/2026-12-07-ui-refresh.md`.

## Next

- **Step:** Slice 1, dev environment (`chore/dev-environment`).
- **Read:** `docs/plans/2026-12-07-ui-refresh.md`, section "Slice 1".
- **Model:** Sonnet, medium effort. Slices 1-4 and 7 are routine; use Opus for Slice 5 (payments) and for the design work in Slice 6.
- **Needs Doychin first:** a yes on the two `compose.yaml` changes in Slice 1, and the `.env` key changes listed there.
- **Opening line:** "Read docs/STATUS.md and Slice 1 of docs/plans/2026-12-07-ui-refresh.md, then start Slice 1 on branch chore/dev-environment."

## Git remotes

GitHub (`dombodev/techshop`) is the main repo: fetch, pull, PRs, and merges happen there. GitLab (`dobodev/techshop`) is a push-only backup. `origin` fetches from GitHub and pushes to both. After a merge on GitHub, run `git switch main`, `git pull`, `git push origin main` so GitLab catches up. The pre-2026 branches (`dev`, `feature/*`, `fix/app-structure`, `hotfix/01-update-readme`) exist only on GitLab.

## Lessons worth promoting

None yet.

## Parked

- An `orders` table, payment webhooks, an integer price column, and CI. See "Not in this plan".
- The repository has no `AGENTS.md` or rule copies; `project-bootstrap` would add them.
