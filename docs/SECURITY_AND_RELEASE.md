# CMS security and design foundation

## Before merging or deploying

This change removes embedded credentials from active configuration, but cannot revoke them or erase prior commits/archives. Treat all formerly committed database, JWT, payment, email and installer secrets as compromised. Rotate them immediately in their respective dashboards, invalidate old sessions, review activity and remove sensitive archives/history through a coordinated owner-approved process. Do not reuse old credentials.

Set server-side environment variables: DB_HOST, DB_PORT (3306), DB_NAME, DB_USER, DB_PASS, JWT_SECRET (at least 32 random characters; use 64 hex characters), FRONTEND_URL, ADIT_ENV (production unless explicitly development). For optional services set CASHFREE_APP_ID, CASHFREE_SECRET_KEY, CASHFREE_ENV (sandbox by default), RESEND_API_KEY. Production Cashfree requires explicit production mode after sandbox verification. The API returns 503 when required configuration is missing. Use hosting-supported environment configuration or deploy to a host that supports it; do not embed credentials in source or frontend variables.

Installation and password provisioning are CLI-only. Do not publish the repository root, backup archives, SQL files, node_modules or developer tooling. Deploy a freshly built frontend/dist and the api folder to the correct document root, retain the supplied rewrite configuration, verify that Apache permits the directives, and keep private uploads outside public paths or route through authorized downloads. Review existing direct upload URLs before tightening their access. The tracked historical dist, node_modules and archives remain in this PR; the ignore rules only prevent new untracked files from being added. Remove existing tracked artifacts after confirming the deployment process and reviewing their contents.

## Validation checklist (not executed in this connector session)

- Run php lint on all PHP files, then php api/tests/security_test.php.
- In a clean frontend checkout, run npm ci, npm test, npm run lint, npm run build; run npm audit and review compatible upgrades.
- Verify login, logout, forced password changes, resets, and role authorization including database outage, expired JWTs, and cross-origin denial.
- Test public home/contact, student, faculty, HOD, admin and librarian routes at mobile and desktop widths; validate tables, forms, dialogs and navigation using keyboard and screen reader.
- Verify assignments, grades, attendance, library, fees, notices, lab manuals and protected file access with disposable test accounts. Use sandbox payment and test email only.
- Verify production health after provisioning rotated credentials; do not deploy this change before doing so.

## Scope

Shared navy/slate palette, cards, form controls, headers, dashboard layout, mobile navigation and keyboard/reduced-motion behavior. This is not a page-by-page redesign or comprehensive penetration test. Further work: route-specific responsive layouts, placeholder admin notices, object-level authorization, upload storage separation, session revocation, password provisioning strategy, dependency and build cleanup, and end-to-end coverage.
