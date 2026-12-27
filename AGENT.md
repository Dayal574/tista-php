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

- Root `composer.json` with PHP `^8.4`, the starter package name `dayal/tistaphp`, application PSR-4 mapping, and a Packagist dependency on `tista-php/framework-core`.
- Framework core package `tista-php/framework-core` is published on Packagist and installed by Composer at `vendor/tista-php/framework-core`; its source is maintained in the separate `Dayal574/framework-core` repository.
- `Bootstrap/bootstrap.php` at the application root, plus `app/`, `config/`, `database/`, `public/`, and `storage/`.
- A bootstrap process that loads Composer autoloading, configuration, and global helper functions.
- A root `artisan` CLI entry point.
- A safe example configuration and `.env.example`.
- A `.gitignore` that excludes secrets, runtime logs, sessions, cache, and installed dependencies where appropriate.

The actual web document root must be `public/`. Never expose `app/`, `Bootstrap/`, `config/`, `database/`, `storage/`, `.env`, or `vendor/` through the web server.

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

### Optional Laravel-style Query Builder (Core feature)

Tista PHP must include a capable, Laravel-inspired Query Builder in the `Database/` directory of the separate framework-core package. It is part of the Core distribution, but its use is entirely optional. This is a fluent SQL query builder, **not an ORM**: do not add model hydration, Active Record, relationships, or implicit schema behavior.

The public entry point must be a globally accessible `DB` facade/class that is ready immediately after the canonical application bootstrap has loaded. The bootstrap must load/register this facade and its dependencies without opening a database connection eagerly. The connection should be resolved lazily on the first database operation.

The following must work without additional imports, manual includes, or service-container setup in all of these locations:
- `public/index.php` and any nested `public/**/index.php` page, after bootstrap.
- Any Composer-autoloaded Controller.
- Any Composer-autoloaded Service.
- Procedural PHP files that are included after bootstrap.

Required usage:

```php
// Bootstrap has already been loaded.

$users = DB::table('users')
    ->select('id', 'name')
    ->where('active', 1)
    ->get();

$user = DB::table('users')
    ->where('id', 10)
    ->first();
```

Do not require developers to instantiate the builder manually. `DB::table()` must return a chainable query builder. The API should provide a coherent, documented initial feature set, including:

- Selection: `select()`, `addSelect()`, `distinct()`, qualified columns and aliases.
- Conditions: `where()` (two- and three-argument forms), `orWhere()`, nested condition groups, `whereIn()`, `whereNotIn()`, `whereNull()`, `whereNotNull()`, `whereBetween()`, `whereNotBetween()`, `whereDate()`, and supported comparison operators.
- Joins: `join()`, `leftJoin()`, `rightJoin()`, and `crossJoin()`; validate identifiers and bind values.
- Sorting/grouping: `orderBy()`, `latest()`, `oldest()`, `groupBy()`, and `having()`.
- Result constraints: `limit()`, `offset()`, `take()`, and `skip()`.
- Retrieval: `get()`, `first()`, `find()`, `value()`, `pluck()`, `count()`, `min()`, `max()`, `sum()`, and `avg()`.
- Existence and writes: `exists()`, `doesntExist()`, `insert()`, `insertGetId()` where supported, `update()`, `delete()`, `increment()`, and `decrement()`.
- Advanced SQL: a clearly named raw-expression API with explicit bindings (for example, `DB::raw()`), and safe subquery support only where it can be implemented and tested consistently.
- Connection and transactions: `DB::connection()` or an equivalent documented connection accessor, `DB::beginTransaction()`, `DB::commit()`, `DB::rollBack()`, and a callback-based `DB::transaction()`.

The initial implementation must define exact method signatures, accepted argument types, return types, exception behavior, supported SQL dialect behavior, and chaining semantics. Do not advertise a method until it is implemented and tested. Pagination may be added only with a clearly specified result contract; do not silently issue an extra count query.

Security and correctness are mandatory:
- Use PDO prepared statements for every bound value, including values in nested conditions and joins.
- PDO placeholders cannot bind identifiers. Validate and quote table names, column names, aliases, and sort directions using a strict identifier grammar/allowlist.
- Never interpolate user-provided values into raw SQL. Raw expressions are an explicit trusted-code escape hatch and must accept bindings separately.
- Reject unsupported operators, malformed conditions, empty/invalid identifiers, and unsafe raw fragments with clear exceptions.
- Define deterministic behavior for empty `whereIn()` lists, null comparisons, duplicate selections, and repeated execution.
- Clone or reset builder state predictably; one query must not leak conditions into another query.
- Ensure writes cannot accidentally affect every row because a condition was omitted. Require an explicit, clearly named all-rows opt-in for unrestricted update/delete, if supported.
- Respect configured PDO connection settings and transactions; do not create a separate hidden connection.
- Test MySQL and MariaDB behavior, including binding order, joins, nested conditions, null handling, and write operations.
- Query Builder use is optional. Existing function helpers (`insert()`, `getRow()`, `dbquery()`, etc.) must continue to work independently and must not require developers to use `DB::table()`.

Suggested internal organization (adjust only with a documented reason):
```text
framework-core/Database/
├── Database.php
├── DB.php
├── QueryBuilder.php
├── QueryExpression.php
├── Schema.php
└── helpers.php
```

The bootstrap must make the global `DB` facade available after it has initialized configuration and registered the database layer. Controllers and Services must not need to import a namespaced facade. If a namespaced internal implementation is preferred, expose a stable global facade without requiring user code to call `class_alias()`.



### Core Output Escaping and Context-Safe Rendering

Implement a globally available e(mixed $value): string helper as part of the Core helper API. It must be loaded by the canonical bootstrap and usable from public page entry files, partials, Controllers, Services, and included procedural PHP files without imports.

The helper is the standard way to render untrusted values as HTML text or quoted HTML attribute values:

~~~php
function e(mixed $value): string
{
    if (
        $value !== null &&
        !is_scalar($value) &&
        !($value instanceof Stringable)
    ) {
        throw new InvalidArgumentException(
            'HTML output escaping expects a scalar, Stringable, or null value.'
        );
    }

    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}
~~~

Requirements:
- Use htmlspecialchars() with ENT_QUOTES | ENT_SUBSTITUTE and explicit UTF-8 encoding.
- Accept scalar values, Stringable objects, and null (converted to an empty string); reject arrays, resources, and non-Stringable objects with a clear InvalidArgumentException rather than triggering conversion warnings.
- Use e($value) when rendering database values, user input, API data, or any other untrusted value in HTML text nodes and quoted attribute values.
- Do not automatically escape all PHP output or change native echo / <?= ... ?> behavior. Escaping must remain explicit and predictable.
- Document that HTML escaping is context-specific and is not a universal sanitizer.
- For JavaScript data, use json_encode() with appropriate JSON_HEX flags (or an equivalent safe serializer); do not use e() as a substitute for JavaScript-context encoding.
- For URL components, use URL encoding and validate allowed schemes/hosts as appropriate. For CSS contexts, validate against an allowlist. If intentionally allowing user-authored HTML, use a dedicated HTML sanitizer; do not pass it through e() if markup is meant to remain active.
- Keep output escaping separate from SQL injection protection. PDO prepared statements protect database queries; e() protects HTML rendering.
- Add tests for script tags, event-handler attributes, quotes, ampersands, invalid UTF-8, null, integers, and ordinary Unicode text.
- Include examples showing database values safely rendered in HTML text and quoted attributes.

Example:
~~~php
$user = getRow('users', ['id' => 10]);
?>
<h1><?= e($user['name'] ?? '') ?></h1>
<input value="<?= e($user['email'] ?? '') ?>">
~~~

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

Implement the root `artisan` executable as Tista PHP's CLI entry point. The command names and behavior below are the required initial CLI contract; do not merely register command names or print placeholder messages. Each command must perform the stated operation and have automated tests.

The required initial commands are:

- `php artisan`
- `php artisan serve`
- `php artisan create:page <path> [--layout] [--static]`
- `php artisan create:controller <name>`
- `php artisan migrate`
- `php artisan migrate:rollback`
- `php artisan install:admin`
- `php artisan optimize:clear`

#### 7.1 `php artisan` — command help

When no command is supplied, display the Tista PHP CLI name/version (when available), a concise usage line, and a list of implemented commands with one-line descriptions and examples.

- Show only commands that are actually implemented.
- Do not claim planned commands are available.
- An unknown command or invalid argument must print a useful error and usage hint to STDERR and exit with a non-zero status.
- A successful help request exits with status code 0.

#### 7.2 `php artisan serve` — local development server

Purpose: start PHP's built-in development web server with `public/` as the document root, so a developer can test the project without configuring Apache or Nginx first.

Required behavior:

1. Resolve the project root and verify that `public/` exists.
2. Start PHP's built-in server with the document root set to the project's `public/` directory. Never expose the project root as the document root.
3. Support clean folder-based URLs: `/` resolves to `public/index.php`, `/about` to `public/about/index.php`, and `/admin/users` to `public/admin/users/index.php`.
4. Serve existing static files (CSS, JS, images, fonts, etc.) directly without routing them through a PHP page.
5. Preserve query strings and HTTP methods.
6. Do not make arbitrary PHP files executable. The development router must follow the same page-entry convention as production.
7. Print the local URL and the effective host/port. Keep the server process running in the foreground and allow normal Ctrl+C shutdown.

Use sensible defaults of host `127.0.0.1` and port `8000`. If host/port options are implemented, document their exact syntax and validate the port range; do not silently accept malformed values. The built-in server may need a dedicated router script to implement the clean-URL behavior. Keep that router script in a clearly named internal location and ensure it does not become a public route.

This is a development server only. Print a clear warning that PHP's built-in server is not intended for production.

#### 7.3 `php artisan create:page <path> [--layout] [--static]` — generate a folder-based page

Purpose: create a public page using Tista PHP's folder-based routing convention. Both flags are optional and may be combined.

Examples:

```bash
php artisan create:page about
php artisan create:page about --layout
php artisan create:page about --static
php artisan create:page about --layout --static
php artisan create:page admin/users --layout --static
```

The page path is relative to `public/`. Examples:

| Command | Required page entry |
|---|---|
| `php artisan create:page about` | `public/about/index.php` |
| `php artisan create:page admin/users` | `public/admin/users/index.php` |

**Default generated page (without flags)**

The generator must create a complete, minimal, editable `index.php`, not an empty file or a placeholder comment. It must:
- Declare strict types if consistent with the project code style.
- Load the one canonical application bootstrap file at `Bootstrap/bootstrap.php`.
- Calculate the project root correctly for the page's nesting depth. For example, `public/about/index.php` and `public/admin/users/index.php` must both resolve the same project-root bootstrap without hardcoded fragile relative paths.
- Use the bootstrap exactly once; do not create a second bootstrap mechanism.
- Include a minimal semantic HTML document with a UTF-8 declaration, responsive viewport, page title, and editable body content.
- Include a short comment showing that global helpers and `DB::table()` are available after bootstrap.
- Not run a database query, create a database table, or require a database connection just by loading the page.

Illustrative default output (the generator must compute the correct root path for any nested page):

```php
<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/Bootstrap/bootstrap.php';

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About</title>
</head>
<body>
    <main>
        <h1>About</h1>
        <p>Welcome to the About page.</p>
    </main>
</body>
</html>
```

The example above is for a one-segment page such as `about`: `dirname(__DIR__, 2)` resolves the project root from `public/about/`. The generator must calculate the correct depth (`number of page path segments + 1`) for every nested page, such as `dirname(__DIR__, 3)` for `public/admin/users/`.

**`--layout` flag**

When supplied, create a reusable page layout scaffold inside the new page directory, in addition to `index.php`:

```text
public/about/
├── index.php
├── partials/
│   ├── header.php
│   └── footer.php
├── components/
│   ├── alert.php
│   └── pagination.php
└── content/
    └── page.php
```

Each generated PHP partial/component/content file must:
- Contain the `APP_BOOTSTRAPPED` direct-access guard.
- Contain a small, valid, editable starter template with useful PHPDoc/comments where appropriate.
- Avoid hardcoded application data, credentials, or fake business logic.
- Be safely included through the documented partial/component/content helpers.
- Not be directly accessible over HTTP; web-server rules must continue to deny direct access to these directories.

The generated `index.php` must load bootstrap and then demonstrate the layout API, for example:

```php
<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/Bootstrap/bootstrap.php';

getHeader();
getContent('content', 'page');
getFooter();
```

The implementation must use the actual documented helper signatures. If the final helper API differs, update this example and the generated templates together; do not generate calls that do not exist.

**`--static` flag**

When supplied, create the following public asset structure inside the page directory:

```text
public/about/
└── assets/
    ├── css/
    │   └── style.css
    ├── js/
    │   └── main.js
    └── images/
        (empty directory)
```

- `style.css` and `main.js` must be created as empty files (or with only a harmless starter comment).
- The `images/` directory must be created and remain empty.
- The generated page may include the stylesheet and script using the framework's asset helper, with correct URLs for nested pages.
- Static assets must be directly served by the web server; do not route them through PHP.

**Combining flags**

`--layout` and `--static` are independent and composable. If both are supplied, create the union of both structures and generate an `index.php` that loads the layout and references the generated CSS/JS files. Do not duplicate directories or files.

**General behavior and safety**

1. Require exactly one positional page path; accept only the documented flags. Reject unknown or duplicate flags with a usage message.
2. Interpret the path as a URL path relative to `public/`, never as an arbitrary filesystem path.
3. Split nested paths into safe segments and create directories recursively beneath the canonical `public/` root.
4. Create only the final page's `index.php`; never create a PHP file named after the slug.
5. The page must be reachable by its clean URL through the folder router and web-server rewrite convention.
6. Print every generated relative path and the corresponding clean URL after successful creation.
7. Accept safe path segments (letters, digits, hyphens, underscores); reject empty segments, absolute paths, `.`, `..`, backslashes, null bytes, encoded traversal, drive prefixes, extensions, and paths escaping `public/`.
8. If a target file already exists, fail without overwriting it. Reuse existing directories safely.
9. Before writing, preflight all planned paths. If any target file conflicts, fail clearly rather than leaving a half-generated scaffold. Use safe/atomic writes and clean up newly created files/directories on a failed operation where practical.
10. Enforce canonical path containment and protect against symlink escapes and race conditions.
11. A failed generation must not print success or leave misleading partial output.

#### 7.4 `php artisan create:controller <name>` — generate an application controller

Purpose: generate an optional application Controller class. Controllers are not required for folder-based page routing; this command is a convenience for developers who choose to organize application logic with classes.

For the required initial example:

```bash
php artisan create:controller UserController
```

Create:

```text
app/
└── Controllers/
    ├── Controller.php
    └── UserController.php
```

Required behavior:

- Require exactly one controller class name, with optional documented `--resource` flag.
- With `--resource`, generate empty `index()`, `create()`, `store()`, `show()`, `edit()`, `update()`, and `destroy()` action stubs only; do not implement business logic or register routes.
- Validate it as a legal PHP class name and require the `Controller` suffix for the initial command contract. Reject namespaces, path separators, extensions, and traversal input.
- Create `app/Controllers/` if it does not exist.
- Include the default abstract `App\\Controllers\\Controller` base class in `app/Controllers/Controller.php`; generated controllers extend it.
- Generate namespace `App\\Controllers` and class `UserController`, matching the project's Composer PSR-4 mapping.
- Include strict types where the project uses them, a class-level PHPDoc, and a minimal example method such as `index(): void`.
- Print the generated file path and fully qualified class name.
- If the target file already exists, fail safely and do not overwrite it.
- Do not create a route or public page automatically. Folder-based routing remains independent from optional Controller classes.

The implementation must verify that the generated class can be autoloaded through Composer when the project autoloader is installed. Manual `require_once` compatibility must not be broken.

#### 7.5 `php artisan create:model <name>` — generate an optional Model

Generate a plain class at `app/Models/<Name>.php` (example: `php artisan create:model User`). Validate one legal class name, create the directory when needed, use namespace `App\\Models`, include PHPDoc/directives, and never overwrite. A Model is optional: do not require MVC, inheritance, Active Record, or an ORM. Do not assume a table or create a migration automatically.

#### 7.6 `php artisan create:migration <name>` — generate a migration

Example: `php artisan create:migration create_users_table`. Create a timestamp-prefixed file under `database/migrations/`, such as `20261222153000_create_users_table.php`. Accept one safe lowercase snake_case name only; reject traversal, separators, extensions, and invalid characters. Handle timestamp collisions safely and never overwrite. Generate but do not execute the migration. Return a Laravel-style anonymous class extending `TistaPHP\Database\Migration` that uses the portable `Schema` and `Blueprint` APIs; infer the table name from `create_<table>_table` when possible. Include PHPDoc and directives; the default body must not perform destructive SQL.

**Canonical migration contract:** new migration files return an anonymous class extending `TistaPHP\Database\Migration`, exposing `up(): void` and `down(): void`. Before calling either method, the runner binds the configured PDO into the base class, which exposes a protected `Schema` instance as `$this->schema`; migration methods do not receive PDO or Schema arguments. This Laravel-style contract avoids named-class collisions across timestamped migration files. The Schema API supports `create`, `drop`, and `dropIfExists`; Blueprint supports `id`, `string`, `text`, `integer`, `bigInteger`, `boolean`, `timestamp`, `timestamps`, and `nullable`, `unique`, and scalar `default` modifiers. SQL dialect selection, identifier quoting, and type translation belong to the framework, not the migration author. Legacy PDO-based and Schema-argument migrations may remain supported for compatibility, but generators and new application code must use only the canonical parameterless Schema contract.

```php
use TistaPHP\Database\Blueprint;
use TistaPHP\Database\Migration;

return new class extends Migration {
    public function up(): void
    {
        $this->schema->create('users', static function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        $this->schema->dropIfExists('users');
    }
};
```

#### 7.7 `php artisan create:seeder <name>` — generate a seeder

Example: `php artisan create:seeder UserSeeder`. Create `database/seeders/UserSeeder.php`. Validate one legal name ending in `Seeder`; reject paths, namespaces, extensions, and traversal. Generate a named class extending `TistaPHP\Database\Seeder` with `run(): void`; the framework injects PDO into the base class, so seeder methods must not accept it. Include PHPDoc and directives. The base seeder may provide helpers such as `createUser(array $user)` for validated, hashed, duplicate-safe user creation. Seed data must be explicit in application code when intentionally run; do not read seed credentials from `.env`, insert default users/passwords, or create fake production data. Never overwrite an existing seeder.

```php
class UserSeeder extends Seeder
{
    public function run(): void
    {
        // $this->createUser([
        //     'name' => 'Example User',
        //     'username' => 'example-user',
        //     'email' => 'user@example.com',
        //     'password' => 'replace-with-a-strong-password',
        // ]);
    }
}
```

Seeders must use prepared statements for values. Do not assume every seeder is idempotent and do not promise that migration rollback reverses seed data.

#### 7.8 `php artisan db:seed [name]` — execute seeders

Examples: `php artisan db:seed` and `php artisan db:seed UserSeeder`.

- Without a name, run only `database/seeders/DatabaseSeeder.php`; if absent, report that no default seeder exists. Never silently run every seeder.
- With a name, run only the exact matching file in `database/seeders/`.
- Validate names and canonical paths; prevent traversal and symlink escape.
- Instantiate the named seeder class with the configured PDO through the base constructor and call `run(): void` without arguments.
- Do not run seeders automatically during migrations, web requests, or ordinary Admin installation.
- Fail with a non-zero exit code and useful diagnostic without leaking secrets.

#### 7.9 `php artisan migrate:status` — inspect migration status

List discovered migration files as Pending or Applied and show batch numbers where available. This command must not execute migration methods or modify schema. If the history table does not exist, show discovered migrations as Pending without creating the table. Show a clear empty state when no migration files exist.

#### 7.10 `php artisan migrate` — run pending database migrations

Purpose: execute database migration files that have not yet been recorded as successfully applied.

Required behavior:

1. Load the project's configured database connection using the same configuration and PDO connection used by the framework.
2. Discover migration files only from the canonical `database/migrations/` directory. Do not execute arbitrary PHP files from other directories.
3. Use a dedicated migration history table to record each successfully applied migration and its batch. Create the history table safely if it does not exist.
4. Run only pending migrations, in deterministic order (timestamp/name order).
5. Record a migration as applied only after its migration operation succeeds.
6. Print each migration name and whether it ran or was already applied. At the end, print a concise summary.
7. If no pending migrations exist, exit successfully and report that the database is up to date.
8. On failure, stop safely, report the failed migration, and return a non-zero exit code. Never record a failed migration as completed.
9. Use transactions for migrations when the database engine and the migration's operations support transactional DDL. New migrations must use the portable `Schema`/`Blueprint` API so the framework owns driver-specific SQL; do not falsely promise that every MySQL DDL operation can be rolled back, and explain engine limitations in the documentation.
10. Do not silently drop tables, truncate data, or perform destructive changes just because a migration file exists. Destructive migrations must be explicit and documented in the migration itself.

Define and document one consistent migration file contract (for example, a migration class/object with explicit `up()` and `down()` operations). Do not mix multiple migration styles. Keep migration naming, discovery, execution, and history tracking covered by tests.

#### 7.11 `php artisan migrate:rollback` — rollback the last migration batch

Purpose: reverse the most recently applied migration batch, not every migration in the project.

Required behavior:

1. Read the migration history and identify the highest/latest applied batch.
2. If no migration has been applied, report that there is nothing to roll back and exit successfully.
3. Run the selected batch's `down()` operations in reverse migration order.
4. Remove a migration's history record only after its rollback succeeds.
5. Stop on the first failure, report the migration, preserve accurate history for operations that did not successfully roll back, and exit non-zero.
6. Never roll back all batches by default.
7. Never drop unrelated tables or delete user data outside the explicit `down()` implementation.
8. Document that rollback depends on each migration having a correct `down()` operation and that some database DDL cannot be transactionally reversed.

Do not add options such as `--step`, `--all`, or a migration-name selector unless they are separately specified, implemented, tested, and documented. The initial required behavior is the last batch only.

#### 7.12 `php artisan install:admin` — install the optional Admin Panel

Purpose: install the separately distributed Admin Panel into the current project as editable, developer-owned source files. The Admin Panel is not part of the base framework and must not become a mandatory runtime dependency.

The intended installation lifecycle is:

1. **Preflight checks**
   - Verify the command is run from a valid Tista PHP project root.
   - Verify Composer is available and the project has a valid `composer.json`.
   - Verify required project directories and writable destinations.
   - Check whether the Admin Panel is already installed by reading its installation manifest and checking its expected files/schema.
   - If an installation already exists, do not start a second installation or overwrite anything. Print a clear already-installed/repair guidance message.

2. **Temporarily install the Admin package**
   - Use Composer to temporarily require `tista-php/framework-admin`.
   - Do not hardcode a vendor directory path. Locate the installed package through Composer metadata/APIs or a robust package-discovery mechanism.
   - Capture Composer output and exit status. If Composer fails, stop and report the actual failure without pretending installation succeeded.
   - Do not remove or modify unrelated Composer dependencies.

3. **Run the package installer**
   - Execute the package's documented installer entry point/API. The package must publish files into the current project root, not into the package's own vendor directory.
   - Publish the Admin Panel's PHP pages and reusable files under `public/admin/`, its static CSS/JS/images under `public/admin/assets/`, and its required configuration/migrations into their approved project locations.
   - Keep the published directory layout compatible with Tista PHP folder routing and the partial/component/content resolver.
   - Publish only files owned by the Admin package. Do not publish or expose package internals or vendor-only runtime code.

4. **Protect developer files**
   - Never overwrite an existing file, even if it appears to be a default Admin file.
   - If a destination already exists, stop or report a per-file conflict and preserve the existing content.
   - Do not silently merge or replace customized PHP, CSS, JS, image, configuration, or migration files.
   - Make the operation recoverable after partial publication and report exactly which files were published and which conflicted.

5. **Validate database and run migrations**
   - Load the project's configured PDO connection.
   - Validate required tables/columns and migration prerequisites before changing schema.
   - Run only the Admin module's required migrations using the framework's migration mechanism or the package's documented installer integration.
   - Never drop, truncate, or overwrite existing user data.
   - If an incompatible schema is found, stop with a clear diagnostic; do not disguise it as a login failure or attempt a destructive repair.
   - Do not claim the Admin Panel is installed until required migrations have completed successfully.

6. **Create the initial Admin account securely**
   - Prompt interactively for the required account details and password, hiding password input where supported.
   - Validate the input and use `password_hash()` with `PASSWORD_DEFAULT`.
   - Never ship or generate a known default password, hardcoded credentials, or a publicly printed password.
   - If the command runs non-interactively and required credentials are unavailable, stop safely and explain how to rerun interactively or use a separately documented secure input mechanism.
   - Do not create duplicate privileged accounts on a retry.

7. **Write installation metadata**
   - Only after publication, schema validation/migrations, and initial account creation succeed, write the Admin installation manifest under `storage/modules/admin.json`.
   - Record useful non-secret metadata such as module name, installed package version, installation timestamp, and completion status.
   - Never store the admin password, password hash, database credentials, or other secrets in the manifest.
   - Write the manifest atomically and validate it before reporting success.

8. **Remove the temporary Composer package**
   - After all package-provided installation work has finished, remove the temporary `tista-php/framework-admin` Composer requirement.
   - Verify Composer removal and regenerated autoload state. Do not assume the remove command succeeded.
   - The published runtime PHP files must continue working without loading classes or runtime dependencies from the removed Admin package.
   - If cleanup fails, report that the source/schema installation may be complete but temporary package cleanup is incomplete; provide a safe recovery instruction. Do not falsely report a fully clean installation.

9. **Final verification**
   - Verify expected Admin entry files, assets, manifest, migration state, and initial account.
   - Print a clear summary of what succeeded and any incomplete recovery step.
   - Return a non-zero exit status if the installation is incomplete.

Important product rules:

- The published Admin Panel source becomes the developer's own project code and may be freely customized.
- There is no automatic Admin update mechanism. Updating vendor package files over developer changes is not allowed.
- Do not implement an automatic uninstall that deletes developer-modified files or user data.
- Reinstall must never overwrite customized files or duplicate the initial privileged account.
- A failed installation must leave enough state/diagnostics for safe manual recovery; do not blindly delete published files or roll back user data to simulate a clean state.

#### 7.13 `php artisan optimize:clear` — clear framework-generated cache

Purpose: remove generated cache artifacts that Tista PHP itself can safely rebuild.

Required behavior:

- Clear only documented Tista PHP framework cache files/directories, such as compiled configuration, route/metadata cache, or other cache artifacts that the implementation actually creates.
- Do not delete application source files, public pages, Admin customizations, Composer dependencies, migration files/history, database records, user uploads, logs, sessions, or arbitrary files under `storage/`.
- Do not assume Laravel cache directories or command semantics. Define Tista PHP's own cache paths and clear only those.
- If a cache type has not been implemented, do not claim it was cleared.
- Report which cache categories were cleared and whether any failed.
- If there is no generated cache to clear, exit successfully and report that no cache files were found.
- Never recursively empty the entire `storage/` directory.

#### 7.14 Shared CLI rules

- Parse command names and arguments explicitly. Reject unknown commands, missing arguments, extra positional arguments, and malformed options with actionable usage text.
- Resolve all project paths from the actual project root, never from the shell's current working directory alone after project-root discovery.
- Prevent path traversal, symlink escapes, and unsafe writes in every generator/installer.
- Never overwrite existing user files by default. No implicit force mode.
- Keep standard output for progress/success and standard error for failures/diagnostics.
- Return process exit code 0 only when the requested operation succeeds; use non-zero codes for validation, configuration, filesystem, database, Composer, or installation failures.
- Do not print secrets, passwords, environment values, database credentials, or full sensitive exception traces.
- Make commands safe to run repeatedly where that is meaningful. A repeated page/controller generation must not overwrite; repeated migration must skip applied migrations; repeated Admin installation must detect existing state.
- Add automated tests for success, invalid input, existing targets, path traversal, filesystem failures, database failures, and command exit codes as applicable.
- Do not claim a command is implemented until its real operation and tests are complete.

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

## 4. Public API Contract — Exact Signatures, Types, and Return Values

This section is normative. Implement the public helper functions with these signatures and semantics unless the maintainer explicitly approves a change. Do not guess parameter order, accept undocumented shapes, or return inconsistent values.

### 4.1 General API rules

- Public global functions must have stable names and documented signatures.
- Use native PHP type declarations wherever practical. Use PHPDoc generics/shapes for array structures PHP cannot express natively.
- Use `strict_types=1` in framework-owned PHP files where compatible with the bootstrap and public API.
- Do not silently swallow exceptions or return `false` for programming/configuration/database errors.
- Expected absence is represented by documented nullable/empty return values. Operational failures throw typed exceptions.
- Functions that render/include a PHP file return `void`; their output is emitted by the included file.
- Functions that mutate the filesystem or database must document those side effects.
- Do not add extra positional parameters or overload a parameter with unrelated meanings.
- For optional behavior, prefer a documented options array with a validated shape over a long list of ambiguous positional arguments.

### 4.2 Database API — normative signatures

Use these signatures as the initial stable developer-facing API:

```php
insert(string $table, array $data): int|string

update(string $table, array $data, array $where): int

delete(string $table, int|string|array $where): int

getRow(string $table, array $where, array $options = []): ?array

getAll(string $table, array $where = [], array $options = []): array

getValue(string $table, string $column, array $where): mixed

countRows(string $table, array $where = []): int

exists(string $table, array $where): bool

dbquery(string $sql, array $params = []): PDOStatement

dbtransaction(callable $callback): mixed
```

All database functions use the single configured PDO connection. Do not require developers to pass a PDO object on every call.

#### Common parameter contracts

**Table and column names**

- `$table`, selected columns, and order-by columns are SQL identifiers, not values.
- Validate identifiers against a conservative allowlist pattern such as `^[A-Za-z_][A-Za-z0-9_]*# AGENT.md — Tista PHP Implementation Guide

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
- `app/`, `config/`, `database/`, `public/`, and `storage/` directories according to the specification.
- A bootstrap process that loads Composer autoloading, configuration, and global helper functions.
- A root `artisan` CLI entry point.
- A safe example configuration and `.env.example`.
- A `.gitignore` that excludes secrets, runtime logs, sessions, cache, and installed dependencies where appropriate.

The actual web document root must be `public/`. Never expose `app/`, `config/`, `database/`, `storage/`, `.env`, or `vendor/` through the web server.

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

Implement the complete optional Artisan toolset defined in the detailed Phase 7 command contracts earlier in this document. Required command families include page, Controller, Model, Migration, and Seeder generators; migration execution/status/rollback; seeder execution; local development server; Admin installation; and cache clearing.

Controllers, Models, Migrations, and Seeders are optional developer tools, not application runtime requirements. Keep command behavior, generated file contracts, validation, safety rules, and tests synchronized with the detailed specifications.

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

; support explicitly documented qualified identifiers (for example `schema.table`) only if safely parsed segment by segment.
- Quote identifiers using the target driver's correct quoting rules after validation.
- Never bind identifiers as PDO placeholders and never interpolate unvalidated identifiers.
- Reject empty names, SQL fragments, comments, whitespace, expressions, and user-provided raw snippets.

**Data arrays**

- `$data` must be a non-empty associative array: `array<string, mixed>`.
- Keys are validated column identifiers.
- Values may be supported PDO-bindable scalar values or `null`. Define and test handling for booleans; bind booleans consistently.
- Reject nested arrays/objects/resources unless a future documented type-mapping feature is deliberately added.
- An empty data array throws `InvalidArgumentException`; it must not produce invalid SQL.

**Where arrays**

- `$where` is an associative equality map: `array<string, scalar|null>`.
- Example: `['id' => 10, 'status' => 1]`.
- Multiple entries are combined using `AND`.
- A `null` value compiles to `IS NULL`, not `= NULL`.
- Empty `where` is forbidden for `update()` and array-based `delete()`.
- Do not accept raw SQL strings as conditions.
- Do not silently interpret arrays as `IN` conditions. If `IN`, OR groups, comparison operators, or nested logic are needed later, introduce a separately documented, validated condition format.

#### Function-by-function behavior

**`insert(string $table, array $data): int|string`**

- Inserts one row.
- Parameters: table identifier and non-empty associative column/value map.
- Return: inserted primary key from PDO `lastInsertId()`; normalize a decimal ID to `int` only when it safely fits `PHP_INT_MAX`, otherwise return the string. If the driver/table cannot provide an insert ID, throw a documented database exception rather than inventing an ID.
- Does not return a boolean or the inserted row.
- Throws `InvalidArgumentException` for invalid identifiers/data and a database exception for SQL/connection errors.

Example:

```php
$userId = insert('users', [
    'name' => 'Dayal',
    'username' => 'dayal',
    'password' => password_hash('secret', PASSWORD_DEFAULT),
]);
// $userId is int|string
```

**`update(string $table, array $data, array $where): int`**

- Updates rows matching every equality condition in `$where`.
- Both `$data` and `$where` must be non-empty.
- Return: affected row count from `PDOStatement::rowCount()` as an integer. A result of `0` is valid and may mean no rows matched or no values changed, depending on the database driver.
- Never allow an accidental all-row update. No implicit wildcard behavior.
- Throws on invalid/empty conditions or database errors.

Example:

```php
$affected = update(
    'users',
    ['name' => 'Updated Name'],
    ['id' => 10]
);
```

**`delete(string $table, int|string|array $where): int`**

- Supports a scalar primary-key shorthand or an associative equality map.
- Scalar `$where` means match the configured/default primary key column `id`: `delete('users', 10)`.
- Array `$where` means match all supplied conditions with `AND`.
- Reject `0`, empty strings, empty arrays, and invalid identifiers/values.
- Return: affected row count as integer.
- Never support deleting all rows through an empty condition. If a future maintenance API needs that capability, it must be a separate explicitly named method with a deliberate opt-in.

Example:

```php
$deleted = delete('users', 10);
$deleted = delete('users', ['status' => 0]);
```

**`getRow(string $table, array $where, array $options = []): ?array`**

- Selects one matching row.
- Return: associative row array, or `null` when no row matches.
- Always apply a limit of one internally.
- Options are restricted to the documented read options below.
- Do not return `false` for “not found”.

Example:

```php
$user = getRow('users', ['id' => 10]);

if ($user === null) {
    // No matching user.
}
```

**`getAll(string $table, array $where = [], array $options = []): array`**

- Selects matching rows.
- Return: a zero-based list of associative row arrays; no matches returns `[]`.
- Empty `where` is allowed and means all rows. This is a read-only operation.
- Require explicit pagination/limits in application code for potentially large tables; do not silently truncate results.
- Options are restricted to the documented read options below.

Example:

```php
$activeUsers = getAll('users', ['status' => 1], [
    'limit' => 50,
    'offset' => 0,
    'order_by' => 'id',
    'direction' => 'DESC',
]);
```

**Read options shape**

```php
/**
 * @param array{
 *     limit?: positive-int,
 *     offset?: non-negative-int,
 *     order_by?: non-empty-string,
 *     direction?: 'ASC'|'DESC'
 * } $options
 */
```

- Reject unknown option keys.
- `limit` must be a positive integer; `offset` must be a non-negative integer.
- `order_by` must be one validated column identifier (or a documented qualified identifier).
- `direction` accepts only `ASC` or `DESC`, case-normalized before SQL generation.
- Bind limit/offset as integers where the PDO driver supports it; otherwise validate and safely emit integer literals. Never concatenate unvalidated strings.

**`getValue(string $table, string $column, array $where): mixed`**

- Selects one column from the first matching row.
- Return: the column scalar value, or `null` when no row matches. A database column containing SQL NULL also returns `null`; use `exists()` or `getRow()` when the caller must distinguish these cases.
- Validate the column identifier.
- Never return a whole row.

Example:

```php
$username = getValue('users', 'username', ['id' => 10]);
```

**`countRows(string $table, array $where = []): int`**

- Returns `COUNT(*)` as a PHP integer.
- Empty `where` counts all rows; non-empty conditions use the common where contract.
- Do not fetch all rows just to count them.

Example:

```php
$totalUsers = countRows('users');
$activeUsers = countRows('users', ['status' => 1]);
```

**`exists(string $table, array $where): bool`**

- Returns `true` if at least one matching row exists, otherwise `false`.
- Use an efficient existence query; do not load full rows.
- Require a non-empty where map.

Example:

```php
$usernameTaken = exists('users', ['username' => 'dayal']);
```

**`dbquery(string $sql, array $params = []): PDOStatement`**

- Executes developer-authored SQL using a prepared statement.
- `$params` accepts either a positional list (`array<int, mixed>`) or named parameters (`array<string, mixed>`); do not mix both styles in one call.
- Bind values only. This function does not make arbitrary SQL safe: never concatenate untrusted input into `$sql`.
- Return: executed `PDOStatement`. For SELECT, the developer may call `fetch()`, `fetchAll()`, or `fetchColumn()`; for DML, use `rowCount()`.
- Do not automatically convert every result into an array because that prevents cursor-based fetching and makes SELECT/DML behavior ambiguous.
- Document that identifiers and SQL syntax cannot be parameter-bound.

Example:

```php
$stmt = dbquery(
    'SELECT * FROM users WHERE status = :status',
    ['status' => 1]
);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
```

**`dbtransaction(callable $callback): mixed`**

- Starts a transaction, calls the callback, commits if it returns normally, and returns the callback's return value unchanged.
- If the callback throws any `Throwable`, roll back and rethrow the same throwable.
- Callback receives the active PDO connection as its only argument: `callable(PDO): mixed`.
- Nested transaction behavior must be explicitly implemented with savepoints or rejected with a clear exception; never accidentally commit an outer transaction.
- Do not swallow exceptions or return a generic `false`.

Example:

```php
$result = dbtransaction(function (PDO $pdo): int {
    $userId = insert('users', [
        'name' => 'Dayal',
        'username' => 'dayal',
        'password' => password_hash('secret', PASSWORD_DEFAULT),
    ]);

    dbquery(
        'INSERT INTO audit_logs (event) VALUES (?)',
        ['user.created']
    );

    return $userId;
});
```

#### Database exception policy

Use a small documented exception hierarchy, for example:

- `DatabaseException extends RuntimeException` — connection/query/driver failures.
- `DatabaseConfigurationException extends DatabaseException` — missing or invalid database configuration.
- `InvalidArgumentException` — invalid public API arguments/identifiers/options.

Do not expose raw SQL, credentials, DSNs, filesystem paths, or stack traces to public HTTP responses. Keep the original exception as the previous exception for internal debugging. Log safe diagnostic context without logging passwords or sensitive bound values.

### 4.3 Partial, Component, and Content API — exact signatures

These functions include PHP files and emit their output. They return `void`; they do not return HTML strings or file paths.

```php
getHeader(?string $directory = null): void

getFooter(?string $directory = null): void

getSidebar(?string $directory = null): void

getPartial(string $directory, string $name): void

getComponent(string $directory, string $name): void

getContent(string $directory, string $name): void
```

- The optional directory for `getHeader()`, `getFooter()`, and `getSidebar()` is a public-root-relative directory such as `admin/partials`; it is not an absolute filesystem path.
- If omitted, use the current page's directory and the upward search behavior already specified in Phase 4.
- If explicitly supplied, search only that directory. Do not search parents or create elsewhere.
- For generic `getPartial()`, `getComponent()`, and `getContent()`, both arguments are required: first the public-root-relative directory, then the filename without the `.php` extension.
- Names must be simple filename stems, not paths. Reject slashes, backslashes, null bytes, `..`, and extensions in the name.
- Explicit directory must be a normalized relative path under `public/`; reject absolute paths, traversal, and symlink escapes.
- Include the resolved file exactly once per function call using `require` semantics (not `require_once`), so the same partial can intentionally render more than once on one page.
- Included file output is sent directly to the response. Do not buffer and return it unless a separate, explicitly named rendering API is later approved.
- Missing implicit partial: auto-create under the calling page directory, including production, without overwriting an existing file.
- Missing explicit target: throw a clear `PartialNotFoundException`; never silently fall back or auto-create elsewhere.
- Files must include the `APP_BOOTSTRAPPED` direct-access guard. Web server rules must also deny direct HTTP access to reusable directories.
- Do not pass arbitrary variables into included files using `extract()`. If data-passing is later needed, add a separately specified, validated parameter such as `array $data = []` and document variable scope/collision rules first.

Examples:

```php
// Resolve from current page, then parents up to public/.
getHeader();
getFooter();
getSidebar();

// Resolve only in the explicitly named public-relative directory.
getHeader('admin/partials');
getFooter('admin/partials');
getSidebar('admin/partials');

getPartial('admin/partials', 'header');
getComponent('admin/components', 'alert');
getContent('admin/content', 'dashboard');
```

### 4.4 Built-in helper functions

Implement only the following initial helpers when their corresponding subsystem exists. These are framework helpers, not PHP built-ins.

```php
config(string $key, mixed $default = null): mixed

url(string $path = ''): string

asset(string $path): string

redirect(string $to, int $status = 302): never

requestMethod(): string

requestPath(): string

input(string $key, mixed $default = null): mixed

old(string $key, mixed $default = null): mixed
```

Contracts:

- `config()`: dot-notation lookup (for example `database.host`); return the supplied default when the key is absent. Do not expose secret configuration in rendered debug output.
- `url()`: generate an application-base URL for a relative path; normalize slashes and preserve a valid query string/fragment. Do not treat arbitrary untrusted input as a trusted redirect destination.
- `asset()`: generate a URL rooted at the configured public asset base URL. It must not read or include a file. Reject control characters and malformed paths.
- `redirect()`: send a Location header and terminate execution; return type is `never`. Validate status as a valid 3xx status and prevent header injection. External redirects must be explicitly allowed/validated; default behavior should be same-origin.
- `requestMethod()`: return the uppercase HTTP method (for example `GET`, `POST`); normalize and validate the server value.
- `requestPath()`: return the normalized URL path without query string; do not decode it in a way that bypasses router security checks.
- `input()`: read a named input value from the documented request input sources; define precedence explicitly (recommended: POST body, then query string) and do not merge cookies/headers into ordinary input.
- `old()`: retrieve a previously flashed form input value from the session, excluding passwords, password confirmation, tokens, and other sensitive keys by default.
- Do not create ambiguous aliases such as `count()` (PHP already provides it).
- Do not implement speculative helpers with unclear behavior. Add a helper only with signature, types, return, exceptions, and tests documented.

### 4.5 Authentication API — exact initial contract

Use these signatures for the initial auth helpers:

```php
authUser(): ?array

has_login(): bool

attempt(string $username, string $password): bool

logout(): void

has_role(string $role): bool

authId(): int|string|null

authRole(): ?string
```

- `authUser()`: return the authenticated user as an associative array, or `null` if not authenticated. Do not return password hashes or secret columns.
- `has_login()`: return whether a valid authenticated session exists.
- `attempt()`: return `true` on successful authentication and `false` for invalid credentials/disabled account. Configuration/schema/database failures must throw exceptions, not return false.
- `logout()`: invalidate authenticated session state and rotate/destroy the session safely; return void.
- `has_role()`: return false when unauthenticated; otherwise compare the configured role. It is not a replacement for permission checks if fine-grained permissions are introduced.
- `authId()`: return the current user's configured ID or null.
- `authRole()`: return the current role string or null.
- Never expose password hashes in `authUser()`.
- Authentication and authorization must be checked server-side on every protected action.

### 4.6 Artisan CLI — command contract reference

Detailed behavior is defined in **Phase 7 — CLI and migrations**. Keep this table synchronized with implementation and CLI help.

| Command | Input | Main effect |
|---|---|---|
| `php artisan` | None | Show help for implemented commands |
| `php artisan serve` | None; documented optional host/port | Start local server with `public/` as document root |
| `php artisan create:page <path>` | Relative page path | Create `public/<path>/index.php` |
| `php artisan create:controller <name> [--resource]` | Controller name | Generate optional Controller; optionally scaffold resource action stubs |
| `php artisan create:model <name>` | Model name | Generate plain optional class under `app/Models/`; no ORM implied |
| `php artisan create:migration <name>` | Safe snake_case name | Generate timestamped migration under `database/migrations/` |
| `php artisan create:seeder <name>` | Name ending in `Seeder` | Generate seeder under `database/seeders/` |
| `php artisan migrate` | None | Run pending migrations and record batches |
| `php artisan migrate:status` | None | Display Pending/Applied state without schema changes |
| `php artisan migrate:rollback` | None | Roll back only the latest applied batch |
| `php artisan db:seed [name]` | Optional seeder name | Run `DatabaseSeeder` or the explicitly named seeder |
| `php artisan install:admin` | Secure interactive initial account details | Install optional Admin source/assets, migrate safely, create account, write manifest, clean temporary package |
| `php artisan optimize:clear` | None | Clear only Tista-generated cache artifacts |

**Optional-by-design:** developers may use any subset of these tools or none. They may write procedural PHP directly in page entry files, create their own classes, manage schema/data manually, or use another architecture. Never force Controllers, Models, Migrations, or Seeders on an application.

Do not add undocumented aliases or destructive flags. Any additional command requires an exact contract, safety rules, tests, and documentation. CLI help must list only implemented commands.

### 4.7 PHPDoc and @directive requirements for every source file

Every framework-owned PHP source file must be understandable without relying on the agent's memory. Add structured comments consistently.

At the top of every PHP file, add a file-level PHPDoc block containing:

- `@file` — file purpose.
- `@package TistaPHP` — logical package/module.
- `@since` — initial version or `0.1.0` during development.
- `@author Tista PHP Contributors` only if a project author convention is established; do not invent a person's identity.
- One or more project-specific `@directive` tags describing architectural constraints.

For every public function and public class/method, add PHPDoc with:

- One-line purpose.
- `@param` for every parameter, including array shape/generic details and accepted values.
- `@return` describing exact type and meaning.
- `@throws` for every meaningful exception type.
- `@example` for non-obvious APIs.
- `@directive` tags for important behavior/constraints.

Use these project directives consistently:

- `@directive public-api` — stable developer-facing function/API; signature changes require maintainer approval.
- `@directive internal-only` — internal implementation detail; not part of public API.
- `@directive no-raw-sql-values` — values must be bound through prepared statements.
- `@directive validate-identifiers` — SQL identifiers must be validated and quoted.
- `@directive filesystem-public-root-only` — filesystem access must remain inside `public/`.
- `@directive side-effect:filesystem-write` — function may create directories/files.
- `@directive side-effect:database-write` — function changes database state.
- `@directive output:included-php` — function emits output by including a PHP file and returns void.
- `@directive security-sensitive` — changes require security-focused tests/review.
- `@directive no-overwrite` — existing user files must never be overwritten implicitly.

Example:

```php
/**
 * Insert one row and return its generated primary key.
 *
 * @param non-empty-string $table Validated table name.
 * @param array<string, scalar|null> $data Column/value pairs.
 * @return int|string Generated primary key.
 * @throws InvalidArgumentException When the table or data is invalid.
 * @throws DatabaseException When the insert fails.
 *
 * @directive public-api
 * @directive no-raw-sql-values
 * @directive validate-identifiers
 * @directive side-effect:database-write
 * @directive security-sensitive
 */
function insert(string $table, array $data): int|string
{
    // Implementation...
}
```

Additional comment rules:

- Add comments that explain intent, constraints, security decisions, and non-obvious algorithms—not comments that merely repeat each line of code.
- Document every non-obvious array shape and configuration key.
- Use PHPStan/Psalm-compatible PHPDoc syntax where practical.
- Do not use a custom `@directive` as a replacement for standard `@param`, `@return`, or `@throws`.
- Do not leave TODO/FIXME comments for core security behavior. Implement it or clearly block the phase as incomplete.
- Keep comments accurate when code changes; stale comments are defects.
- Every generated PHP file (page, controller, partial, migration, config) must include a useful file header and relevant directives, not just framework core files.

## 4. Suggested Project Layout

Follow the approved layout; adjust only when implementation needs are demonstrated and documented. Do not add a `views/` directory.

```text
project/
├── Bootstrap/
│   └── bootstrap.php
├── app/
│   ├── Console/
│   │   ├── Artisan.php
│   │   └── dev-router.php
│   ├── Controllers/
│   ├── Models/
│   ├── Services/
│   └── Helpers/
├── config/
│   ├── app.php
│   ├── database.php
│   ├── auth.php
│   └── modules.php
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
│   └── tista-php/
│       └── framework-core/  # Composer-installed framework package
├── .env.example
├── .gitignore
├── artisan  # Thin launcher for app/Console/Artisan.php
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
