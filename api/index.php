<?php
// Vercel PHP single-entrypoint router (routes all .php requests without hitting Hobby 12-function limit)
$rootDir = realpath(__DIR__ . '/..');
$route = (string)($_GET['__route'] ?? '');
unset($_GET['__route']);

$route = ltrim(str_replace('\\', '/', $route), '/');
if ($route === '' || $route === 'api/index.php') {
    $route = 'index.php';
}

if (substr($route, -4) !== '.php') {
    $route = rtrim($route, '/') . '/index.php';
}

$target = realpath($rootDir . '/' . $route);

if (
    $target === false ||
    strpos($target, $rootDir . DIRECTORY_SEPARATOR) !== 0 ||
    !is_file($target) ||
    substr($target, -4) !== '.php'
) {
    http_response_code(404);
    echo '404 Not Found';
    exit;
}

$_SERVER['SCRIPT_NAME'] = '/' . $route;
$_SERVER['PHP_SELF'] = '/' . $route;
$_SERVER['SCRIPT_FILENAME'] = $target;

chdir(dirname($target));
require $target;
