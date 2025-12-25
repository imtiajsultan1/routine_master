<?php

declare(strict_types=1);

session_start();

$config = require __DIR__ . '/../config/db.php';

$dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', $config['host'], $config['db'], $config['charset']);

try {
    $pdo = new PDO($dsn, $config['user'], $config['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo 'Database connection failed.';
    exit;
}

$GLOBALS['pdo'] = $pdo;

require __DIR__ . '/../app/helpers.php';

spl_autoload_register(function (string $class): void {
    $paths = [
        __DIR__ . '/../app/controllers/' . $class . '.php',
        __DIR__ . '/../app/models/' . $class . '.php',
    ];
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require $path;
            return;
        }
    }
});

$routes = require __DIR__ . '/../routes/web.php';

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
if ($base && strpos($path, $base) === 0) {
    $path = substr($path, strlen($base));
}
if ($path === '') {
    $path = '/';
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

foreach ($routes as $route) {
    [$routeMethod, $routePath, $handler] = $route;
    if ($routeMethod === $method && $routePath === $path) {
        [$controllerName, $action] = explode('@', $handler);
        if (!class_exists($controllerName)) {
            http_response_code(500);
            echo 'Controller not found.';
            exit;
        }
        $controller = new $controllerName();
        if (!method_exists($controller, $action)) {
            http_response_code(500);
            echo 'Action not found.';
            exit;
        }
        $controller->$action();
        exit;
    }
}

http_response_code(404);
echo 'Page not found.';

