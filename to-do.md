# Tista PHP

### লিখুন PHP, দ্রুত তৈরি করুন, নিয়ন্ত্রণ রাখুন

**প্রকল্পের ধরন:** Lightweight PHP Development Starter Kit / Boilerplate\
**Composer Package:** `tista-php/framework`\
**প্রাথমিক PHP Target:** PHP 8.4+\
**Database:** MySQL / MariaDB\
**Architecture:** Function-based Developer API, OOP-powered Core\
**Routing:** Folder-based PHP Routing\
**Web Root:** `public/`

------------------------------------------------------------------------

# ১. প্রকল্প পরিচিতি

Tista PHP হলো একটি Lightweight PHP Development Starter Kit। এর
উদ্দেশ্য হলো Raw PHP ব্যবহার করে Website, Landing Page, Custom Admin Panel
এবং ছোট-মাঝারি Web Application দ্রুত তৈরি করতে প্রয়োজনীয় ভিত্তি ও
পুনর্ব্যবহারযোগ্য সুবিধা দেওয়া।

এটি Laravel-এর মতো পূর্ণাঙ্গ Framework হওয়ার উদ্দেশ্যে তৈরি নয়। বরং সাধারণ
PHP Developer-দের জন্য সহজ Function, Database Helper, Folder-based
Routing, Authentication API, Reusable Partial এবং CLI সুবিধা দেবে।

Framework-এর অভ্যন্তরীণ Implementation OOP, PDO, Prepared Statement এবং
Composer Autoloading ব্যবহার করতে পারে। কিন্তু ব্যবহারকারীকে এসব জটিলতা
জানতেই হবে---এমন বাধ্যবাধকতা থাকবে না।

## মূল দর্শন

1.  সরলতা, অপ্রয়োজনীয় জটিলতা নয়।
2.  Framework-এর নিয়মের চেয়ে Developer-এর স্বাধীনতা বেশি গুরুত্বপূর্ণ।
3.  Function-based Development Interface।
4.  Lightweight Core।
5.  প্রয়োজন অনুযায়ী Optional Feature।
6.  অপ্রয়োজনীয় Abstraction নয়।
7.  Publish করা Code-এর মালিক Developer।

**মূলনীতি:** Framework Developer-কে নিজের নিয়মে কাজ করতে বাধ্য করবে না;
বরং Developer-এর কাজ সহজ করার জন্য প্রয়োজনীয় সুবিধা দেবে।

------------------------------------------------------------------------

# ২. প্রকল্পের পেছনের ধারণা

এই Starter Kit-এর ধারণা মূলত WordPress Classic Theme Development থেকে
অনুপ্রাণিত।

WordPress থেকে পাওয়া ইতিবাচক ধারণা:

-   Function-based Development।
-   Reusable Header, Footer, Sidebar এবং Partial।
-   Ready-made Admin Panel।
-   Database-driven Application।
-   দ্রুত Website Development।

তবে WordPress Admin Panel-এর Design এবং Structure নিজের প্রয়োজন অনুযায়ী
পরিবর্তন করতে গেলে অনেক সময় বিদ্যমান Architecture-এর সীমাবদ্ধতার মধ্যে কাজ
করতে হয়।

Tista PHP সেই সীমাবদ্ধতা এড়িয়ে Developer-কে নিজের Project-এর ওপর
পূর্ণ নিয়ন্ত্রণ দিতে চায়।

এখানে Admin Panel একবার Install হলে সেটি Developer-এর Project-এর নিজস্ব
Source Code হয়ে যাবে। Developer প্রয়োজনমতো HTML, CSS, JavaScript, PHP,
Database Query এবং Business Logic পরিবর্তন করতে পারবেন।

------------------------------------------------------------------------

# ৩. প্রধান ফিচার

## ৩.১ Lightweight Core

Core-এ শুধু প্রয়োজনীয় System থাকবে:

-   Application Bootstrap।
-   Configuration Loader।
-   Folder-based Routing।
-   Database Connection।
-   Database Helper Functions।
-   Authentication API।
-   Request Helper।
-   URL এবং Asset Helper।
-   Reusable Partial Loader।
-   CLI / Artisan Commands।

Admin Panel, Mail System, Media Manager ইত্যাদি Base Project-এর অংশ হবে
না।

## ৩.২ Composer দিয়ে Project তৈরি

``` bash
composer create-project tista-php/framework my-project
cd my-project
```

এরপর Developer সরাসরি PHP Page তৈরি করে কাজ শুরু করতে পারবেন।

## ৩.৩ Folder-based Routing

প্রতিটি Public Directory-এর `index.php` সেই Directory-এর Entry Point হবে।

উদাহরণ:

  URL              চালানো হবে
  ---------------- --------------------------------
  `/`              `public/index.php`
  `/about`         `public/about/index.php`
  `/contact`       `public/contact/index.php`
  `/admin`         `public/admin/index.php`
  `/admin/login`   `public/admin/login/index.php`
  `/admin/users`   `public/admin/users/index.php`

URL-এ `index.php` লিখে সরাসরি PHP ফাইল চালানো যাবে না।

উদাহরণ:

-   `example.com/` কাজ করবে।
-   `example.com/about` কাজ করবে।
-   `example.com/admin` কাজ করবে।
-   `example.com/index.php` সরাসরি Access করা যাবে না।
-   `example.com/admin/index.php` সরাসরি Access করা যাবে না।

Web Server internally URL-কে সংশ্লিষ্ট `index.php`-তে পাঠাবে। Browser-এর
Request URL-এ PHP ফাইলের নাম দেখানোর প্রয়োজন নেই।

এখানে আলাদা Controller বা View বাধ্যতামূলক নয়। Developer সরাসরি PHP Page-এ
Business Logic এবং HTML লিখতে পারবেন।

## ৩.৪ Reusable Partial, Component এবং Content

প্রতিটি Public Directory-এর অধীনে প্রয়োজন অনুযায়ী নিচের Folder রাখা যাবে:

-   `partials/`
-   `components/`
-   `content/`

উদাহরণ:

``` text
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

``` php
<?php

getHeader();
getSidebar();
getContent('dashboard');
getFooter();
```

কোনো Directory Parameter না দিলে Partial Resolver বর্তমান চলমান Page-এর
Directory থেকে খোঁজা শুরু করবে। না পেলে Parent Directory ধরে `public/`
পর্যন্ত খুঁজবে।

`public/` হলো সর্বোচ্চ সীমা। এর বাইরে কোনো File খোঁজা বা তৈরি করা যাবে না।

## ৩.৫ Database Helper Functions

PDO এবং Prepared Statement-এর ওপর ভিত্তি করে Function-based Database API।

``` php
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

সম্ভাব্য Helper:

-   `insert()`
-   `update()`
-   `delete()`
-   `getRow()`
-   `getAll()`
-   `getValue()`
-   `countRows()`
-   `exists()`
-   `dbquery()`
-   `dbtransaction()`

নিরাপত্তা ও আচরণ:

-   PDO Prepared Statements।
-   Table এবং Column Identifier Validation।
-   Update/Delete-এর ক্ষেত্রে নিরাপদ Where Condition।
-   Transaction Support।
-   SQL Injection প্রতিরোধ।
-   Return Type এবং Error Behaviour Documentation-এ নির্দিষ্ট করা।

## ৩.৬ Authentication API

Core-এ Authentication Engine থাকবে।

প্রাথমিক API:

``` php
authUser();

has_login();

attempt($username, $password);

logout();

has_role('admin');
```

ভবিষ্যতে প্রয়োজন অনুযায়ী:

``` php
has_permission('users.edit');
authId();
authRole();
```

### Default User Schema

Admin Panel এবং Core Auth API-এর জন্য Default Schema থাকবে:

``` sql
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

এটি Default Convention, বাধ্যতামূলক Schema নয়।

Developer Configuration থেকে নিজের Table এবং Column Mapping দিতে পারবেন।

উদাহরণ:

``` php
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

এখানে `users` টেবিলের বদলে `admin` টেবিল ব্যবহার করেও একই Auth API চালানো
যাবে।

Required Table বা Column না থাকলে পরিষ্কার Configuration/Schema Exception
দেখাতে হবে। ভুল Schema-কে সাধারণ Login Failure হিসেবে দেখানো যাবে না।

## ৩.৭ Optional Admin Panel

Admin Panel Base Project-এর সঙ্গে থাকবে না। প্রয়োজন হলে Developer Install
করবেন:

``` bash
php artisan install:admin
```

Installer-এর কাজ:

1.  Composer দিয়ে `tista-php/framework-admin` Package সাময়িকভাবে Install
    করা।
2.  Package-এর Installer চালানো।
3.  প্রয়োজনীয় PHP Files Publish করা।
4.  CSS, JS এবং Image Assets Copy করা।
5.  Database Schema যাচাই ও প্রয়োজনীয় Migration চালানো।
6.  নিরাপদভাবে Admin Account তৈরি করা।
7.  Installation Manifest সংরক্ষণ করা।
8.  Temporary Composer Package Remove করা।

প্রস্তাবিত Package Flow:

``` bash
composer require tista-php/framework-admin

# Publish, migration এবং setup সফল হওয়ার পর

composer remove tista-php/framework-admin
```

Package শুধু Installation Source হিসেবে কাজ করবে। Published Runtime Files
কোনোভাবেই Removed Package-এর Class বা Runtime Dependency-এর ওপর নির্ভর
করবে না।

Admin Panel-এর Published Files Developer নিজের মতো পরিবর্তন করবেন।
Automatic Admin Update System থাকবে না।

Reinstall Protection থাকবে, যাতে আবার Install চালালে আগে থেকে থাকা
Customized Files Overwrite না হয়।

Admin Panel-এর সম্ভাব্য Default Features:

-   Login / Logout।
-   Dashboard।
-   User Management।
-   Profile Management।
-   Settings।
-   Role-based Access।
-   Responsive Admin UI।

Admin Panel-এর UI এবং Business Logic Developer সম্পূর্ণ পরিবর্তন করতে
পারবেন।

## ৩.৮ CLI / Artisan

CLI Entry File হবে `artisan`.

```bash
php artisan
```

প্রাথমিক Commands:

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

**প্রতিটি Command-এর উদ্দেশ্য:**

- `create:page <path>`: তৈরি করবে `public/<path>/index.php`; `admin/users` দিলে তৈরি হবে `public/admin/users/index.php`.
- `create:controller <name>`: তৈরি করবে `app/Controllers/`; `--resource` দিলে খালি `index/create/store/show/edit/update/destroy` Action Method তৈরি করবে; Route যুক্ত করবে না.
- `create:model <name>`: তৈরি করবে `app/Models/`; কোনো ORM বা Active Record বাধ্যতামূলক নয়.
- `create:migration <name>`: তৈরি করবে `database/migrations/`; এটি Execute করবে না.
- `create:seeder <name>`: তৈরি করবে `database/seeders/`; নিজে থেকে Run করবে না.
- `migrate`: শুধু Pending Migration চালাবে এবং Batch-সহ History রাখবে.
- `migrate:status`: Pending/Applied অবস্থা দেখাবে; Schema পরিবর্তন করবে না.
- `migrate:rollback`: শুধু সর্বশেষ Applied Migration Batch Rollback করবে.
- `db:seed`: `DatabaseSeeder` থাকলে সেটি চালাবে; `db:seed UserSeeder` দিলে শুধু ওই Seeder চালাবে.
- `install:admin`: Optional Admin Panel Install করবে.
- `optimize:clear`: Framework-এর তৈরি Cache পরিষ্কার করবে.

**গুরুত্বপূর্ণ — এগুলো ঐচ্ছিক সুবিধা:** Developer চাইলে Controller, Model, Migration ও Seeder ব্যবহার করবেন; চাইলে একটিও ব্যবহার করবেন না। শুধু PHP Function এবং Folder-based Page দিয়েও Application তৈরি করা যাবে। Framework কাউকে MVC, ORM, Controller বা Model ব্যবহার করতে বাধ্য করবে না।

Migration Generate করলেই তা Execute হবে না এবং Seeder Generate করলেই তা Run হবে না। সব Generator-এ Directory Traversal Protection ও Existing File Overwrite Protection থাকতে হবে.


------------------------------------------------------------------------

# ৪. প্রস্তাবিত Project Folder Structure

``` text
my-project/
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
│   │
│   └── Bootstrap/
│       └── bootstrap.php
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

**গুরুত্বপূর্ণ:** আলাদা `views/` Folder থাকবে না। PHP Page এবং তার Reusable
UI Files সংশ্লিষ্ট Public Directory-এর মধ্যেই থাকবে।

------------------------------------------------------------------------

# ৫. Folder এবং File-এর দায়িত্ব

## `app/`

Developer-এর Application-specific Code।

এখানে Developer চাইলে Controller, Model, Service এবং নিজের Helper
Function রাখতে পারবেন। OOP বাধ্যতামূলক নয়।

## `config/`

Project Configuration:

-   `app.php`: Application Name, Base URL, Timezone ইত্যাদি।
-   `database.php`: Database Connection।
-   `auth.php`: Authentication Table এবং Column Mapping।
-   `modules.php`: Installed Module Information।

## `core/`

Starter Kit-এর Internal Engine।

এখানে Routing, Database, Authentication, Request এবং Helper-এর
Implementation থাকবে।

## `core/Auth/`

Authentication Engine। Login, Logout, Current User, Role Checking এবং
Schema Mapping পরিচালনা করবে।

## `core/Database/`

PDO Connection এবং Database Helper-এর Internal Implementation।

## `core/Routing/`

URL থেকে সংশ্লিষ্ট Public Directory-এর `index.php` Resolve করবে।

## `core/Http/`

Request এবং Response Handling।

## `core/Support/`

Global Helper Function এবং URL/Asset Utility।

## `database/`

Database Migration এবং Seeder।

Admin Installer-এর Migration-ও এখানে Publish করা যাবে।

## `public/`

একমাত্র Web-accessible Directory। Web Server-এর Document Root অবশ্যই এই
Folder হবে।

এখানে Public Page Entry Point এবং Static Assets থাকবে।

## `public/admin/`

Admin Panel-এর Published Source Code। Admin Page, Partial, Component এবং
Assets এখানে থাকবে।

## `public/admin/assets/`

Admin Panel-এর Static CSS, JavaScript এবং Image Files। এগুলো Browser থেকে
সরাসরি Access করা যাবে।

## `public/admin/partials/`

Header, Footer, Sidebar এবং অন্যান্য Reusable PHP Files। এগুলো সরাসরি
Browser থেকে Access করা যাবে না; PHP Include/Require-এর মাধ্যমে ব্যবহার
করা হবে।

## `public/admin/components/`

Reusable UI Components, যেমন Alert, Pagination এবং Modal। এগুলোও সরাসরি
Browser থেকে Access করা যাবে না।

## `public/admin/content/`

Page-এর Reusable Content এবং UI Sections। এগুলোও Include/Require ছাড়া
Access করা যাবে না।

## `storage/`

Cache, Log, Session এবং Module Installation Information। এই Folder Web
Root-এর বাইরে থাকবে।

## `vendor/`

Composer-এর Installed Dependencies এবং Autoload Files।

## `artisan`

CLI Entry Point।

------------------------------------------------------------------------

# ৬. Public URL এবং Entry Point Security

এই প্রকল্পে একটি গুরুত্বপূর্ণ নিয়ম থাকবে:

**Browser শুধু Clean URL Access করবে; PHP Entry File-এর নাম সরাসরি URL-এ
ব্যবহার করতে পারবে না।**

উদাহরণ:

  -----------------------------------------------------------------------------------
  Browser URL                Internal PHP File                ফলাফল
  -------------------------- -------------------------------- -----------------------
  `/`                        `public/index.php`               অনুমোদিত

  `/about`                   `public/about/index.php`         অনুমোদিত

  `/admin`                   `public/admin/index.php`         অনুমোদিত

  `/admin/login`             `public/admin/login/index.php`   অনুমোদিত

  `/index.php`               `public/index.php`               সরাসরি Access নিষিদ্ধ

  `/admin/index.php`         `public/admin/index.php`         সরাসরি Access নিষিদ্ধ

  `/admin/login/index.php`   `public/admin/login/index.php`   সরাসরি Access নিষিদ্ধ
  -----------------------------------------------------------------------------------

এখানে Web Server-এর Internal Rewrite-এর মাধ্যমে Entry File চালানো হবে।
Browser-এর Original Request যদি `.php` URL হয়, সেটি Block হবে।

## ৬.১ Web Server Document Root

সবচেয়ে গুরুত্বপূর্ণ Security Rule:

``` text
Document Root = /path/to/my-project/public
```

`core`, `app`, `config`, `database`, `storage`, `.env` এবং `vendor` Web
Root-এর বাইরে থাকবে।

## ৬.২ Apache `.htaccess`

`public/.htaccess`-এর একটি Basic Configuration:

``` apache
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

এই Configuration-এর মূল আচরণ:

-   `/` internally `index.php` চালাবে।
-   `/admin` internally `admin/index.php` চালাবে।
-   `/about` internally `about/index.php` চালাবে।
-   `/admin/assets/css/admin.css` সরাসরি Static File হিসেবে Serve হবে।
-   `/admin/index.php` সরাসরি Request করলে Block হবে।
-   `/admin/partials/header.php` সরাসরি Request করলে Block হবে।
-   `partials`, `components`, `content` Directory সরাসরি Access করা যাবে
    না।

Apache-এ প্রয়োজন অনুযায়ী `mod_rewrite` সক্রিয় এবং `AllowOverride All`
Configured থাকতে হবে।

## ৬.৩ Nginx Configuration

Nginx-এর জন্য একই আচরণ আলাদাভাবে Configure করতে হবে।

``` nginx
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

PHP-FPM Socket Path নিজের Server অনুযায়ী পরিবর্তন করতে হবে।

**নোট:** Apache এবং Nginx Configuration বিকল্প হিসেবে ব্যবহার হবে; একই
Server Block-এ দুটো একসঙ্গে ব্যবহার করার প্রয়োজন নেই। Deployment-এর আগে
বাস্তব Server-এ Direct PHP URL এবং Internal Rewrite দুটোই পরীক্ষা করতে হবে।

------------------------------------------------------------------------

# ৭. Partial, Component এবং Content Resolver

এটি Starter Kit-এর অন্যতম গুরুত্বপূর্ণ Feature।

প্রতিটি Public Directory নিজের `partials`, `components` এবং `content`
Folder থেকে Reusable File ব্যবহার করতে পারবে।

## ৭.১ Resolution Rule

ধরা যাক:

``` text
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

`public/admin/index.php` থেকে:

``` php
<?php

getHeader();
getSidebar();
```

`getHeader()`-এর কোনো Parameter নেই। তাই Resolver এই ক্রমে খুঁজবে:

1.  `public/admin/partials/header.php`
2.  `public/partials/header.php`
3.  `public/`-এর অধীন Parent Directory ধরে উপরে খুঁজবে, যতক্ষণ না Public
    Root-এ পৌঁছায়।

এখানে `public/` হলো সর্বোচ্চ সীমা। এর বাইরে কোনো File খোঁজা যাবে না।

যদি কোথাও `header.php` না পাওয়া যায়, তাহলে **যে Page থেকে Function Call
হয়েছে, সেই Page-এর Directory-এর অধীনে** `partials/header.php` তৈরি হবে।

উদাহরণ:

-   `public/index.php` থেকে Call হলে তৈরি হবে
    `public/partials/header.php`।
-   `public/admin/index.php` থেকে Call হলে তৈরি হবে
    `public/admin/partials/header.php`।
-   `public/admin/users/index.php` থেকে Call হলে তৈরি হবে
    `public/admin/users/partials/header.php`।

অর্থাৎ Parent Folder-এ File না পেলে সেখানে File তৈরি হবে না; নতুন File
তৈরি হবে Calling Page-এর নিজস্ব Directory-তে।

নতুন `header.php`-তে Default HTML/PHP Template এবং Direct Access
Protection থাকবে।

## ৭.২ নির্দিষ্ট Directory দিয়ে Partial Load

Developer চাইলে নির্দিষ্ট Directory দিতে পারবেন:

``` php
getHeader('admin/partials');

getFooter('admin/partials');

getSidebar('admin/partials');

getPartial('admin/partials', 'header');

getComponent('admin/components', 'alert');

getContent('admin/content', 'dashboard');
```

Explicit Directory দিলে Resolver সেই Directory-তেই নির্দিষ্ট File খুঁজবে। না
পেলে নিরাপদভাবে Error দেবে; অন্য Directory-তে নীরবে Fallback করবে না।

## ৭.৩ Basic Partial Loader Example

এটি ধারণাগত Implementation। Final Core-এ Path Validation এবং Error
Handling আরও সম্পূর্ণ করতে হবে।

``` php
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
        $relative = trim($directory, '/\\');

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

উপরের উদাহরণে `$type` এবং `$filename`-ও Allowlisted Value দিয়ে Validate
করতে হবে। Symlink দিয়ে `public/`-এর বাইরে যাওয়ার সুযোগ রাখা যাবে না।
`mkdir()` ও `file_put_contents()` ব্যর্থ হলে Error Handle করতে হবে।

## ৭.৪ getHeader() Example

``` php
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

`getFooter()`, `getSidebar()`, `getComponent()` এবং `getContent()` একই
Resolver ব্যবহার করতে পারবে।

## ৭.৫ Auto-created Partial-এর Direct Access Protection

Bootstrap File:

``` php
<?php

define('APP_BOOTSTRAPPED', true);

// Load Composer
// Load configuration
// Load helpers
// Initialize application
```

Auto-created `header.php`:

``` php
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

`footer.php`, `sidebar.php`, `components` এবং `content`-এর প্রতিটি PHP
File-এ একই ধরনের Guard থাকবে।

Browser থেকে সরাসরি Request করলে নতুন PHP Request-এ Constant Defined
থাকবে না, তাই Access Denied হবে।

Web Server-level Blocking এবং PHP-level Guard---দুই স্তরের Protection
থাকবে।

------------------------------------------------------------------------

# ৮. Static Asset Serving

`public/admin/assets/` একটি Public Static Directory।

এখানে থাকা CSS, JavaScript এবং Image Browser থেকে সরাসরি Serve হবে।

``` text
public/admin/assets/
├── css/
│   └── admin.css
├── js/
│   └── admin.js
└── images/
    └── logo.png
```

ব্যবহার:

``` php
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

Static Asset-এর জন্য PHP Include বা Routing দরকার হবে না। Web Server
সরাসরি File Serve করবে।

------------------------------------------------------------------------

# ৯. Composer Autoloading এবং Manual Require---দুটির স্বাধীনতা

`app/`-এর Controller, Model, Service এবং Helper Class-এর জন্য Composer
PSR-4 Autoloading ব্যবহার করা হবে।

তবে Developer চাইলে নিজের হাতে `require` বা `require_once` করেও File
Load করতে পারবেন। দুই পদ্ধতি পাশাপাশি কাজ করতে হবে।

## ৯.১ Composer Autoload Configuration

`composer.json`:

``` json
{
    "name": "tista-php/framework",
    "type": "project",
    "require": {
        "php": "^8.4"
    },
    "autoload": {
        "psr-4": {
            "App\\": "app/"
        },
        "files": [
            "app/Helpers/functions.php"
        ]
    }
}
```

এরপর:

``` bash
composer dump-autoload
```

## ৯.২ Autoload ব্যবহার

ধরা যাক:

``` text
app/
└── Controllers/
    └── UserController.php
```

`UserController.php`:

``` php
<?php

namespace App\Controllers;

class UserController
{
    public function index(): void
    {
        echo 'User Controller';
    }
}
```

`public/admin/dashboard.php`:

``` php
<?php

use App\Controllers\UserController;

$controller = new UserController();

$controller->index();
```

এখানে Developer-কে `UserController.php` আলাদাভাবে Require করতে হবে না।
Composer Autoloader Class ব্যবহার করার সময় File Load করবে।

## ৯.৩ Manual Require ব্যবহার

Developer চাইলে Composer Autoload ব্যবহার না করেও File নিজে Load করতে
পারবেন:

``` php
<?php

require_once BASEDIR . '/app/Controllers/UserController.php';

$controller = new \App\Controllers\UserController();

$controller->index();
```

এটিও কাজ করবে।

## ৯.৪ Autoload এবং Manual Require-এর Compatibility

এই দুই পদ্ধতি একসঙ্গে ব্যবহারযোগ্য হতে হবে।

কিছু নিয়ম:

1.  Composer PSR-4 Mapping সঠিক থাকতে হবে।
2.  Namespace এবং Class Name PSR-4 Convention অনুযায়ী রাখতে হবে।
3.  Manual Require-এ সঠিক File Path দিতে হবে।
4.  একই File বারবার Load হওয়ার ঝুঁকি এড়াতে `require_once` ব্যবহার করা যাবে।
5.  Framework-এর Core Class এবং Developer-এর Class-এর মধ্যে অপ্রয়োজনীয়
    Coupling রাখা যাবে না।

**লক্ষ্য:** Composer Autoload হবে সুবিধাজনক Default; Manual Require
ব্যবহারের স্বাধীনতাও থাকবে।

------------------------------------------------------------------------

# ১০. Security এবং Development Rules

Core-এ নিম্নলিখিত Security Principles অনুসরণ করতে হবে:

1.  PDO Prepared Statements।
2.  SQL Identifier Validation।
3.  Password Hashing এবং Verification।
4.  Login-এর পর Session ID Regeneration।
5.  Secure Session Cookie।
6.  CSRF Protection।
7.  Login Rate Limiting।
8.  Server-side Role Authorization।
9.  File Path Traversal Protection।
10. Public Document Root Restriction।
11. Internal PHP Files-এর Direct Access Protection।
12. Error এবং Exception Handling।
13. Production-এ Sensitive Error Output বন্ধ রাখা।
14. Admin Panel-এর Protected Page-এ Authentication Check।

Authentication এবং Authorization আলাদা বিষয়।

`has_login()` শুধু Login Status যাচাই করবে। Admin Page-এর জন্য Role বা
Permission Check আলাদাভাবে করতে হবে।

``` php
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

# ১১. Development Roadmap

## Phase 1: Core Development

-   Bootstrap।
-   Configuration Loader।
-   Folder Router।
-   Database Connection।
-   Database Helpers।
-   URL এবং Asset Helpers।
-   Partial Resolver।
-   Request Helpers।

## Phase 2: Composer এবং Developer Helpers

-   Composer PSR-4 Autoloading।
-   Manual Require Compatibility।
-   Global Helper Loading।
-   Application Base Path Constant।
-   Error Handling।

## Phase 3: Authentication

-   Auth Engine।
-   Default User Schema।
-   Configurable Table Mapping।
-   Login / Logout।
-   Role Checking।
-   Session Security।

## Phase 4: CLI

-   Artisan Entry Point।
-   Page Generator।
-   Optional Controller Generator (Resource Action Scaffold সহ)।
-   Optional Model Generator।
-   Migration Generator, Runner, Status এবং Batch Rollback Commands।
-   Seeder Generator এবং Seeder Runner।
-   Development Server।
-   Optimize Clear।

## Phase 5: Admin Module

-   Separate Composer Package।
-   Admin Template।
-   Login System।
-   Dashboard।
-   User Management।
-   Installation Script।
-   Database Migration।
-   Temporary Package Cleanup।

## Phase 6: Documentation এবং Release

-   Installation Guide।
-   Helper Function Documentation।
-   Database Documentation।
-   Admin Installation Guide।
-   Security Documentation।
-   Example Projects।

------------------------------------------------------------------------

# ১২. চূড়ান্ত Project Philosophy

Tista PHP কোনো Developer-কে নির্দিষ্ট Architecture অনুসরণ করতে বাধ্য
করবে না।

-   কেউ চাইলে শুধু PHP Function ব্যবহার করে কাজ করবেন।
-   কেউ চাইলে Controller, Model, Migration এবং Seeder তৈরি ও ব্যবহার করবেন।
-   কেউ চাইলে Admin Panel Install করবেন।
-   কেউ চাইলে নিজের Admin Panel তৈরি করবেন।
-   কেউ চাইলে Framework-এর Authentication ব্যবহার করবেন।
-   কেউ চাইলে নিজের Authentication System লিখবেন।
-   কেউ Composer Autoload ব্যবহার করবেন।
-   কেউ প্রয়োজন অনুযায়ী Manual Require করবেন।

Framework-এর দায়িত্ব হলো Repetitive Development Work কমানো এবং
Developer-কে প্রয়োজনীয় Tools সরবরাহ করা।

**Write PHP. Build Faster. Stay in Control.**

------------------------------------------------------------------------

# English Version

# Tista PHP

### Write PHP. Build Faster. Stay in Control.

**Project Type:** Lightweight PHP Development Starter Kit / Boilerplate\
**Composer Package:** \`tista-php/framework\`\
**Initial PHP Target:** PHP 8.4+\
**Database:** MySQL / MariaDB\
**Architecture:** Function-based Developer API, OOP-powered Core\
**Routing:** Folder-based PHP Routing\
**Web Root:** \`public/\`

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

\`\`\`bash
composer create-project tista-php/framework my-project
cd my-project
\`\`\`

After that, developers will be able to start working by creating PHP pages directly.

## 3.3 Folder-based Routing

The \`index.php\` file in every Public Directory will act as that directory's Entry Point.

Example:

| URL | PHP file to execute |
|---|---|
| \`/\` | \`public/index.php\` |
| \`/about\` | \`public/about/index.php\` |
| \`/contact\` | \`public/contact/index.php\` |
| \`/admin\` | \`public/admin/index.php\` |
| \`/admin/login\` | \`public/admin/login/index.php\` |
| \`/admin/users\` | \`public/admin/users/index.php\` |

PHP files must not be executed by directly including \`index.php\` in the URL.

Examples:

- \`example.com/\` will work.
- \`example.com/about\` will work.
- \`example.com/admin\` will work.
- Direct access to \`example.com/index.php\` will not be allowed.
- Direct access to \`example.com/admin/index.php\` will not be allowed.

The Web Server will internally rewrite the URL to the corresponding \`index.php\`. There will be no need to show the PHP filename in the browser's request URL.

A separate Controller or View will not be mandatory. Developers will be able to write business logic and HTML directly in PHP pages.

## 3.4 Reusable Partials, Components, and Content

Each Public Directory may contain the following folders as needed:

- \`partials/\`
- \`components/\`
- \`content/\`

Example:

\`\`\`text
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
\`\`\`

\`public/admin/index.php\`:

\`\`\`php
<?php

getHeader();
getSidebar();
getContent('dashboard');
getFooter();
\`\`\`

If no Directory Parameter is provided, the Partial Resolver will start searching in the directory of the currently executing page. If the file is not found, it will continue searching through parent directories up to \`public/\`.

\`public/\` is the highest allowed boundary. No file may be searched for or created outside it.

## 3.5 Database Helper Functions

A function-based Database API built on PDO and Prepared Statements.

\`\`\`php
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
\`\`\`

Potential Helpers:

- \`insert()\`
- \`update()\`
- \`delete()\`
- \`getRow()\`
- \`getAll()\`
- \`getValue()\`
- \`countRows()\`
- \`exists()\`
- \`dbquery()\`
- \`dbtransaction()\`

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

\`\`\`php
authUser();

has_login();

attempt($username, $password);

logout();

has_role('admin');
\`\`\`

Additional helpers may be introduced in the future as needed:

\`\`\`php
has_permission('users.edit');
authId();
authRole();
\`\`\`

### Default User Schema

A Default Schema will be provided for the Admin Panel and Core Auth API:

\`\`\`sql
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
\`\`\`

This is a Default Convention, not a mandatory Schema.

Developers will be able to define their own Table and Column Mapping through Configuration.

Example:

\`\`\`php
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
\`\`\`

The same Auth API will therefore work with an \`admin\` table instead of the default \`users\` table.

If a required Table or Column is missing, the system must throw a clear Configuration/Schema Exception. An invalid schema must not be reported as an ordinary Login Failure.

## 3.7 Optional Admin Panel

The Admin Panel will not be included with the Base Project. Developers can install it when needed:

\`\`\`bash
php artisan install:admin
\`\`\`

Installer responsibilities:

1. Temporarily install the \`tista-php/framework-admin\` Package through Composer.
2. Run the package Installer.
3. Publish the required PHP Files.
4. Copy CSS, JS, and Image Assets.
5. Validate the Database Schema and run the required Migrations.
6. Create an Admin Account securely.
7. Save the Installation Manifest.
8. Remove the Temporary Composer Package.

Proposed Package Flow:

\`\`\`bash
composer require tista-php/framework-admin

# After publishing, migrations, and setup complete successfully

composer remove tista-php/framework-admin
\`\`\`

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
- Project root থেকে canonical `core/Bootstrap/bootstrap.php` load।
- UTF-8, viewport, title সহ basic HTML5 structure।
- Editable heading এবং starter content।
- Bootstrap load হওয়ার পরে global helpers ও `DB::table()` ব্যবহার করা যাবে—এমন comment।
- Page load হলেই database query বা connection execute করা যাবে না।

Nested page হলে generator নিজে সঠিক relative bootstrap path হিসাব করবে। যেমন `public/about/index.php` ও `public/admin/users/index.php` উভয়ই project root-এর একই bootstrap load করবে।



উদাহরণস্বরূপ, এক-সেগমেন্ট `about` page-এর generated `public/about/index.php` এমন হবে:

```php
<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/core/Bootstrap/bootstrap.php';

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

\`\`\`text
my-project/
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
│   │
│   └── Bootstrap/
│       └── bootstrap.php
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
\`\`\`

**Important:** There will be no separate \`views/\` Folder. PHP Pages and their Reusable UI Files will remain inside their respective Public Directories.

------------------------------------------------------------------------

# 5. Responsibilities of Folders and Files

## \`app/\`

Application-specific Code belonging to the Developer.

Developers may keep Controllers, Models, Services, and their own Helper Functions here. OOP will not be mandatory.

## \`config/\`

Project Configuration:

- \`app.php\`: Application Name, Base URL, Timezone, etc.
- \`database.php\`: Database Connection.
- \`auth.php\`: Authentication Table and Column Mapping.
- \`modules.php\`: Installed Module Information.

## \`core/\`

The Internal Engine of the Starter Kit.

It will contain the implementation of Routing, Database, Authentication, Request, and Helpers.

## \`core/Auth/\`

The Authentication Engine. It will handle Login, Logout, Current User, Role Checking, and Schema Mapping.

## \`core/Database/\`

The internal implementation of the PDO Connection and Database Helpers.

## \`core/Routing/\`

It will resolve the URL to the corresponding Public Directory's \`index.php\`.

## \`core/Http/\`

Request and Response Handling.

## \`core/Support/\`

Global Helper Functions and URL/Asset Utilities.

## \`database/\`

Database Migrations and Seeders.

Admin Installer Migrations may also be published here.

## \`public/\`

The only Web-accessible Directory. The Web Server's Document Root must point to this Folder.

It will contain Public Page Entry Points and Static Assets.

## \`public/admin/\`

The published Source Code of the Admin Panel. Admin Pages, Partials, Components, and Assets will be stored here.

## \`public/admin/assets/\`

Static CSS, JavaScript, and Image Files for the Admin Panel. These files will be directly accessible from the Browser.

## \`public/admin/partials/\`

Header, Footer, Sidebar, and other Reusable PHP Files. These files must not be directly accessible from the Browser; they will be used through PHP Include/Require.

## \`public/admin/components/\`

Reusable UI Components such as Alert, Pagination, and Modal. These must also not be directly accessible from the Browser.

## \`public/admin/content/\`

Reusable Page Content and UI Sections. These must not be accessible without Include/Require either.

## \`storage/\`

Cache, Log, Session, and Module Installation Information. This Folder will remain outside the Web Root.

## \`vendor/\`

Composer's Installed Dependencies and Autoload Files.

## \`artisan\`

The CLI Entry Point.

------------------------------------------------------------------------

# 6. Public URL and Entry Point Security

This project will follow one important rule:

**The Browser will access only Clean URLs; PHP Entry File names must not be used directly in URLs.**

Examples:

| Browser URL | Internal PHP File | Result |
|---|---|---|
| \`/\` | \`public/index.php\` | Allowed |
| \`/about\` | \`public/about/index.php\` | Allowed |
| \`/admin\` | \`public/admin/index.php\` | Allowed |
| \`/admin/login\` | \`public/admin/login/index.php\` | Allowed |
| \`/index.php\` | \`public/index.php\` | Direct access forbidden |
| \`/admin/index.php\` | \`public/admin/index.php\` | Direct access forbidden |
| \`/admin/login/index.php\` | \`public/admin/login/index.php\` | Direct access forbidden |

Entry Files will be executed through Internal Rewrites by the Web Server. If the Browser's Original Request contains a \`.php\` URL, it will be blocked.

## 6.1 Web Server Document Root

The most important Security Rule:

\`\`\`text
Document Root = /path/to/my-project/public
\`\`\`

\`core\`, \`app\`, \`config\`, \`database\`, \`storage\`, \`.env\`, and \`vendor\` must remain outside the Web Root.

## 6.2 Apache \`.htaccess\`

A Basic Configuration for \`public/.htaccess\`:

\`\`\`apache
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
\`\`\`

Main behavior of this Configuration:

- \`/\` will internally execute \`index.php\`.
- \`/admin\` will internally execute \`admin/index.php\`.
- \`/about\` will internally execute \`about/index.php\`.
- \`/admin/assets/css/admin.css\` will be served directly as a Static File.
- A direct request to \`/admin/index.php\` will be blocked.
- A direct request to \`/admin/partials/header.php\` will be blocked.
- The \`partials\`, \`components\`, and \`content\` Directories will not be directly accessible.

Depending on the Apache setup, \`mod_rewrite\` must be enabled and \`AllowOverride All\` must be configured.

## 6.3 Nginx Configuration

The same behavior must be configured separately for Nginx.

\`\`\`nginx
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
\`\`\`

The PHP-FPM Socket Path must be changed according to the developer's own Server.

**Note:** Apache and Nginx Configurations are alternatives; there is no need to use both in the same Server Block. Before deployment, both Direct PHP URL blocking and Internal Rewriting must be tested on the actual Server.

------------------------------------------------------------------------

# 7. Partial, Component, and Content Resolver

This is one of the most important Features of the Starter Kit.

Each Public Directory will be able to use Reusable Files from its own \`partials\`, \`components\`, and \`content\` Folders.

## 7.1 Resolution Rules

Consider the following structure:

\`\`\`text
public/
├── index.php
├── partials/
│   └── header.php
│
└── admin/
    ├── index.php
    └── partials/
        └── sidebar.php
\`\`\`

From \`public/admin/index.php\`:

\`\`\`php
<?php

getHeader();
getSidebar();
\`\`\`

No Parameter is passed to \`getHeader()\`. Therefore, the Resolver will search in this order:

1. \`public/admin/partials/header.php\`
2. \`public/partials/header.php\`
3. Continue searching through parent directories under \`public/\` until the Public Root is reached.

Here, \`public/\` is the highest allowed boundary. No file may be searched for outside it.

If \`header.php\` is not found anywhere, it will be created under the directory of the **Page from which the Function was called**, inside \`partials/header.php\`.

Examples:

- If called from \`public/index.php\`, create \`public/partials/header.php\`.
- If called from \`public/admin/index.php\`, create \`public/admin/partials/header.php\`.
- If called from \`public/admin/users/index.php\`, create \`public/admin/users/partials/header.php\`.

In other words, if the file is not found in a Parent Folder, no file will be created there. The new file will be created in the Calling Page's own Directory.

The newly created \`header.php\` must contain a Default HTML/PHP Template and Direct Access Protection.

## 7.2 Load a Partial from a Specific Directory

Developers may provide a specific Directory if they wish:

\`\`\`php
getHeader('admin/partials');

getFooter('admin/partials');

getSidebar('admin/partials');

getPartial('admin/partials', 'header');

getComponent('admin/components', 'alert');

getContent('admin/content', 'dashboard');
\`\`\`

If an Explicit Directory is provided, the Resolver will search for the requested file only in that Directory. If it is not found, it must report an Error safely; it must not silently fall back to another Directory.

## 7.3 Basic Partial Loader Example

This is a conceptual Implementation. Path Validation and Error Handling must be made more complete in the Final Core.

\`\`\`php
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
\`\`\`

In the example above, \`$type\` and \`$filename\` must also be validated against Allowlisted Values. Symlinks must not be allowed to escape \`public/\`. Failures from \`mkdir()\` and \`file_put_contents()\` must be handled.

## 7.4 getHeader() Example

\`\`\`php
function getHeader(?string $directory = null): void
{
    $file = resolvePartial(
        'partials',
        'header',
        $directory
    );

    require $file;
}
\`\`\`

\`getFooter()\`, \`getSidebar()\`, \`getComponent()\`, and \`getContent()\` may use the same Resolver.

## 7.5 Direct Access Protection for Auto-created Partials

Bootstrap File:

\`\`\`php
<?php

define('APP_BOOTSTRAPPED', true);

// Load Composer
// Load configuration
// Load helpers
// Initialize application
\`\`\`

Auto-created \`header.php\`:

\`\`\`php
<?php

if (!defined('APP_BOOTSTRAPPED')) {
    http_response_code(403);
    exit('Direct access denied.');
}
?>

<header>
    <!-- Header content -->
</header>
\`\`\`

Every PHP File inside \`footer.php\`, \`sidebar.php\`, \`components\`, and \`content\` must have the same type of Guard.

When requested directly from the Browser, the new PHP Request will not have the Constant Defined, so access will be denied.

There will be two layers of Protection: Web Server-level Blocking and PHP-level Guard.

------------------------------------------------------------------------

# 8. Static Asset Serving

\`public/admin/assets/\` is a Public Static Directory.

CSS, JavaScript, and Image Files stored here will be served directly from the Browser.

\`\`\`text
public/admin/assets/
├── css/
│   └── admin.css
├── js/
│   └── admin.js
└── images/
    └── logo.png
\`\`\`

Usage:

\`\`\`php
<link
    rel="stylesheet"
    href="<?= asset('admin/assets/css/admin.css') ?>"
>

<script src="<?= asset('admin/assets/js/admin.js') ?>"></script>

<img
    src="<?= asset('admin/assets/images/logo.png') ?>"
    alt="Logo"
>
\`\`\`

PHP Include or Routing will not be required for Static Assets. The Web Server will serve the files directly.

------------------------------------------------------------------------

# 9. Freedom to Use Composer Autoloading or Manual Require

Composer PSR-4 Autoloading will be used for Controller, Model, Service, and Helper Classes inside \`app/\`.

However, developers may also load files manually using \`require\` or \`require_once\`. Both approaches must work side by side.

## 9.1 Composer Autoload Configuration

\`composer.json\`:

\`\`\`json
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
\`\`\`

Then:

\`\`\`bash
composer dump-autoload
\`\`\`

## 9.2 Using Autoload

Consider the following structure:

\`\`\`text
app/
└── Controllers/
    └── UserController.php
\`\`\`

\`UserController.php\`:

\`\`\`php
<?php

namespace App\\Controllers;

class UserController
{
    public function index(): void
    {
        echo 'User Controller';
    }
}
\`\`\`

\`public/admin/dashboard.php\`:

\`\`\`php
<?php

use App\\Controllers\\UserController;

$controller = new UserController();

$controller->index();
\`\`\`

The Developer will not need to Require \`UserController.php\` separately. Composer Autoloader will load the file when the Class is used.

## 9.3 Using Manual Require

Developers may also load files manually without using Composer Autoload:

\`\`\`php
<?php

require_once BASEDIR . '/app/Controllers/UserController.php';

$controller = new \\App\\Controllers\\UserController();

$controller->index();
\`\`\`

This must also work.

## 9.4 Compatibility Between Autoload and Manual Require

Both approaches must be usable together.

Some rules:

1. Composer PSR-4 Mapping must be correct.
2. Namespace and Class Names must follow PSR-4 Convention.
3. Manual Require must use the correct File Path.
4. \`require_once\` may be used to avoid the risk of loading the same file multiple times.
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

HTML output-এর জন্য Core-এ একটি Global Helper দিতে হবে:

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

- Canonical bootstrap থেকে helper-টি load হবে এবং public page, partial, Controller, Service ও included procedural PHP file থেকে import ছাড়াই ব্যবহার করা যাবে।
- Database value, user input, API response বা অন্য যেকোনো untrusted value HTML text node অথবা quoted HTML attribute-এ output করার সময় e() ব্যবহার করতে হবে।
- ENT_QUOTES | ENT_SUBSTITUTE এবং explicit UTF-8 encoding ব্যবহার করতে হবে।
- null-কে empty string হিসেবে handle করতে হবে।
- PHP-এর native echo বা <?= ... ?> behavior স্বয়ংক্রিয়ভাবে পরিবর্তন করা যাবে না; escaping explicit থাকবে।
- e() HTML text এবং quoted attribute-এর জন্য। এটি JavaScript, CSS, URL বা arbitrary HTML-এর universal sanitizer নয়।
- JavaScript context-এ data পাঠাতে json_encode() এবং appropriate JSON_HEX_TAG, JSON_HEX_AMP, JSON_HEX_APOS, JSON_HEX_QUOT flags বা equivalent safe serializer ব্যবহার করতে হবে।
- URL component-এর জন্য URL encoding এবং scheme/host validation, CSS-এর জন্য allowlist validation এবং user-authored HTML allow করার ক্ষেত্রে dedicated HTML sanitizer ব্যবহার করতে হবে।
- SQL injection protection এবং HTML output escaping আলাদা বিষয়: PDO prepared statements database query সুরক্ষিত করবে, e() HTML rendering সুরক্ষিত করবে।
- Script tag, event-handler attribute, quotes, ampersand, invalid UTF-8, null, integer এবং Unicode text-এর জন্য automated tests থাকতে হবে।

Example:

~~~php
$user = getRow('users', ['id' => 10]);
?>
<h1><?= e($user['name'] ?? '') ?></h1>
<input value="<?= e($user['email'] ?? '') ?>">
~~~

Authentication and Authorization are two different concepts.

\`has_login()\` will only check Login Status. Role or Permission Checks must be performed separately for Admin Pages.

\`\`\`php
if (!has_login()) {
    redirect('/admin/login');
    exit;
}

if (!has_role('admin')) {
    http_response_code(403);
    exit('Access denied.');
}
\`\`\`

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
- Developers may create Controllers and Models if they wish.
- Developers may install the Admin Panel if they wish.
- Developers may build their own Admin Panel if they wish.
- Developers may use the Framework's Authentication if they wish.
- Developers may write their own Authentication System if they wish.
- Developers may use Composer Autoload.
- Developers may use Manual Require whenever needed.

The responsibility of the Framework is to reduce Repetitive Development Work and provide Developers with the tools they need.

**Write PHP. Build Faster. Stay in Control.**
