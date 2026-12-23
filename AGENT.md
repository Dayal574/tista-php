# AGENT.md — Tista PHP Implementation Guide

This file defines how an AI coding agent (including Claude Code) must implement Tista PHP in this repository. Read this file and the project specifications before changing code.

## 1. Project Identity and Current Status

**Project:** Tista PHP  
**Repository:** `Dayal574/tista-php`  
**Tagline:** Write PHP. Build Faster. Stay in Control.  
**Target:** PHP 8.4+, MySQL/MariaDB  
**Product type:** Lightweight, function-first PHP development starter kit.

The repository currently contains the product specification and documentation. It is **not yet a runnable framework implementation**. Your job is to turn the approved specification into a working, tested project without changing its product philosophy.

### Required reading

Before implementation, read these files in full:

1. `README.md` — current project status and public overview.
2. `to-do.md` — original Bengali specification. Treat this as a primary product reference.
3. `to-do-english.md` — English edition of the specification.

If the two specifications appear to differ, do not silently choose one or invent a third behavior. Compare the relevant sections, preserve the explicit behavior described in the Bengali original, and document any genuine ambiguity for the maintainer. Do not rewrite or delete either specification while implementing.

## 2. Non-Negotiable Product Principles

- **Simplicity over unnecessary complexity.**
- **Developer freedom over framework restrictions.**
- Provide a function-based developer API, even if the internal implementation uses classes.
- Keep the core lightweight. Optional features must not become mandatory core dependencies.
- Do not force developers to use MVC, Controllers, Models, Services, or OOP.
- Developers may write procedural PHP and HTML directly in page entry files.
- Developers may optionally organize their own code with classes and Composer PSR-4 autoloading.
- Manual `require_once` must remain possible.
- Published Admin Panel source files belong to the developer and must be customizable.
- Do not introduce a separate `views/` directory. The approved design keeps pages and reusable UI files in their respective public directories.
- Do not market or architect Tista PHP as a Laravel or WordPress replacement.
- Avoid unnecessary abstractions, magic behavior, and hidden side effects.

Do not add a feature merely because it is common in other frameworks. Add it only when required by the specification or approved by the maintainer.

## 3. Implementation Workflow

Work incrementally. Do not attempt a huge, unreviewable one-shot implementation.

### Phase 0 — Repository audit and implementation plan

1. Inspect the entire repository, current branch, existing files, and Git status.
2. Confirm the current documented status and identify any existing implementation before creating files.
3. Produce a concise implementation checklist with dependencies between tasks.
4. Do not overwrite documentation or existing user work.
5. If a required behavior is ambiguous and materially affects architecture or security, ask the maintainer before committing to an irreversible design.

### Phase 1 — Project foundation

Implement the minimal runnable project skeleton:

- `composer.json` with PHP `^8.4` and PSR-4 mapping for application code.
- `app/`, `config/`, `core/`, `database/`, `public/`, and `storage/` directories according to the specification.
- A bootstrap process that loads Composer autoloading, configuration, and global helper functions.
- A root `artisan` CLI entry point.
- A safe example configuration and `.env.example`.
- A `.gitignore` that excludes secrets, runtime logs, sessions, cache, and installed dependencies where appropriate.

The actual web document root must be `public/`. Never expose `app/`, `config/`, `core/`, `database/`, `storage/`, `.env`, or `vendor/` through the web server.

### Phase 2 — Bootstrap, configuration, and HTTP foundation

Implement small, testable internal components for:

- Application bootstrap and lifecycle.
- Configuration loading and validation.
- Environment variable loading, if included, without committing real secrets.
- Request and response helpers.
- URL and asset URL generation.
- Consistent exception/error handling.

Avoid a service container or dependency injection framework unless a concrete requirement proves it necessary.

### Phase 3 — Folder-based routing

The routing contract is:

| Browser URL | Internal entry file |
|---|---|
| `/` | `public/index.php` |
| `/about` | `public/about/index.php` |
| `/contact` | `public/contact/index.php` |
| `/admin` | `public/admin/index.php` |
| `/admin/users` | `public/admin/users/index.php` |

Requirements:

- Every public page directory uses its `index.php` as its entry point.
- Clean URLs are used in the browser.
- The web server internally rewrites a clean URL to the corresponding entry file.
- Direct browser requests to any `.php` URL, including `/index.php` and `/admin/index.php`, must be denied.
- Existing static files (CSS, JS, images, fonts, etc.) must still be served directly.
- Do not allow path traversal, encoded traversal, null-byte tricks, or resolution outside `public/`.
- A missing page must produce a deliberate 404 response, not an uncontrolled PHP warning or filesystem disclosure.
- Do not execute arbitrary PHP files just because they exist under `public/`; only the intended page entry convention is executable.

Provide tested Apache and Nginx examples. Treat them as alternative server configurations. Verify location/rewrite precedence and PHP-FPM behavior; do not assume a configuration snippet is safe without testing its intended routing behavior.

### Phase 4 — Reusable partials, components, and content

Expose the intended function-based API, including:

- `getHeader()`
- `getFooter()`
- `getSidebar()`
- `getPartial($directory, $name)`
- `getComponent($directory, $name)`
- `getContent($directory, $name)`

Use the exact resolver behavior below.

#### When no directory argument is supplied

1. Determine the currently executing page directory.
2. Search for the requested file in that page's relevant folder (for example, `partials/header.php`).
3. If not found, search each parent directory in turn.
4. Stop at `public/`; never search above the public root.
5. If no matching file exists, create the required folder/file under the **calling page's own directory**, not under a parent.
6. This auto-creation behavior is allowed in production as well as development. Do not add a production-only prohibition.
7. The generated PHP file must contain the direct-access guard described below and a small sensible default template.

Examples:

- Called from `public/index.php` → create `public/partials/header.php`.
- Called from `public/admin/index.php` → create `public/admin/partials/header.php`.
- Called from `public/admin/users/index.php` → create `public/admin/users/partials/header.php`.

#### When an explicit directory is supplied

Examples:

```php
getHeader('admin/partials');
getFooter('admin/partials');
getSidebar('admin/partials');
getPartial('admin/partials', 'header');
getComponent('admin/components', 'alert');
getContent('admin/content', 'dashboard');
```

- Resolve the explicit directory only inside `public/`.
- Do not silently fall back to unrelated parent directories.
- Invalid paths, traversal attempts, and paths escaping the public root must be rejected.
- If the explicit target is missing, report a clear error; do not silently create a file in a different directory.

#### Filesystem safety

Because this feature can create files:

- Canonicalize and validate paths before reading or writing.
- Enforce containment within the canonical `public/` directory.
- Consider symlink attacks and race conditions; do not trust string-prefix path checks alone.
- Create directories/files atomically where practical.
- Do not overwrite an existing file.
- Handle permissions and write failures with clear exceptions.
- Escape any generated template content that includes dynamic data.

#### Direct-access guard

The bootstrap should define a constant such as `APP_BOOTSTRAPPED` before application page code is executed.

Generated and published reusable PHP files must include a guard equivalent to:

```php
<?php

if (!defined('APP_BOOTSTRAPPED')) {
    http_response_code(403);
    exit('Direct access denied.');
}
```

The web-server configuration must also block direct HTTP access to `partials/`, `components/`, and `content/`. The PHP guard is an additional layer, not a replacement for server rules.

### Phase 5 — Database layer

Use PDO internally and prepared statements for all values.

Implement the documented function-oriented API:

- `insert()`
- `update()`
- `delete()`
- `getRow()`
- `getAll()`
- `getValue()`
- `countRows()`
- `exists()`
- `dbquery()`
- `dbtransaction()`

Requirements:

- Centralized connection configuration and connection lifecycle.
- PDO exception mode and appropriate fetch behavior.
- Prepared statements for all user-supplied values.
- Validate and safely quote table/column identifiers. Identifiers cannot be protected by PDO value placeholders.
- Never concatenate untrusted values into SQL.
- Define predictable return values and exception behavior; document them.
- Make update/delete conditions safe. Do not accidentally update or delete every row when a condition is missing. Require an explicit, documented opt-in for all-row operations if such behavior is supported.
- Support transactions with rollback on failure.
- Handle connection errors without leaking credentials, SQL secrets, or stack traces to public responses.
- Test MySQL/MariaDB behavior. SQLite may be used for isolated tests only if the implementation remains compatible with the target database engines.

Do not invent a large ORM or query builder unless explicitly approved.

### Phase 6 — Authentication

Implement the intended public API:

```php
authUser();
has_login();
attempt($username, $password);
logout();
has_role('admin');
```

Possible additional helpers, only if justified and documented:

```php
has_permission('users.edit');
authId();
authRole();
```

Requirements:

- Use `password_hash()` and `password_verify()`.
- Regenerate the session ID after successful authentication.
- Invalidate session state safely on logout.
- Configure session cookies with `HttpOnly`, `Secure` when HTTPS is active, and an appropriate `SameSite` policy.
- Check account status before accepting login.
- Provide rate limiting or a clearly documented integration point for it.
- Enforce roles/permissions on the server. Hiding a UI element is not authorization.
- Distinguish authentication failure from configuration/schema failure.
- If a required table or column is missing, throw a clear schema/configuration exception; do not report it as an incorrect password.
- Keep the default `users` schema as a convention, not a hard requirement.
- Support custom table and column mappings through `config/auth.php`.
- Use prepared statements and validated identifiers for all auth queries.
- Do not hardcode credentials or ship a default admin password.

Document clearly that `has_login()` does not imply admin authorization.

### Phase 7 — CLI and migrations

Create the `artisan` command entry point and implement commands in small increments, beginning with the commands explicitly listed in the specification:

- `php artisan serve`
- `php artisan create:page about`
- `php artisan create:page admin/users`
- `php artisan create:controller UserController`
- `php artisan migrate`
- `php artisan migrate:rollback`
- `php artisan install:admin`
- `php artisan optimize:clear`

Requirements:

- Validate command names and arguments.
- Prevent directory traversal in generated paths.
- Never overwrite existing user files without an explicit safe option and confirmation.
- Migrations must track which migrations have run.
- Rollback must only reverse the intended last migration batch or explicitly selected migration.
- Do not run destructive schema changes without clear user intent.
- Make CLI output useful and return correct process exit codes.
- Do not claim a command is implemented until it has working tests.

### Phase 8 — Optional Admin Panel installer

The Admin Panel is **not part of the base core**. Keep it as an optional package/module.

The intended installer flow may temporarily require `tista-php/framework-admin`, publish its files/assets/migrations/configuration, create the initial admin account securely, record installation metadata, and then remove the temporary package.

Critical requirements:

- Published runtime files must not depend on classes or runtime packages that are removed after installation.
- Published PHP, CSS, JS, and templates become developer-owned project files.
- Never overwrite customized files on reinstall.
- No automatic update mechanism: automatic updates could overwrite developer customizations.
- Do not implement an automatic uninstall that deletes developer-modified files or user data.
- Detect existing database schema safely. Never silently drop or overwrite user data.
- Create the first admin account through a secure interactive process; never use a hardcoded default password.
- Make installation recoverable after partial failure. Record state and provide clear diagnostics.
- Do not hardcode a Composer vendor path. Use Composer metadata/APIs or another robust package-location strategy.
- Verify package removal and autoload state rather than assuming cleanup succeeded.

Do not allow the optional Admin Panel to increase the base framework's mandatory runtime dependencies.

### Phase 9 — Documentation and release readiness

Update documentation only after the relevant feature actually works.

- Keep `README.md` honest about implementation status.
- Update both specification files only when the maintainer explicitly requests a specification change.
- Document installation, configuration, supported PHP/database versions, server setup, API signatures, return values, exceptions, and security behavior.
- Include copy-paste examples that have been tested.
- Never advertise planned or partially implemented functionality as complete.
- Keep examples consistent with the actual code.

## 4. Suggested Project Layout

Follow the approved layout; adjust only when implementation needs are demonstrated and documented. Do not add a `views/` directory.

```text
project/
├── app/
│   ├── Controllers/
│   ├── Models/
│   ├── Services/
│   └── Helpers/
├── config/
│   ├── app.php
│   ├── database.php
│   ├── auth.php
│   └── modules.php
├── core/
│   ├── Application.php
│   ├── Auth/
│   ├── Database/
│   ├── Routing/
│   ├── Http/
│   ├── Support/
│   └── Bootstrap/
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
│   ├── index.php
│   ├── .htaccess
│   ├── assets/
│   └── ... page directories with index.php and local partials/components/content
├── storage/
│   ├── cache/
│   ├── logs/
│   ├── sessions/
│   └── modules/
├── tests/
├── vendor/
├── .env.example
├── .gitignore
├── artisan
└── composer.json
```

## 5. Code Quality and Security Rules

- Target PHP 8.4+; use strict types where they improve clarity and consistency.
- Prefer small functions/classes with explicit responsibilities.
- Use namespaces for internal classes and PSR-4 autoloading.
- Keep the public developer API function-based and stable.
- Avoid global state where possible; where global helper functions are required, delegate to a small internal service.
- Do not add dependencies without explaining why they are needed.
- Never commit secrets, real database credentials, API keys, or production environment files.
- Validate all external input at the application boundary.
- Escape output according to context (HTML, attributes, URLs, etc.).
- Use CSRF protection for state-changing browser requests, especially authentication and Admin Panel forms.
- Do not rely on obscurity or frontend checks for access control.
- Avoid exposing stack traces, filesystem paths, SQL statements, or credentials in production responses.
- Ensure generated files have safe permissions and do not overwrite user work.
- Avoid shell execution with untrusted arguments.
- Keep backward compatibility in mind for documented helper signatures.

## 6. Testing Requirements

Create automated tests as features are introduced. At minimum, cover:

### Bootstrap and configuration
- Bootstrap runs once and defines the expected application state.
- Missing/invalid configuration produces a clear exception.
- Secrets are not exposed in error output.

### Routing
- Root and nested clean URLs resolve to the correct page entry.
- Missing pages return 404.
- Direct `.php` URLs are blocked by the documented web-server configuration.
- Static assets remain accessible.
- Traversal and encoded traversal are rejected.
- Only intended entry files execute.

### Partial resolver
- Current-directory lookup.
- Parent lookup.
- Stop at `public/`.
- Missing file auto-created in the calling page directory, including production mode.
- Explicit directory resolution.
- No fallback for invalid/missing explicit directory.
- No overwrite of existing files.
- Traversal and symlink escape attempts are blocked.
- Direct HTTP access is denied by server configuration and PHP guard.

### Database
- CRUD helper behavior.
- Prepared statement binding.
- Identifier validation.
- Missing-condition safety for update/delete.
- Transactions commit and rollback correctly.
- Connection/schema failures are reported clearly.

### Authentication
- Successful and failed login.
- Password verification.
- Session ID regeneration.
- Logout invalidation.
- Disabled account rejection.
- Custom schema mapping.
- Missing schema produces a schema/configuration exception.
- Role checks are enforced server-side.

### CLI and migrations
- Valid/invalid command behavior.
- Path traversal rejection.
- Existing file protection.
- Migration tracking and rollback behavior.

Use unit tests for isolated logic and integration tests for database/session/routing behavior. Do not claim tests passed unless they were actually run. If the local environment lacks MySQL/MariaDB or another required service, state exactly which tests could not run.

## 7. Working Agreement for the Agent

For every task:

1. State briefly what you are going to change.
2. Inspect the relevant existing code before editing.
3. Implement the smallest complete change that satisfies the requirement.
4. Add or update tests.
5. Run relevant tests, static checks, and syntax checks.
6. Review the diff for accidental changes, secrets, generated files, or unrelated formatting.
7. Summarize files changed, behavior implemented, tests run, and any remaining limitations.

### Git rules

- Work on the current intended branch unless the maintainer requests otherwise.
- Never force-push.
- Never rewrite history or reset user work.
- Never discard uncommitted changes.
- Do not amend or squash commits unless explicitly requested.
- Make focused commits with descriptive messages when asked to commit/push.
- Before pushing, inspect `git status` and `git diff`.
- Do not claim a push succeeded until the remote operation confirms it.

### Stop and ask the maintainer when

- The specification is contradictory in a way that changes public API or security.
- A change would delete or overwrite user data or customized files.
- A proposed dependency significantly changes the lightweight nature of the core.
- A breaking API change is required.
- The available environment cannot verify a security-critical behavior.

## 8. Definition of Done

A feature is done only when:

- It matches the approved specification.
- Its public API and behavior are documented.
- Relevant automated tests exist and pass.
- Security and error paths have been considered.
- No unrelated files or user customizations were changed.
- Documentation does not overstate its implementation status.

**Primary objective:** Build a small, dependable PHP starter kit that removes repetitive work while leaving developers in control of their code.

**Write PHP. Build Faster. Stay in Control.**
