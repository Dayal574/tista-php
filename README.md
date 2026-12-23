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
- PDO prepared statements are used internally for database operations.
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

### Example database usage

```php
$user = getRow('users', ['id' => 10]);
$activeUsers = getAll('users', ['status' => 1]);
$result = dbquery('SELECT * FROM users WHERE status = ?', [1]);
```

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

These functions are intended APIs, not currently shipped runtime code. Refer to [`to-do.md`](to-do.md) for the complete architecture, folder layout, Apache/Nginx guidance, partial resolver rules, security requirements and roadmap.
