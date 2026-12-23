# Tista PHP

A lightweight, function-first PHP framework concept. See [to-do.md](to-do.md) for the full specification.

> Status: specification / planned design. This repository does not yet contain a runnable framework implementation. Composer installation is planned after package development and publication.

## Planned installation

```bash
composer create-project tista-php/framework my-project
cd my-project
```

This will become available after the `tista-php/framework` package is implemented and published. Until then, clone this repository to read the documentation:

```bash
git clone https://github.com/Dayal574/tista-php.git
cd tista-php
```

## How it is designed to work

- `public/` is the only web-accessible document root.
- Clean URLs map to each folder's `index.php`: `/` → `public/index.php`, `/about` → `public/about/index.php`, `/admin/users` → `public/admin/users/index.php`.
- PHP entry filenames are not intended to be accessed directly; web-server rewrites serve clean URLs.
- Function-based helpers provide reusable partials and database operations.
- A global `e()` helper is planned for context-appropriate HTML escaping of untrusted values; it does not replace JavaScript, URL, CSS, or HTML sanitization.
- PDO prepared statements are used internally for database operations.
- A Laravel-inspired fluent Query Builder (`DB::table()`) is planned as an optional Core API; it will be available globally after bootstrap without requiring developers to use it.
- Composer PSR-4 autoloading is the default for app classes, while `require_once` remains allowed.
- Authentication and authorization are separate checks.
- The Admin Panel is an optional module that publishes editable source code into the application.

### Example page

```php
<?php
getHeader();
?>
<main><h1>About Tista PHP</h1></main>
<?php getFooter(); ?>
```

### Example safe HTML output

Database values and other untrusted data should be escaped when rendered into HTML text or quoted attributes:

~~~php
<?php
$user = getRow('users', ['id' => 10]);
?>
<h1><?= e($user['name'] ?? '') ?></h1>
<input value="<?= e($user['email'] ?? '') ?>">
~~~

The planned `e()` helper uses HTML escaping. JavaScript data, URLs, CSS values, and intentionally allowed user-authored HTML require their own context-specific handling.

### Example database usage

After the application bootstrap has loaded, developers will be able to choose either the function-based helpers or the optional fluent Query Builder:

```php
// Function-based API
$user = getRow('users', ['id' => 10]);
$activeUsers = getAll('users', ['status' => 1]);
$result = dbquery('SELECT * FROM users WHERE status = ?', [1]);

// Optional Query Builder API
$users = DB::table('users')
    ->select('id', 'name')
    ->where('active', 1)
    ->get();
```

The Query Builder is planned as a PDO-backed SQL builder, not a mandatory ORM. It will use prepared statements and validated SQL identifiers. The global `DB` facade will be available after bootstrap in public page files, Controllers, and Services.

### Example authentication check

```php
if (!has_login()) {
    redirect('/admin/login');
    exit;
}

if (!has_role('admin')) {
    http_response_code(403);
    exit('Access denied.');
}
```

These functions and the Query Builder are intended APIs, not currently shipped runtime code. Refer to [`to-do.md`](to-do.md) for the complete architecture, folder layout, Apache/Nginx guidance, partial resolver rules, Query Builder contract, advanced `create:page --layout` / `--static` scaffolding, security requirements and roadmap.
