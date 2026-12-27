<?php

declare(strict_types=1);

/**
 * About page entry.
 * @file
 * @package TistaPHP
 * @since 0.1.0
 * @directive public-api
 */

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
        <!-- Global helpers and DB::table() are available after bootstrap. -->
    </main>
</body>
</html>
