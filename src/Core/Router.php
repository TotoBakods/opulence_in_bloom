<?php
namespace App\Core;

class Router {
    private array $routes = [];

    public function add(string $route, callable|array $action) {
        $this->routes[$route] = $action;
    }

    public function dispatch(string $uri) {
        if (array_key_exists($uri, $this->routes)) {
            $action = $this->routes[$uri];
            if (is_array($action)) {
                $controller = new $action[0]();
                $method = $action[1];
                return $controller->$method();
            }
            return call_user_func($action);
        }

        // 404
        include 'views/layout/header.php';
        echo '<main><section class="form-section"><div class="form-container"><h2>404 - Page Not Found</h2><p><a href="index.php">Go Home</a></p></div></section></main>';
        include 'views/layout/footer.php';
    }
}
?>
