<?php
$request = $_SERVER['REQUEST_URI'];
$request = strtok($request, '?'); // remove query string

// Remove base folder
$base = '/Php-internship';
if (strpos($request, $base) === 0) {
    $request = substr($request, strlen($base));
}

$request = rtrim($request, '/'); // remove trailing slash
if ($request === '') $request = '/';

switch ($request) {
    case '/':
        require __DIR__ . '/views/home.php';
        break;

    case '/views/users':
        require __DIR__ . '/views/users.php';
        break;

    case '/views/recipes':
        require __DIR__ . '/views/recipes.php';
        break;

    default:
        http_response_code(404);
        echo "404 Page Not Found";
}
