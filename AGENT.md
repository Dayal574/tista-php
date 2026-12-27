# AI Agent Guide — Tista PHP

These instructions apply to every AI coding agent working in this repository. Follow the user's current request, preserve existing work, and verify changes before reporting completion.

## 1. Project facts and sources of truth

- This repository is the runnable Tista PHP starter application, package name `dayal/tistaphp`.
- It requires PHP `^8.4`, Composer 2, `tista-php/framework-core:^0.1`, and `vlucas/phpdotenv`.
- The starter has a stable `v0.1.0` release. The framework core is a separate Composer package, `tista-php/framework-core`, maintained in a separate repository and installed under `vendor/`.
- The application document root is `public/`. The canonical application bootstrap is `Bootstrap/bootstrap.php`.
- The main test command is `composer test`; the suite uses SQLite.
- Tista PHP is a small, function-first PHP starter—not a Laravel/WordPress replacement or a full MVC/ORM framework.
- The Admin Panel package/installer is not available as a working product feature. Never claim it is installed or add it as a dependency unless the user explicitly requests that work.

When guidance conflicts, use this order:

1. The user's current request.
2. Existing implementation and tests.
3. Current `README.md` and Composer metadata.
4. This file's repository-specific rules.
5. `to-do.md` and `to-do-english.md` are historical references; do not treat them as active work unless the user explicitly asks.

Do not assume a feature exists because a document, comment, scaffold, or command name mentions it. Verify the implementation.

## 2. Product and architecture principles

- Prefer the smallest clear solution that fully meets the request.
- Keep PHP procedural/function-based development first; OOP, Controllers, Models, and Services are optional.
- A page is normally a folder under `public/` with an `index.php` entry point: `/about` maps to `public/about/index.php`.
- Do not add a route registry, controller dispatcher, ORM, service container, or other framework layer unless explicitly requested and designed for this project.
- The Query Builder is a SQL-building API, not an ORM.
- Keep framework core and starter application separate. Never edit Composer-managed files in `vendor/` or add a local path repository in place of the published core package.
- Preserve documented public helper signatures and behavior. Treat breaking API changes as intentional only when the user approves them.
- Do not add dependencies or abstractions without a demonstrated need.
- Do not create a separate `views/` directory; reusable partials, components, and content remain under `public/`.

## 3. Required workflow

Before editing:

1. Inspect the relevant code, tests, documentation, and current Git status.
2. Read enough surrounding context to follow existing patterns.
3. Identify and preserve unrelated user changes, including staged, unstaged, added, and deleted files.
4. Clarify material ambiguity—especially changes to public behavior, security, data handling, or architecture—before choosing among substantially different designs.

While editing:

- Make surgical changes. Avoid unrelated cleanup, broad reformatting, and speculative features.
- Reuse existing helpers and patterns; keep directly dependent call sites consistent.
- Add focused tests for new or fixed behavior when appropriate.
- Update directly related documentation, and keep it accurate to the implementation.
- Do not create planning or tracking files unless requested.
- Delegate only substantial, independent work; keep delegated tasks bounded and verify their results yourself.

Before finishing:

1. Review the diff for unintended behavior changes, generated files, secrets, and unrelated edits.
2. Run the smallest relevant tests, lint, or build. Do not claim a check passed unless it actually ran successfully.
3. Report what changed, what was verified, and any failure or limitation honestly.

## 4. PHP and repository style

- Target PHP 8.4+ and follow the existing formatting and naming conventions.
- Use `declare(strict_types=1);` in PHP source files where consistent with neighboring files.
- Prefer explicit parameter and return types, clear guards, and typed exceptions over casts or silent fallbacks.
- Keep functions and classes focused; avoid global state except where an established global helper contract requires it.
- Preserve file headers and `@directive` conventions where present. Add comments only for non-obvious intent, constraints, or security decisions; keep comments current.
- Keep user-facing site copy primarily in Bengali, consistent with the existing public pages.
- Do not reformat unrelated files. For formatting-only requests, preserve rendered output, copied code samples, and runtime behavior.

## 5. Application and security rules

### Bootstrap, routing, and files

- Load framework/application helpers through `Bootstrap/bootstrap.php`; do not introduce a second bootstrap path.
- Serve only `public/`. Never expose `.env`, `app/`, `Bootstrap/`, `config/`, `database/`, `storage/`, or `vendor/`.
- Keep clean-URL routing limited to intended page `index.php` entry points. Direct `.php` requests and reusable-template directories must remain protected by the existing server rules and guards.
- Validate paths after canonicalization and ensure generated/resolved files remain inside their allowed root. Reject traversal, encoded traversal, and symlink escapes.
- Scaffolding and installers must not overwrite existing user files by default. Report conflicts and failures explicitly.

### Database

- Bind all data values with PDO prepared statements. Never concatenate untrusted values into SQL.
- Validate and quote table/column identifiers; PDO placeholders cannot bind identifiers.
- Treat `dbquery()` and `DB::raw()` SQL fragments as trusted application code only, and pass dynamic values separately as bindings.
- Keep update/delete conditions safe. Preserve existing safeguards against accidental whole-table writes.
- Use the configured database connection and transaction helpers; do not create hidden connections.
- Preserve documented return values and error behavior. Missing schema/configuration and database failures must not be disguised as authentication failures or empty success results.

### Output, requests, sessions, and authentication

- Use `e()` for untrusted HTML text and quoted attribute output. It is not a JavaScript, CSS, URL, or SQL sanitizer.
- Validate request input at the application boundary; the `input()` helper itself does not validate or filter values.
- For state-changing requests, render `csrfField()` and explicitly check `verifyCsrf()` in the handler; the helper does not block a request by itself.
- Use password hashing APIs, regenerate the session ID after login, and invalidate authentication state on logout.
- Enforce authorization on the server for every protected action. Hiding a UI element is not authorization; no automatic authorization middleware or policy engine is provided.
- Never hardcode credentials, ship a default privileged password, or expose secrets, SQL details, stack traces, or environment values in public responses.
- Keep production `APP_DEBUG=false`; use HTTPS and secure session cookies in production.

### Errors and side effects

- Do not silently swallow exceptions, use broad catches, or return success-shaped fallbacks for operational failures.
- Validate external input and command arguments; send actionable failures to STDERR and return a non-zero CLI exit code.
- Never perform database writes, migrations, seeding, or other surprising side effects merely by loading a web page.
- `php artisan serve` is for local development, not production.
- `php artisan optimize:clear` may only remove documented framework-generated cache files; never clear all of `storage/`.

## 6. Testing and validation

Use existing project tooling; do not add tooling just for convenience.

- Run `composer test` for relevant application/framework behavior.
- Run `php -l <file>` for changed PHP files when appropriate.
- Run `composer validate` when changing `composer.json` or `composer.lock`.
- Run `php artisan --help` or a focused command check when changing CLI behavior.
- For public-page changes, verify the relevant page renders; for routing/server changes, test the exact clean URL and expected status.
- Cover behavior and meaningful edge cases—not constants, trivial accessors, or implementation details.
- The SQLite suite does not replace production MySQL/MariaDB or web-server configuration testing. State when those environments were not tested.
- If a test fails, report the actual failure and distinguish it from the change; do not suppress it or claim the suite passed.

## 7. Git and workspace safety

- Never discard, revert, or overwrite user changes. Do not use destructive reset/checkout operations.
- Do not commit, tag, push, or rewrite history unless explicitly asked.
- Do not amend commits unless explicitly requested. Before any requested push, inspect the diff and status and verify the remote result.
- Never commit secrets. Avoid adding generated dependencies, caches, logs, or temporary test files.
- Clean up only specifically identified temporary files created during the task; do not delete broad directories.

## 8. Definition of done

A task is complete when the requested behavior or documentation is implemented, related behavior remains intact, relevant validation has run, the worktree contains no accidental changes, and the final response accurately summarizes the result and any remaining limitation.
