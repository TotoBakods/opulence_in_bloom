<?php
namespace App\Core;

class Controller {
    /**
     * Render a view with optional data, wrapping it in header and footer.
     *
     * @param string $viewPath Path to the view file (e.g., 'views/intro.php')
     * @param array $data Data to extract into the view's scope
     * @param bool $includeLayout Whether to include header and footer
     */
    public function render(string $viewPath, array $data = [], bool $includeLayout = true) {
        // Extract data to make variables available to the included views
        extract($data);
        
        if ($includeLayout) {
            include 'views/layout/header.php';
        }
        
        include $viewPath;
        
        if ($includeLayout) {
            include 'views/layout/footer.php';
        }
    }
}
?>
