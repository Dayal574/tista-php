# Tista PHP

### Write PHP. Build Faster. Stay in Control.

**Project Type:** Lightweight PHP Development Starter Kit / Boilerplate\
**Composer Package:** `tista-php/framework`\
**Initial PHP Target:** PHP 8.4+\
**Database:** MySQL / MariaDB\
**Architecture:** Function-based Developer API, OOP-powered Core\
**Routing:** Folder-based PHP Routing\
**Web Root:** `public/`

------------------------------------------------------------------------

# 1. Project Overview

Tista PHP is a Lightweight PHP Development Starter Kit. Its purpose is to provide the foundation and reusable features needed to quickly build websites, landing pages, custom admin panels, and small-to-medium web applications using Raw PHP.

It is not intended to be a full-featured framework like Laravel. Instead, it will provide simple functions, database helpers, folder-based routing, an authentication API, reusable partials, and CLI features for everyday PHP developers.

The internal implementation of the framework may use OOP, PDO, Prepared Statements, and Composer Autoloading. However, developers will not be required to understand or work directly with all of these complexities.

## Core Philosophy

1. Simplicity over unnecessary complexity.
2. Developer freedom is more important than framework restrictions.
3. Function-based Development Interface.
4. Lightweight Core.
5. Optional Features on Demand.
6. No Unnecessary Abstraction.
7. Published Code Belongs to the Developer.

**Core Principle:** The framework will not force developers to work according to its own rules. Instead, it will provide the tools needed to make their work easier.

------------------------------------------------------------------------

# 2. The Idea Behind the Project

The idea for this Starter Kit is primarily inspired by WordPress Classic Theme Development.

Positive concepts adopted from WordPress:

- Function-based Development.
- Reusable Header, Footer, Sidebar, and Partial.
- Ready-made Admin Panel.
- Database-driven Application.
- Faster Website Development.

However, when customizing the design and structure of the WordPress Admin Panel according to specific requirements, developers often have to work within the limitations of its existing architecture.

Tista PHP aims to avoid those limitations and give developers full control over their own projects.

Once the Admin Panel is installed, its files will become part of the developer's own project source code. Developers will be able to modify the HTML, CSS, JavaScript, PHP, database queries, and business logic as needed.

------------------------------------------------------------------------

# 3. Main Features

## 3.1 Lightweight Core

The Core will contain only the essential systems:

- Application Bootstrap.
- Configuration Loader.
- Folder-based Routing.
- Database Connection.
- Database Helper Functions.
- Optional Laravel-style Query Builder with global DB facade.
- Authentication API.
- Request Helpers.
- URL and Asset Helpers.
- Reusable Partial Loader.
- CLI / Artisan Commands.

The Admin Panel, Mail System, Media Manager, and similar features will not be included in the Base Project.

## 3.2 Create a Project with Composer

```bash
composer create-project tista-php/framework my-project
cd my-project
```

After that, developers will be able to start working by creating PHP pages directly.

## 3.3 Folder-based Routing

The `index.php` file in every Public Directory will act as that directory's Entry Point.

Example:

| URL | PHP file to execute |
|---|---|
| `/` | `public/index.php` |
| `/about` | `public/about/index.php` |
| `/contact` | `public/contact/index.php` |
| `/admin` | `public/admin/index.php` |
| `/admin/login` | `public/admin/login/index.php` |
| `/admin/users` | `public/admin/users/index.php` |

PHP files must not be executed by directly including `index.php` in the URL.

Examples:

- `example.com/` will work.
- `example.com/about` will work.
- `example.com/admin` will work.
- Direct access to `example.com/index.php` will not be allowed.
- Direct access to `example.com/admin/index.php` will not be allowed.

The Web Server will internally rewrite the URL to the corresponding `index.php`. There will be no need to show the PHP filename in the browser's request URL.

A separate Controller or View will not be mandatory. Developers will be able to write business logic and HTML directly in PHP pages.

## 3.4 Reusable Partials, Components, and Content

Each Public Directory may contain the following folders as needed:

- `partials/`
- `components/`
- `content/`

Example:

```text
public/
├── index.php
├── partials/
│   └── header.php
│
└── admin/
    ├── index.php
    ├── partials/
    │   ├── header.php
    │   └── sidebar.php
    ├── components/
    │   ├── alert.php
    │   └── pagination.php
    └── content/
        └── dashboard.php
```

`public/admin/index.php`:

```php
<?php

getHeader();
getSidebar();
getContent('dashboard');
getFooter();
```

If no Directory Parameter is provided, the Partial Resolver will start searching in the directory of the currently executing page. If the file is not found, it will continue searching through parent directories up to `public/`.

`public/` is the highest allowed boundary. No file may be searched for or created outside it.

## 3.5 Database Helper Functions

A function-based Database API built on PDO and Prepared Statements.

```php
insert('users', [
    'name' => 'Tista',
    'username' => 'dayal',
    'password' => password_hash('secret', PASSWORD_DEFAULT),
]);

update('users', [
    'name' => 'Updated Name',
], [
    'id' => 10,
]);

delete('users', 10);

$user = getRow('users', ['id' => 10]);

$users = getAll('users', ['status' => 1]);

$total = countRows('users');

$exists = exists('users', ['username' => 'dayal']);

$result = dbquery(
    'SELECT * FROM users WHERE status = ?',
    [1]
);
```

Potential Helpers:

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

Security and Behavior:

- PDO Prepared Statements.
- Table and Column Identifier Validation.
- Safe WHERE Conditions for Update/Delete operations.
- Transaction Support.
- SQL Injection Prevention.
- Return Types and Error Behavior must be defined in the documentation.



### Optional Laravel-style Query Builder

Core-এর ভিতরে Laravel-এর মতো Fluent Query Builder থাকবে। এটি Framework-এর অংশ হলেও ব্যবহার করা বাধ্যতামূলক নয়। এটি ORM নয়; Model, Active Record বা automatic relationship system বাধ্যতামূলক করবে না।

Bootstrap load হওয়ার পর কোনো import, manual include বা object instantiate ছাড়াই নিচের API ব্যবহার করা যাবে:

```php
$users = DB::table('users')
    ->select('id', 'name')
    ->where('active', 1)
    ->get();
```

একই Global `DB` facade নিচের সব জায়গায় কাজ করবে:
- `public/index.php` এবং nested public page, bootstrap load হওয়ার পরে।
- Composer-autoloaded Controller।
- Composer-autoloaded Service।
- Bootstrap-এর পরে include করা procedural PHP file।

Query Builder-এর Connection lazy হবে: শুধু bootstrap load করার কারণে database connection open হবে না; প্রথম query execute হওয়ার সময় configured PDO connection resolve হবে।

প্রাথমিক API-তে Select, AddSelect, Distinct, Where, OrWhere, nested Where groups, WhereIn/NotIn, WhereNull/NotNull, WhereBetween, Date conditions, Join/LeftJoin/RightJoin/CrossJoin, OrderBy, Latest/Oldest, GroupBy, Having, Limit/Offset, Get/First/Find/Value/Pluck, Count/Min/Max/Sum/Avg, Exists/DoesntExist, Insert/InsertGetId, Update/Delete, Increment/Decrement এবং explicit bindings-সহ Raw Expression থাকবে। Transaction API-ও থাকতে হবে।

Security:
- সব value PDO Prepared Statement দিয়ে bind করতে হবে।
- Table/Column/Alias/Sort direction identifier; এগুলো placeholder দিয়ে bind করা যায় না। Strict validation ও safe quoting বাধ্যতামূলক।
- Raw SQL শুধুমাত্র explicit trusted-code API হবে; values আলাদা bindings দিয়ে পাঠাতে হবে।
- Unsafe operator, identifier, raw fragment এবং path reject করতে হবে।
- Condition ছাড়া Update/Delete দিয়ে সব row পরিবর্তন করা যাবে না; all-row operation থাকলে explicit opt-in লাগবে।
- Existing function-based Database Helpers স্বাধীনভাবে কাজ করবে; Query Builder ব্যবহার করতে বাধ্য করবে না।
- MySQL/MariaDB-তে query behavior, binding order, joins, nested conditions, null handling এবং writes test করতে হবে।
- প্রতিটি method-এর signature, parameter, return type, exceptions এবং supported database behavior documentation-এ নির্দিষ্ট করতে হবে। Implement ও test না করা method API হিসেবে advertise করা যাবে না।

প্রস্তাবিত internal files: `core/Database/DB.php`, `QueryBuilder.php`, `QueryExpression.php`। Global `DB` facade bootstrap থেকে register/load হবে। Query Builder optional usage; developer চাইলে শুধু existing helper functions ব্যবহার করতে পারবেন।

## 3.6 Authentication API

The Core will include an Authentication Engine.

Initial API:

```php
authUser();

has_login();

attempt($username, $password);

logout();

has_role('admin');
```

Additional helpers may be introduced in the future as needed:

```php
has_permission('users.edit');
authId();
authRole();
```

### Default User Schema

A Default Schema will be provided for the Admin Panel and Core Auth API:

```sql
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(150) UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) DEFAULT 'user',
    status TINYINT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

This is a Default Convention, not a mandatory Schema.

Developers will be able to define their own Table and Column Mapping through Configuration.

Example:

```php
// config/auth.php

return [
    'table' => 'admin',

    'columns' => [
        'id'       => 'admin_id',
        'name'     => 'full_name',
        'username' => 'login_name',
        'password' => 'password_hash',
        'role'     => 'user_role',
        'status'   => 'active',
    ],
];
```

The same Auth API will therefore work with an `admin` table instead of the default `users` table.

If a required Table or Column is missing, the system must throw a clear Configuration/Schema Exception. An invalid schema must not be reported as an ordinary Login Failure.

## 3.7 Optional Admin Panel

The Admin Panel will not be included with the Base Project. Developers can install it when needed:

```bash
php artisan install:admin
```

Installer responsibilities:

1. Temporarily install the `tista-php/framework-admin` Package through Composer.
2. Run the package Installer.
3. Publish the required PHP Files.
4. Copy CSS, JS, and Image Assets.
5. Validate the Database Schema and run the required Migrations.
6. Create an Admin Account securely.
7. Save the Installation Manifest.
8. Remove the Temporary Composer Package.

Proposed Package Flow:

```bash
composer require tista-php/framework-admin

# After publishing, migrations, and setup complete successfully

composer remove tista-php/framework-admin
```

The package will act only as an Installation Source. Published Runtime Files must not depend on any Class or Runtime Dependency from the removed package.

Developers will be able to customize the published Admin Panel files as they wish. There will be no Automatic Admin Update System.

Reinstall Protection must prevent existing Customized Files from being overwritten when the installer is run again.

Potential Default Admin Panel Features:

- Login / Logout.
- Dashboard.
- User Management.
- Profile Management.
- Settings.
- Role-based Access.
- Responsive Admin UI.

Developers will have complete freedom to modify the Admin Panel's UI and Business Logic.

## 3.8 CLI / Artisan

The CLI Entry File will be named `artisan`.

```bash
php artisan
```

Initial Commands:

```bash
php artisan serve

php artisan create:page about
php artisan create:page admin/users
php artisan create:page about --layout
php artisan create:page about --static
php artisan create:page about --layout --static

php artisan create:controller UserController
php artisan create:controller UserController --resource

php artisan create:model User

php artisan create:migration create_users_table

php artisan create:seeder UserSeeder

php artisan migrate
php artisan migrate:status
php artisan migrate:rollback

php artisan db:seed
php artisan db:seed UserSeeder

php artisan install:admin

php artisan optimize:clear
```

**Command responsibilities:**

- `create:page <path>`: creates `public/<path>/index.php`; `admin/users` creates `public/admin/users/index.php`.
- `create:page <path> --layout`: also creates `partials/header.php`, `partials/footer.php`, `components/alert.php`, `components/pagination.php`, and `content/page.php` with guarded starter templates.
- `create:page <path> --static`: also creates `assets/css/style.css`, `assets/js/main.js`, and an empty `assets/images/` directory. Both flags may be combined.
- `create:controller <name>`: creates a Controller under `app/Controllers/`; `--resource` adds empty `index/create/store/show/edit/update/destroy` action stubs without registering routes.
- `create:model <name>`: creates a plain PHP class under `app/Models/`; no ORM or Active Record is required.
- `create:migration <name>`: creates a timestamped migration under `database/migrations/`; it does not execute it.
- `create:seeder <name>`: creates a seeder under `database/seeders/`; it does not run automatically.
- `migrate`: runs only pending migrations and records batches.
- `migrate:status`: shows Pending/Applied state without schema changes.
- `migrate:rollback`: rolls back only the latest applied migration batch.
- `db:seed`: runs `DatabaseSeeder` if present; `db:seed UserSeeder` runs only that seeder.
- `install:admin`: installs the optional Admin Panel.
- `optimize:clear`: clears framework-generated cache.



### Advanced `create:page` options

`create:page` command-এর optional flags:

```bash
php artisan create:page about
php artisan create:page about --layout
php artisan create:page about --static
php artisan create:page about --layout --static
php artisan create:page admin/users --layout --static
```

**Default page file**

`php artisan create:page about` চালালে `public/about/index.php` তৈরি হবে। এটি খালি ফাইল হবে না। এতে থাকবে:
- `declare(strict_types=1);`
- Project root থেকে canonical `Bootstrap/bootstrap.php` load।
- UTF-8, viewport, title সহ basic HTML5 structure।
- Editable heading এবং starter content।
- Bootstrap load হওয়ার পরে global helpers ও `DB::table()` ব্যবহার করা যাবে—এমন comment।
- Page load হলেই database query বা connection execute করা যাবে না।

Nested page হলে generator নিজে সঠিক relative bootstrap path হিসাব করবে। যেমন `public/about/index.php` ও `public/admin/users/index.php` উভয়ই project root-এর একই bootstrap load করবে।



উদাহরণস্বরূপ, এক-সেগমেন্ট `about` page-এর generated `public/about/index.php` এমন হবে:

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

এখানে `dirname(__DIR__, 2)` এক-সেগমেন্ট page থেকে project root-এ পৌঁছায়। Nested path হলে generator page path segment অনুযায়ী depth হিসাব করবে: `public/admin/users/index.php`-এর জন্য `dirname(__DIR__, 3)`। Bootstrap path hardcode করে ভুল করা যাবে না।

**`--layout` flag**

এই flag দিলে page directory-তে নিচের folder ও starter PHP files তৈরি হবে:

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

সব generated PHP partial/component/content file-এ `APP_BOOTSTRAPPED` guard, ছোট editable template এবং প্রয়োজনীয় comment থাকবে। `index.php` bootstrap load করে documented helper API দিয়ে header, page content ও footer include করবে। Direct HTTP access web-server rule দিয়ে blocked থাকবে।

**`--static` flag**

এই flag দিলে একই page directory-তে নিচের structure তৈরি হবে:

```text
public/about/
└── assets/
    ├── css/
    │   └── style.css
    ├── js/
    │   └── main.js
    └── images/
```

- `style.css` এবং `main.js` খালি file হবে অথবা শুধু harmless starter comment থাকবে।
- `images/` folder খালি থাকবে।
- Static files web server সরাসরি serve করবে; PHP routing-এর মধ্য দিয়ে যাবে না।
- Asset URL nested page-এর জন্যও সঠিকভাবে generate হতে হবে।

**Flags একসাথে ব্যবহার**

`--layout` এবং `--static` independent; একসাথে দিলে দুই structure-এর union তৈরি হবে। Duplicate folder/file তৈরি হবে না। Combined mode-এ generated `index.php` layout load করবে এবং CSS/JS asset reference যুক্ত করবে।

Generator নিরাপত্তা:
- Exactly one page path; শুধু documented flags accept করবে।
- Unknown/duplicate flags reject করবে।
- Path traversal, absolute path, backslash, null byte, encoded traversal, extension, symlink escape reject করবে।
- Existing file overwrite করবে না।
- File conflict থাকলে preflight করে generation শুরু হওয়ার আগেই error দেবে; partial scaffold রেখে যাবে না।
- সব generated file-এর relative path এবং clean URL দেখাবে।
- Write failure হলে success message দেখাবে না।

**Important — these are optional tools:** developers may use Controllers, Models, Migrations, and Seeders, or use none of them. An application can be built entirely with PHP functions and folder-based page entry points. Tista PHP must not force MVC, an ORM, Controllers, or Models.

Generating a migration must not execute it; generating a seeder must not run it. Generators must prevent directory traversal and never overwrite existing files.


------------------------------------------------------------------------

# 4. Proposed Project Folder Structure

```text
my-project/
│
├── Bootstrap/
│   └── bootstrap.php
│
├── app/
│   ├── Controllers/
│   ├── Models/
│   ├── Services/
│   └── Helpers/
│
├── config/
│   ├── app.php
│   ├── database.php
│   ├── auth.php
│   └── modules.php
│
├── core/
│   ├── composer.json
│   ├── Application.php
│   │
│   ├── Auth/
│   │   ├── Auth.php
│   │   ├── AuthUser.php
│   │   ├── AuthSchema.php
│   │   └── AuthException.php
│   │
│   ├── Database/
│   │   ├── Database.php
│   │   ├── DB.php
│   │   ├── QueryBuilder.php
│   │   ├── QueryExpression.php
│   │   ├── Query.php
│   │   └── Schema.php
│   │
│   ├── Routing/
│   │   └── FolderRouter.php
│   │
│   ├── Http/
│   │   ├── Request.php
│   │   └── Response.php
│   │
│   ├── Support/
│   │   ├── helpers.php
│   │   ├── Url.php
│   │   └── Asset.php
│
├── vendor/
│   └── tista-php/
│       └── framework-core/
│
├── database/
│   ├── migrations/
│   └── seeders/
│
├── public/
│   ├── index.php
│   ├── .htaccess
│   │
│   ├── assets/
│   │   ├── css/
│   │   ├── js/
│   │   └── images/
│   │
│   ├── about/
│   │   ├── index.php
│   │   ├── partials/
│   │   ├── components/
│   │   └── content/
│   │
│   ├── contact/
│   │   └── index.php
│   │
│   └── admin/
│       ├── index.php
│       ├── login/
│       │   └── index.php
│       ├── users/
│       │   └── index.php
│       ├── partials/
│       │   ├── header.php
│       │   ├── footer.php
│       │   └── sidebar.php
│       ├── components/
│       │   ├── alert.php
│       │   └── pagination.php
│       ├── content/
│       │   └── dashboard.php
│       └── assets/
│           ├── css/
│           ├── js/
│           └── images/
│
├── storage/
│   ├── cache/
│   ├── logs/
│   ├── sessions/
│   └── modules/
│       └── admin.json
│
├── vendor/
│
├── .env
├── .env.example
├── .gitignore
├── artisan
├── composer.json
└── README.md
```

**Important:** There will be no separate `views/` Folder. PHP Pages and their Reusable UI Files will remain inside their respective Public Directories.

------------------------------------------------------------------------

# 5. Responsibilities of Folders and Files

## `app/`

Application-specific Code belonging to the Developer.

Developers may keep Controllers, Models, Services, and their own Helper Functions here. OOP will not be mandatory.

## `config/`

Project Configuration:

- `app.php`: Application Name, Base URL, Timezone, etc.
- `database.php`: Database Connection.
- `auth.php`: Authentication Table and Column Mapping.
- `modules.php`: Installed Module Information.

## `core/`

The Internal Engine of the Starter Kit.

It will contain the implementation of Routing, Database, Authentication, Request, and Helpers.

## `core/Auth/`

The Authentication Engine. It will handle Login, Logout, Current User, Role Checking, and Schema Mapping.

## `core/Database/`

The internal implementation of the PDO Connection, Database Helpers, and optional Laravel-style Fluent Query Builder. The global `DB` facade is available after bootstrap; developers may use it or ignore it and continue using the function-based helpers.

## `core/Routing/`

It will resolve the URL to the corresponding Public Directory's `index.php`.

## `core/Http/`

Request and Response Handling.

## `core/Support/`

Global Helper Functions and URL/Asset Utilities.

## `database/`

Database Migrations and Seeders.

Admin Installer Migrations may also be published here.

## `public/`

The only Web-accessible Directory. The Web Server's Document Root must point to this Folder.

It will contain Public Page Entry Points and Static Assets.

## `public/admin/`

The published Source Code of the Admin Panel. Admin Pages, Partials, Components, and Assets will be stored here.

## `public/admin/assets/`

Static CSS, JavaScript, and Image Files for the Admin Panel. These files will be directly accessible from the Browser.

## `public/admin/partials/`

Header, Footer, Sidebar, and other Reusable PHP Files. These files must not be directly accessible from the Browser; they will be used through PHP Include/Require.

## `public/admin/components/`

Reusable UI Components such as Alert, Pagination, and Modal. These must also not be directly accessible from the Browser.

## `public/admin/content/`

Reusable Page Content and UI Sections. These must not be accessible without Include/Require either.

## `storage/`

Cache, Log, Session, and Module Installation Information. This Folder will remain outside the Web Root.

## `vendor/`

Composer's Installed Dependencies and Autoload Files.

## `artisan`

The CLI Entry Point.

------------------------------------------------------------------------

# 6. Public URL and Entry Point Security

This project will follow one important rule:

**The Browser will access only Clean URLs; PHP Entry File names must not be used directly in URLs.**

Examples:

| Browser URL | Internal PHP File | Result |
|---|---|---|
| `/` | `public/index.php` | Allowed |
| `/about` | `public/about/index.php` | Allowed |
| `/admin` | `public/admin/index.php` | Allowed |
| `/admin/login` | `public/admin/login/index.php` | Allowed |
| `/index.php` | `public/index.php` | Direct access forbidden |
| `/admin/index.php` | `public/admin/index.php` | Direct access forbidden |
| `/admin/login/index.php` | `public/admin/login/index.php` | Direct access forbidden |

Entry Files will be executed through Internal Rewrites by the Web Server. If the Browser's Original Request contains a `.php` URL, it will be blocked.

## 6.1 Web Server Document Root

The most important Security Rule:

```text
Document Root = /path/to/my-project/public
```

`core`, `app`, `config`, `database`, `storage`, `.env`, and `vendor` must remain outside the Web Root.

## 6.2 Apache `.htaccess`

A Basic Configuration for `public/.htaccess`:

```apache
Options -Indexes
DirectoryIndex index.php

RewriteEngine On

# Block direct requests to every PHP file.
# Internal rewrites are allowed because THE_REQUEST
# retains the original browser request.
RewriteCond %{THE_REQUEST} \s/+[^\s?]*\.php(?:[?\s]) [NC]
RewriteRule ^ - [F,L]

# Block internal reusable directories.
RewriteRule (^|/)(partials|components|content)(/|$) - [F,L,NC]

# Block hidden files and directories.
RewriteRule (^|/)\. - [F,L]

# Serve existing static files directly.
RewriteCond %{REQUEST_FILENAME} -f
RewriteRule ^ - [L]

# Root URL -> public/index.php
RewriteRule ^$ index.php [L]

# Clean URL -> matching directory's index.php
RewriteRule ^(.+?)/?$ $1/index.php [L,QSA]
```

Main behavior of this Configuration:

- `/` will internally execute `index.php`.
- `/admin` will internally execute `admin/index.php`.
- `/about` will internally execute `about/index.php`.
- `/admin/assets/css/admin.css` will be served directly as a Static File.
- A direct request to `/admin/index.php` will be blocked.
- A direct request to `/admin/partials/header.php` will be blocked.
- The `partials`, `components`, and `content` Directories will not be directly accessible.

Depending on the Apache setup, `mod_rewrite` must be enabled and `AllowOverride All` must be configured.

## 6.3 Nginx Configuration

The same behavior must be configured separately for Nginx.

```nginx
server {
    listen 80;
    server_name example.com;

    root /var/www/my-project/public;
    index index.php;

    autoindex off;

    # Block internal reusable directories.
    location ~* /(?:partials|components|content)(?:/|$) {
        deny all;
    }

    # Block hidden files and directories.
    location ~ /\.(?!well-known) {
        deny all;
    }

    # PHP entry point handling.
    location ~ \.php$ {

        # Block if the original browser request contains .php.
        if ($request_uri ~* \.php(?:[/?]|$)) {
            return 404;
        }

        # Only index.php may execute.
        if ($uri !~ /index\.php$) {
            return 404;
        }

        try_files $uri =404;

        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;

        fastcgi_pass unix:/run/php/php8.4-fpm.sock;
    }

    # Existing files are served directly.
    # Clean URLs internally resolve to index.php.
    location / {
        try_files $uri $uri/ $uri/index.php?$query_string;
    }
}
```

The PHP-FPM Socket Path must be changed according to the developer's own Server.

**Note:** Apache and Nginx Configurations are alternatives; there is no need to use both in the same Server Block. Before deployment, both Direct PHP URL blocking and Internal Rewriting must be tested on the actual Server.

------------------------------------------------------------------------

# 7. Partial, Component, and Content Resolver

This is one of the most important Features of the Starter Kit.

Each Public Directory will be able to use Reusable Files from its own `partials`, `components`, and `content` Folders.

## 7.1 Resolution Rules

Consider the following structure:

```text
public/
├── index.php
├── partials/
│   └── header.php
│
└── admin/
    ├── index.php
    └── partials/
        └── sidebar.php
```

From `public/admin/index.php`:

```php
<?php

getHeader();
getSidebar();
```

No Parameter is passed to `getHeader()`. Therefore, the Resolver will search in this order:

1. `public/admin/partials/header.php`
2. `public/partials/header.php`
3. Continue searching through parent directories under `public/` until the Public Root is reached.

Here, `public/` is the highest allowed boundary. No file may be searched for outside it.

If `header.php` is not found anywhere, it will be created under the directory of the **Page from which the Function was called**, inside `partials/header.php`.

Examples:

- If called from `public/index.php`, create `public/partials/header.php`.
- If called from `public/admin/index.php`, create `public/admin/partials/header.php`.
- If called from `public/admin/users/index.php`, create `public/admin/users/partials/header.php`.

In other words, if the file is not found in a Parent Folder, no file will be created there. The new file will be created in the Calling Page's own Directory.

The newly created `header.php` must contain a Default HTML/PHP Template and Direct Access Protection.

## 7.2 Load a Partial from a Specific Directory

Developers may provide a specific Directory if they wish:

```php
getHeader('admin/partials');

getFooter('admin/partials');

getSidebar('admin/partials');

getPartial('admin/partials', 'header');

getComponent('admin/components', 'alert');

getContent('admin/content', 'dashboard');
```

If an Explicit Directory is provided, the Resolver will search for the requested file only in that Directory. If it is not found, it must report an Error safely; it must not silently fall back to another Directory.

## 7.3 Basic Partial Loader Example

This is a conceptual Implementation. Path Validation and Error Handling must be made more complete in the Final Core.

```php
function resolvePartial(
    string $type,
    string $filename,
    ?string $directory = null
): string {

    $publicRoot = realpath(APP_PUBLIC_PATH);

    if ($publicRoot === false) {
        throw new RuntimeException('Public directory not found.');
    }

    // Explicit directory: resolve only inside public/.
    if ($directory !== null) {
        $relative = trim($directory, '/\\\\');

        if (
            $relative === '' ||
            str_contains($relative, '..') ||
            str_starts_with($relative, '/')
        ) {
            throw new InvalidArgumentException(
                'Invalid partial directory.'
            );
        }

        $candidate = $publicRoot
            . DIRECTORY_SEPARATOR
            . $relative
            . DIRECTORY_SEPARATOR
            . $filename
            . '.php';

        $real = realpath($candidate);

        if (
            $real !== false &&
            str_starts_with(
                $real,
                $publicRoot . DIRECTORY_SEPARATOR
            ) &&
            is_file($real)
        ) {
            return $real;
        }

        throw new RuntimeException('Partial not found.');
    }

    // The directory of the currently executing public page.
    $current = realpath(
        dirname($_SERVER['SCRIPT_FILENAME'])
    );

    if (
        $current === false ||
        !str_starts_with(
            $current,
            $publicRoot
        )
    ) {
        throw new RuntimeException('Invalid page directory.');
    }

    // Search current directory, then parents up to public/.
    while (true) {
        $candidate = $current
            . DIRECTORY_SEPARATOR
            . $type
            . DIRECTORY_SEPARATOR
            . $filename
            . '.php';

        if (is_file($candidate)) {
            $real = realpath($candidate);

            if (
                $real !== false &&
                str_starts_with(
                    $real,
                    $publicRoot . DIRECTORY_SEPARATOR
                )
            ) {
                return $real;
            }
        }

        if ($current === $publicRoot) {
            break;
        }

        $parent = dirname($current);

        if (
            $parent === $current ||
            !str_starts_with(
                $parent,
                $publicRoot
            )
        ) {
            break;
        }

        $current = $parent;
    }

    // Not found: create under the calling page's directory.
    $pageDirectory = realpath(
        dirname($_SERVER['SCRIPT_FILENAME'])
    );

    $targetDirectory = $pageDirectory
        . DIRECTORY_SEPARATOR
        . $type;

    if (!is_dir($targetDirectory)) {
        mkdir($targetDirectory, 0755, true);
    }

    $newFile = $targetDirectory
        . DIRECTORY_SEPARATOR
        . $filename
        . '.php';

    if (!file_exists($newFile)) {
        $template = <<<'PHP'
<?php

if (!defined('APP_BOOTSTRAPPED')) {
    http_response_code(403);
    exit('Direct access denied.');
}

// Write your reusable markup here.

PHP;

        file_put_contents($newFile, $template, LOCK_EX);
    }

    return $newFile;
}
```

In the example above, `$type` and `$filename` must also be validated against Allowlisted Values. Symlinks must not be allowed to escape `public/`. Failures from `mkdir()` and `file_put_contents()` must be handled.

## 7.4 getHeader() Example

```php
function getHeader(?string $directory = null): void
{
    $file = resolvePartial(
        'partials',
        'header',
        $directory
    );

    require $file;
}
```

`getFooter()`, `getSidebar()`, `getComponent()`, and `getContent()` may use the same Resolver.

## 7.5 Direct Access Protection for Auto-created Partials

Bootstrap File:

```php
<?php

define('APP_BOOTSTRAPPED', true);

// Load Composer
// Load configuration
// Load helpers
// Initialize application
```

Auto-created `header.php`:

```php
<?php

if (!defined('APP_BOOTSTRAPPED')) {
    http_response_code(403);
    exit('Direct access denied.');
}
?>

<header>
    <!-- Header content -->
</header>
```

Every PHP File inside `footer.php`, `sidebar.php`, `components`, and `content` must have the same type of Guard.

When requested directly from the Browser, the new PHP Request will not have the Constant Defined, so access will be denied.

There will be two layers of Protection: Web Server-level Blocking and PHP-level Guard.

------------------------------------------------------------------------

# 8. Static Asset Serving

`public/admin/assets/` is a Public Static Directory.

CSS, JavaScript, and Image Files stored here will be served directly from the Browser.

```text
public/admin/assets/
├── css/
│   └── admin.css
├── js/
│   └── admin.js
└── images/
    └── logo.png
```

Usage:

```php
<link
    rel="stylesheet"
    href="<?= asset('admin/assets/css/admin.css') ?>"
>

<script src="<?= asset('admin/assets/js/admin.js') ?>"></script>

<img
    src="<?= asset('admin/assets/images/logo.png') ?>"
    alt="Logo"
>
```

PHP Include or Routing will not be required for Static Assets. The Web Server will serve the files directly.

------------------------------------------------------------------------

# 9. Freedom to Use Composer Autoloading or Manual Require

Composer PSR-4 Autoloading will be used for Controller, Model, Service, and Helper Classes inside `app/`.

However, developers may also load files manually using `require` or `require_once`. Both approaches must work side by side.

## 9.1 Composer Autoload Configuration

`composer.json`:

```json
{
    "name": "tista-php/framework",
    "type": "project",
    "require": {
        "php": "^8.4"
    },
    "autoload": {
        "psr-4": {
            "App\\\\": "app/"
        },
        "files": [
            "app/Helpers/functions.php"
        ]
    }
}
```

Then:

```bash
composer dump-autoload
```

## 9.2 Using Autoload

Consider the following structure:

```text
app/
└── Controllers/
    └── UserController.php
```

`UserController.php`:

```php
<?php

namespace App\\Controllers;

class UserController
{
    public function index(): void
    {
        echo 'User Controller';
    }
}
```

`public/admin/dashboard.php`:

```php
<?php

use App\\Controllers\\UserController;

$controller = new UserController();

$controller->index();
```

The Developer will not need to Require `UserController.php` separately. Composer Autoloader will load the file when the Class is used.

## 9.3 Using Manual Require

Developers may also load files manually without using Composer Autoload:

```php
<?php

require_once BASEDIR . '/app/Controllers/UserController.php';

$controller = new \\App\\Controllers\\UserController();

$controller->index();
```

This must also work.

## 9.4 Compatibility Between Autoload and Manual Require

Both approaches must be usable together.

Some rules:

1. Composer PSR-4 Mapping must be correct.
2. Namespace and Class Names must follow PSR-4 Convention.
3. Manual Require must use the correct File Path.
4. `require_once` may be used to avoid the risk of loading the same file multiple times.
5. Unnecessary Coupling must not be introduced between Framework Core Classes and Developer Classes.

**Goal:** Composer Autoload will be the convenient Default, while developers will retain the freedom to use Manual Require.

------------------------------------------------------------------------

# 10. Security and Development Rules

The Core must follow these Security Principles:

1. PDO Prepared Statements.
2. SQL Identifier Validation.
3. Password Hashing and Verification.
4. Session ID Regeneration after Login.
5. Secure Session Cookies.
6. CSRF Protection.
7. Login Rate Limiting.
8. Server-side Role Authorization.
9. File Path Traversal Protection.
10. Public Document Root Restriction.
11. Direct Access Protection for Internal PHP Files.
12. Error and Exception Handling.
13. Disable Sensitive Error Output in Production.
14. Authentication Checks on Protected Admin Panel Pages.


### Output Escaping Helper (Core)

The Core must provide a globally available HTML output escaping helper:

~~~php
e(mixed $value): string
~~~

Implementation contract:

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

- Load the helper through the canonical bootstrap. It must be available without imports in public page entry files, partials, Controllers, Services, and included procedural PHP files.
- Developers must use e() when rendering database values, user input, API data, or any other untrusted value in HTML text nodes and quoted HTML attributes.
- Use ENT_QUOTES | ENT_SUBSTITUTE and explicitly specify UTF-8.
- Handle null consistently; the proposed contract converts it to an empty string.
- Do not automatically escape all PHP output or change native echo / <?= ... ?> behavior. Escaping must remain explicit and predictable.
- e() is for HTML text and quoted attributes. It is not a universal sanitizer for JavaScript, CSS, URLs, or arbitrary HTML.
- For JavaScript data, use json_encode() with appropriate JSON_HEX_TAG, JSON_HEX_AMP, JSON_HEX_APOS, and JSON_HEX_QUOT flags, or an equivalent safe serializer.
- URL components require URL encoding and appropriate scheme/host validation. CSS values require allowlist validation. If user-authored HTML is intentionally allowed, use a dedicated HTML sanitizer.
- Keep SQL injection protection separate from HTML output escaping: PDO prepared statements protect database queries; e() protects HTML rendering.
- Add automated tests for script tags, event-handler attributes, quotes, ampersands, invalid UTF-8, null, integers, and ordinary Unicode text.

Example:

~~~php
$user = getRow('users', ['id' => 10]);
?>
<h1><?= e($user['name'] ?? '') ?></h1>
<input value="<?= e($user['email'] ?? '') ?>">
~~~

Authentication and Authorization are two different concepts.

`has_login()` will only check Login Status. Role or Permission Checks must be performed separately for Admin Pages.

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

------------------------------------------------------------------------

# 11. Development Roadmap

## Phase 1: Core Development

- Bootstrap.
- Configuration Loader.
- Folder Router.
- Database Connection.
- Database Helpers.
- URL and Asset Helpers.
- Partial Resolver.
- Request Helpers.

## Phase 2: Composer and Developer Helpers

- Composer PSR-4 Autoloading.
- Manual Require Compatibility.
- Global Helper Loading.
- Application Base Path Constant.
- Error Handling.

## Phase 3: Authentication

- Auth Engine.
- Default User Schema.
- Configurable Table Mapping.
- Login / Logout.
- Role Checking.
- Session Security.

## Phase 4: CLI

- Artisan Entry Point.
- Page Generator.
- Optional Controller Generator (including resource action scaffolding).
- Optional Model Generator.
- Migration Generator, Runner, Status, and Batch Rollback Commands.
- Seeder Generator and Seeder Runner.
- Development Server.
- Optimize Clear.

## Phase 5: Admin Module

- Separate Composer Package.
- Admin Template.
- Login System.
- Dashboard.
- User Management.
- Installation Script.
- Database Migration.
- Temporary Package Cleanup.

## Phase 6: Documentation and Release

- Installation Guide.
- Helper Function Documentation.
- Database Documentation.
- Admin Installation Guide.
- Security Documentation.
- Example Projects.

------------------------------------------------------------------------

# 12. Final Project Philosophy

Tista PHP will not force any Developer to follow a specific Architecture.

- Developers may use only PHP Functions if they wish.
- Developers may optionally create and use Controllers, Models, Migrations, and Seeders.
- Developers may install the Admin Panel if they wish.
- Developers may build their own Admin Panel if they wish.
- Developers may use the Framework's Authentication if they wish.
- Developers may write their own Authentication System if they wish.
- Developers may use Composer Autoload.
- Developers may use Manual Require whenever needed.

The responsibility of the Framework is to reduce Repetitive Development Work and provide Developers with the tools they need.

**Write PHP. Build Faster. Stay in Control.**
