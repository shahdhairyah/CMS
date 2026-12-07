# CMS security and interface upgrade

## Before deployment
- Rotate the exposed database password, JWT signing key, Cashfree credentials, Resend key and installer key. Changing a file does not remove Git history or revoke credentials.
- Review old ZIP backups and repository history for confidential data; remove historical secrets separately and audit production access. Do not merge until the staging checks pass.
- Set environment variables or copy api/config/local.example.php to api/config/local.php on the host only. Set a fresh JWT_SECRET of at least 32 characters. Set CORS_ORIGINS to the exact frontend origin(s); include local development origins only when needed.
- For an existing database back up first and review database/migrate.php; do not run the demo installer on production data.
- For a fresh demo install only, set SETUP_DEFAULT_PASSWORD to a unique temporary value (at least 12 characters), then run php database/install.php. Do not use shared initial passwords in production; provision accounts individually.
- For existing locked demo accounts use php api/setup_passwords.php --status first, then SETUP_DEFAULT_PASSWORD from a secure environment; use CLI only.
- Run cd frontend && npm ci && npm test && npm run build. Publish the resulting dist contents and PHP API using the Apache restrictions in this branch. Do not serve the repository root, database dumps, backups or development dependencies publicly.
- Check the database, all five role logins, mobile navigation, permissions, file downloads, password reset email and Cashfree sandbox before production.
- API now intentionally returns generic 5xx messages and fails closed if account status cannot be checked.

## Scope
Shared dashboard layout, responsive navigation, notification error handling, keyboard navigation, reduced-motion styles, refreshed design tokens, source hygiene and credential hardening. Individual module business logic and visual regressions still require integration testing.
