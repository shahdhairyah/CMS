# CMS security and workspace upgrade

This is an incremental upgrade to the existing React/Vite + PHP/MySQL application, not a replacement. Existing database schema, routes and role-specific pages are retained.

## Mandatory before deployment
- Rotate all previously committed database, JWT, Cashfree, Resend and installer credentials. Revoking/rotating is essential: deleting files from a branch does not remove Git history, copies or forks. Do not reuse the old values.
- Set process/hosting environment variables from the names in .env.example (PHP does not automatically read it). Use a unique random JWT key of at least 32 characters, e.g. `php -r 'echo bin2hex(random_bytes(32)), PHP_EOL;'`. Configure exact allowed frontend origin(s), database, verified email sender and payment environment; production payments are now explicitly opt-in.
- JWT key rotation invalidates outstanding login/download tokens. Users must log in again.
- For installations without shell access, arrange secure server configuration; never place secrets in a public directory. Installer web requests now require a separate nonempty installer key via POST/header (not URL). Password repair should be CLI; database migration is CLI only.
- Deploy only built frontend assets and the API. Protect api/config, database scripts, raw SQL, archives, docs and uploads from direct public access according to hosting and download requirements. Back up production DB first.

## Build and validation
```sh
cd frontend
npm ci
npm test
npm run build
cd ..
find api database tests -name '*.php' -print0 | xargs -0 -n1 php -l
php tests/jwt.php
php database/migrate.php --dry-run
```
Run migration after backup and configuration; for a fresh database import database/adit_cms_complete.sql. Do not reset production data. Use Vite dev server and configure its API proxy or VITE_API_URL as appropriate for your environment.

## Changes
- Environment-only secrets; exact CORS allowlist; generic global errors; DB status check fails closed; strict signed JWT claims; removed default download signing secret; generic account recovery responses; installer key guards and CLI-only migration.
- Shared navy/indigo workspace palette, accessible navigation, mobile menu closes on route change and Escape, longest matching menu item, improved common cards/controls, skip link, reduced-motion support, notification response/error handling and dev-only error details.
- Dependency folders, generated builds and stale deployment ZIPs excluded from source control. Rebuild locally rather than reusing old binaries. Existing Git history still contains them.

## Release gate
Run the commands above in an environment with dependencies and PHP; verify all role workflows against a staging MySQL database, especially authentication, password reset email, attendance, assignments, marks, fees and Cashfree webhooks, library, file downloads and mobile layouts. This PR is not a full penetration test or a verified production deployment. Review controller-level authorization and remaining exception handling separately. No production database or payment service was used during preparation.
