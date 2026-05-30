<?php
session_start();

spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/src/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

use App\Controllers\FlowerController;
use App\Controllers\AuthController;
use App\Core\Router;
use App\Core\Auth;
use App\Core\Controller;

$router = new Router();
$page = $_GET['page'] ?? 'intro';

$router->add('intro', function() {
    (new Controller())->render('views/intro.php');
});

$router->add('home', function() {
    (new Controller())->render('views/layout/home.php');
});

$router->add('about', function() {
    (new Controller())->render('views/layout/about.php');
});

$router->add('unauthorized', function() {
    (new Controller())->render('views/auth/unauthorized.php');
});

$router->add('login', [AuthController::class, 'loginForm']);
$router->add('loginSubmit', [AuthController::class, 'login']);
$router->add('register', [AuthController::class, 'registerForm']);
$router->add('registerSubmit', [AuthController::class, 'register']);
$router->add('logout', [AuthController::class, 'logout']);

$router->add('flowers', function() {
    Auth::requireLogin();
    (new FlowerController())->index();
});

$router->add('viewFlower', function() {
    Auth::requireLogin();
    (new FlowerController())->view();
});

$router->add('records', function() {
    Auth::requireAdmin();
    (new FlowerController())->records();
});

$router->add('addFlower', function() {
    Auth::requireAdmin();
    (new FlowerController())->addForm();
});

$router->add('insertFlower', function() {
    Auth::requireAdmin();
    (new FlowerController())->insert();
});

$router->add('editFlower', function() {
    Auth::requireAdmin();
    (new FlowerController())->editForm();
});

$router->add('updateFlower', function() {
    Auth::requireAdmin();
    (new FlowerController())->update();
});

$router->add('confirmDelete', function() {
    Auth::requireAdmin();
    (new FlowerController())->confirmDelete();
});

$router->add('deleteFlower', function() {
    Auth::requireAdmin();
    (new FlowerController())->delete();
});

$router->dispatch($page);
?>