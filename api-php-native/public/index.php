<?php
require_once __DIR__ . '/../src/Router.php';
require_once __DIR__ . '/../src/Controllers/UserController.php';

use Src\Router;
use Src\Controllers\UserController;

header('Content-Type: application/json');

$router = new Router();
$userController = new UserController();

// Route default
$router->add('GET', '/', function() {
    echo json_encode([
        'success' => true,
        'message' => 'API aktif! Gunakan endpoint /users atau /users/{id}'
    ]);
});

// Routes CRUD
$router->add('GET', '/users', [$userController, 'index']);
$router->add('GET', '/users/(\d+)', function($matches) use ($userController) {
    $userController->show($matches[1]);
});
$router->add('POST', '/users', [$userController, 'store']);
$router->add('PUT', '/users/(\d+)', function($matches) use ($userController) {
    $userController->update($matches[1]);
});
$router->add('DELETE', '/users/(\d+)', function($matches) use ($userController) {
    $userController->destroy($matches[1]);
});

// Ambil method dan URI
$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Hapus prefix (ganti sesuai folder project kamu)
$basePath = '/api-php-native2/public';
$uri = preg_replace("#^{$basePath}#", '', $uri);

// Kalau kosong, set ke root
if ($uri === '' || $uri === false) {
    $uri = '/';
}

// Jalankan router
$router->dispatch($method, $uri);