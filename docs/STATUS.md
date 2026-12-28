# Status

## Now

Slice 1 of the seven-slice UI refresh is in: the compose file no longer publishes MySQL on the host, database settings come from one set of `DB_*` variables, and `ops/gate.sh` exists.

Pages link to `public/...` while Apache serves from `public/`, so `public/.htaccess` rewrites that prefix away. Slice 6 rewrites the views and seed image paths and can drop the rule.

The gate is **red** on problems that predate the slice:

- PHPCS: `.phpcs.xml.dist` lists `**/*.php`, which PHPCS cannot resolve. Naming the folders shows 4 auto-fixable errors in `Cart.php`, `public/index.php` and `checkout.php`.
- PHPUnit: 5 errors in `CartTest`, which builds a real `Paypal` object (needs credentials, calls PayPal). Slice 4 replaces these tests.
- PHPStan passes.

## Done

- 2026-12-28: Slice 1, dev environment.
- 2026-12-07: Reviewed the project and wrote the plan, `docs/plans/2026-12-07-ui-refresh.md`.

## Next

- **Step:** Slice 2, remove template assets (`chore/remove-template-assets`).
- **Read:** `docs/plans/2026-12-07-ui-refresh.md`, section "Slice 2".
- **Model:** Sonnet, medium effort. Use Opus for Slice 5 (payments) and for the design work in Slice 6.
- **Needs Doychin first:** whether to repair the PHPCS ruleset and the 4 style errors before or during Slice 2.
- **Opening line:** "Read docs/STATUS.md and Slice 2 of docs/plans/2026-12-07-ui-refresh.md, then start Slice 2 on branch chore/remove-template-assets."

## Git remotes

GitHub (`dombodev/techshop`) is the main repo: fetch, pull, PRs, and merges happen there. GitLab (`dobodev/techshop`) is a push-only backup. `origin` fetches from GitHub and pushes to both. After a merge on GitHub, run `git switch main`, `git pull`, `git push origin main` so GitLab catches up. The pre-2026 branches (`dev`, `feature/*`, `fix/app-structure`, `hotfix/01-update-readme`) exist only on GitLab.

## Lessons worth promoting

None yet.

## Parked

- An `orders` table, payment webhooks, an integer price column, and CI. See "Not in this plan".
- The repository has no `AGENTS.md` or rule copies; `project-bootstrap` would add them.
