# CMS security and UI foundation

## Confirmed findings and changes
- Public source contained credential defaults. Removed defaults from the primary configuration; rotate all previously committed database, JWT, Cashfree, Resend and installer credentials. Git history, archives and README require separate secret scanning and cleanup. Never assume deletion from current files revokes a credential.
- Replaced reflected CORS with a configurable exact-origin allowlist and removed internal exception details from the global API error response.
- JWT and download signing fail closed without a strong configured secret; JWT validation checks issuer, algorithm, expiry and identity claims. Password provisioning is CLI-only.
- Shared midnight-blue visual tokens, cards, forms, page headers and dashboard shell cover the role portals; mobile navigation closes on route changes and Escape. Added keyboard labels, skip link and reduced-motion support.
- Tracked dependencies (53,029 files), built assets and backup ZIP remain in Git; ignore rules prevent new untracked artifacts but do not remove existing tracked files. Coordinate a separate cleanup with the deployment process.

## Required deployment steps (before merging)
1. Rotate exposed credentials at their providers. Configure environment variables or copy api/config/local.example.php to api/config/local.php and fill in new values on the host. Set CORS_ORIGINS explicitly for cross-origin development or production.
2. Back up the database, deploy to staging first, verify Apache denies access to database dumps, archives and config; do not deploy the repository root or node_modules as public content.
3. Rebuild frontend with npm ci and npm run build in frontend, then deploy the freshly built assets; checked-in dist is not rebuilt by this PR.
4. Test login, forced password change, reset, logout, role isolation, file uploads/downloads, attendance, exams, fee payment sandbox/webhooks, notifications, library, all navigation routes and mobile/desktop layouts. Rotating JWT_SECRET invalidates existing sessions and signed links.
5. Run PHP lint, frontend lint/build and dependency/secret scanning. The remote editing environment does not run a browser, PHP integration tests, or build pipeline; do not mark as production-ready until they pass.

## Scope
This is a first-pass shared-component redesign and targeted hardening, not an exhaustive page-specific UX rewrite or a verified fix for every backend endpoint. No database records or deployed site were modified.
