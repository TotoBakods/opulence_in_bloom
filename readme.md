# Opulence in Bloom - Project Structure

This document outlines the file structure, provides a brief description, and includes a code snippet (the first 15 lines) for each PHP, JS, and CSS file in the `opulence_in_bloom` project.

## Directory Structure

```text
opulence_in_bloom/
├── index.php
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── script.js
├── src/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   └── FlowerController.php
│   ├── Core/
│   │   ├── Auth.php
│   │   ├── Controller.php
│   │   ├── Database.php
│   │   └── Router.php
│   └── Models/
│       ├── FlowerModel.php
│       └── UserModel.php
└── views/
    ├── auth/
    │   ├── login.php
    │   └── register.php
    ├── flowers/
    │   ├── add.php
    │   ├── delete.php
    │   ├── edit.php
    │   ├── records.php
    │   └── view.php
    ├── layout/
    │   ├── about.php
    │   ├── flowers.php
    │   ├── footer.php
    │   ├── header.php
    │   └── home.php
    └── intro.php
```

## File Details

### assets\css\style.css
**Description:** The main stylesheet for the application, containing global and component-specific CSS rules for the UI.

**Snippet:**
```css
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;0,800;0,900;1,400;1,600&family=Inter:wght@300;400;500;600;700;800&family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400;1,500&display=swap');

:root {
    --color-primary:          #b91c1c;
    --color-primary-light:    #dc2626;
    --color-primary-lighter:  #ef4444;
    --color-primary-dark:     #7f1d1d;
    --color-primary-deeper:   #450a0a;
    --color-primary-rose:     #e11d48;
    --color-primary-blush:    #fda4af;

    --color-accent:           #c9a94e;
    --color-accent-light:     #e8c872;
    --color-accent-dark:      #a68a2a;
    --color-accent-pale:      #fef3c7;

```

---

### assets\js\script.js
**Description:** The main client-side JavaScript file, handling interactive frontend behaviors and dynamic content updates.

**Snippet:**
```js
(function () {
    'use strict';

    const state = {
        searchInput: null,
        searchResults: null,
        flowerCards: [],
        fullscreenModal: null,
        modalImage: null,
        modalClose: null,
        modalDescription: null,
        modalOverlay: null
    };

    function ensureModalExists() {

```

---

### index.php
**Description:** The main entry point of the application. It initializes the core components, loads the router, and dispatches incoming HTTP requests to the appropriate controllers.

**Snippet:**
```php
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

```

---

### src\Controllers\AuthController.php
**Description:** Handles authentication workflows such as user registration, login, and logout processes.

**Snippet:**
```php
<?php
namespace App\Controllers;

use App\Models\UserModel;
use App\Core\Auth;
use App\Core\Controller;

class AuthController extends Controller {
    private $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    public function loginForm() {

```

---

### src\Controllers\FlowerController.php
**Description:** Manages the business logic and flow for flower-related operations (listing, creating, editing, and deleting records).

**Snippet:**
```php
<?php
namespace App\Controllers;

use App\Models\FlowerModel;
use App\Core\Auth;
use App\Core\Controller;

class FlowerController extends Controller {
    private $model;

    public function __construct() {
        $this->model = new FlowerModel();
    }

    public function index() {

```

---

### src\Core\Auth.php
**Description:** Core utility or helper class managing user session state, password hashing, and authentication verification.

**Snippet:**
```php
<?php
namespace App\Core;

class Auth {

    public static function isLoggedIn(): bool {
        return isset($_SESSION['user_id']);
    }


    public static function isAdmin(): bool {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
    }

    public static function user(): ?object {

```

---

### src\Core\Controller.php
**Description:** The base controller class that other controllers extend. It typically provides common methods like loading views and models.

**Snippet:**
```php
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
        

```

---

### src\Core\Database.php
**Description:** Manages the database connection (usually via PDO) and provides methods for executing queries securely.

**Snippet:**
```php
<?php
namespace App\Core;

use PDO;
use PDOException;

class Database {
    private static $host = 'localhost';
    private static $db   = 'flower_gallery';
    private static $user = 'root';
    private static $pass = '';
    private static $pdo  = null;

    public static function connect() {
        if (self::$pdo === null) {

```

---

### src\Core\Router.php
**Description:** Maps incoming URLs/routes to specific Controller methods, enabling clean URLs and structured navigation.

**Snippet:**
```php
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

```

---

### src\Models\FlowerModel.php
**Description:** Handles data interactions specific to flowers (e.g., fetching flower details from the database, inserting new flower records).

**Snippet:**
```php
<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class FlowerModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::connect();
    }

    public function getAll(): array {
        $stmt = $this->pdo->query("SELECT * FROM flowers ORDER BY created_at DESC");

```

---

### src\Models\UserModel.php
**Description:** Handles data interactions specific to users (e.g., verifying user credentials, creating new user accounts in the database).

**Snippet:**
```php
<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class UserModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::connect();
    }

    public function findByEmail(string $email): ?object {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");

```

---

### views\auth\login.php
**Description:** The user interface form for logging into the application.

**Snippet:**
```php
    <main role="main">
        <section class="form-section">
            <div class="form-container auth-container">
                <div class="form-header">
                    <div class="form-icon"><iconify-icon icon="fa6-solid:right-to-bracket"></iconify-icon></div>
                    <h2>Welcome Back</h2>
                    <p class="form-subtitle">Sign in to your account</p>
                </div>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-error">
                        <iconify-icon icon="fa6-solid:circle-exclamation"></iconify-icon> <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>
                <?php if (!empty($success)): ?>

```

---

### views\auth\register.php
**Description:** The user interface form for creating a new account.

**Snippet:**
```php
    <main role="main">
        <section class="form-section">
            <div class="form-container auth-container">
                <div class="form-header">
                    <div class="form-icon"><iconify-icon icon="fa6-solid:user-plus"></iconify-icon></div>
                    <h2>Create Account</h2>
                    <p class="form-subtitle">Join our rare flowers community</p>
                </div>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-error">
                        <iconify-icon icon="fa6-solid:circle-exclamation"></iconify-icon> <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>
                <?php if (!empty($success)): ?>

```

---

### views\flowers\add.php
**Description:** The form UI for adding a new flower record to the database.

**Snippet:**
```php
    <main role="main">
        <section class="form-section">
            <div class="form-container">
                <div class="form-header">
                    <div class="form-icon"><iconify-icon icon="fa6-solid:circle-plus"></iconify-icon></div>
                    <h2>Add New Flower</h2>
                    <p class="form-subtitle">Add a rare bloom to the collection</p>
                </div>

                <?php if (!empty($success)): ?>
                    <div class="alert alert-success"><iconify-icon icon="fa6-solid:circle-check"></iconify-icon> <?= htmlspecialchars($success) ?></div>
                <?php endif; ?>
                <?php if (!empty($error)): ?>
                    <div class="alert alert-error"><iconify-icon icon="fa6-solid:circle-exclamation"></iconify-icon> <?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

```

---

### views\flowers\delete.php
**Description:** The confirmation or handler UI for deleting a flower record.

**Snippet:**
```php
    <main role="main">
        <section class="form-section">
            <div class="form-container">
                <div class="delete-confirm">
                    <div class="delete-icon">
                        <iconify-icon icon="fa6-solid:triangle-exclamation"></iconify-icon>
                    </div>

                    <h2>Confirm Delete</h2>

                    <div class="delete-preview">
                        <img src="<?php echo htmlspecialchars($flower->image); ?>"
                            alt="<?php echo htmlspecialchars($flower->alt); ?>"
                            class="preview-img">
                    </div>

```

---

### views\flowers\edit.php
**Description:** The form UI for modifying an existing flower record.

**Snippet:**
```php
    <main role="main">
        <section class="form-section">
            <div class="form-container">
                <div class="form-header">
                    <div class="form-icon"><iconify-icon icon="fa6-solid:pen-to-square"></iconify-icon></div>
                    <h2>Edit Flower</h2>
                    <p class="form-subtitle">Update "<?= htmlspecialchars($flower->name) ?>"</p>
                </div>

                <?php if (!empty($success)): ?>
                    <div class="alert alert-success"><iconify-icon icon="fa6-solid:circle-check"></iconify-icon> <?= htmlspecialchars($success) ?></div>
                <?php endif; ?>
                <?php if (!empty($error)): ?>
                    <div class="alert alert-error"><iconify-icon icon="fa6-solid:circle-exclamation"></iconify-icon> <?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

```

---

### views\flowers\records.php
**Description:** A tabular or grid UI displaying a list or catalog of multiple flower records.

**Snippet:**
```php
    <main role="main">
        <section class="records-section">
            <div class="records-header">
                <div class="records-title">
                    <div class="records-welcome">
                        <iconify-icon icon="fa6-solid:user-shield"></iconify-icon>
                        Welcome back, <?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?>
                    </div>
                    <h2><iconify-icon icon="fa6-solid:database"></iconify-icon> Flower Records</h2>
                    <p>Manage all flower catalog entries — add, edit, or remove records below.</p>
                </div>
                <div class="records-actions-top">
                    <span class="record-count">
                        <iconify-icon icon="fa6-solid:list"></iconify-icon> <?= count($flowers) ?> Total Records
                    </span>

```

---

### views\flowers\view.php
**Description:** The detailed view for a single, specific flower record.

**Snippet:**
```php
<style>.main-footer { display: none !important; }</style>
<main role="main"></main>

<main role="main">
        <section class="form-section">
            <div class="form-container view-container">
                <div class="view-header">
                    <?php if (\App\Core\Auth::isAdmin()): ?>
                        <a href="index.php?page=records" class="btn-back">
                            <iconify-icon icon="fa6-solid:arrow-left"></iconify-icon> Back to Records
                        </a>
                    <?php else: ?>
                        <a href="index.php?page=flowers" class="btn-back">
                            <iconify-icon icon="fa6-solid:arrow-left"></iconify-icon> Back to Collection
                        </a>

```

---

### views\intro.php
**Description:** An introductory page, possibly a splash screen or welcome component displayed before or upon first navigating to the site.

**Snippet:**
```php
    <!-- Floral Background -->
    <div class="floral-bg floral-bg--intro">
        <div class="floral-bg__image"></div>
        <div class="floral-bg__overlay"></div>
        <div class="floral-bg__vignette"></div>
        <div class="floral-bg__grain"></div>
        <div class="floral-bg__petals">
            <div class="petal"></div>
            <div class="petal"></div>
            <div class="petal"></div>
            <div class="petal"></div>
            <div class="petal"></div>
            <div class="petal"></div>
            <div class="petal"></div>
            <div class="petal"></div>

```

---

### views\layout\about.php
**Description:** The layout/content for the "About Us" page detailing the store or project information.

**Snippet:**
```php
<div class="floral-bg floral-bg--about">
    <div class="floral-bg__image"></div>
    <div class="floral-bg__overlay"></div>
    <div class="floral-bg__vignette"></div>
    <div class="floral-bg__grain"></div>
    <div class="floral-bg__petals">
        <div class="petal"></div>
        <div class="petal"></div>
        <div class="petal"></div>
        <div class="petal"></div>
        <div class="petal"></div>
        <div class="petal"></div>
        <div class="petal"></div>
        <div class="petal"></div>
    </div>

```

---

### views\layout\flowers.php
**Description:** A potential layout wrapper specifically for displaying flower collections or related pages.

**Snippet:**
```php
    <div class="floral-bg floral-bg--flowers">
    <div class="floral-bg__image"></div>
    <div class="floral-bg__overlay"></div>
    <div class="floral-bg__vignette"></div>
    <div class="floral-bg__grain"></div>
    <div class="floral-bg__petals">
        <div class="petal"></div>
        <div class="petal"></div>
        <div class="petal"></div>
        <div class="petal"></div>
        <div class="petal"></div>
        <div class="petal"></div>
        <div class="petal"></div>
        <div class="petal"></div>
    </div>

```

---

### views\layout\footer.php
**Description:** The common footer template included at the bottom of pages (contains closing tags and footer content).

**Snippet:**
```php
<footer class="main-footer">
    <div class="footer-content">
        <p>&copy; <?= date('Y') ?> Opulence in Bloom. All rights reserved.</p>
        <p class="footer-sub">Preserving the world's rarest flowers</p>
    </div>
</footer>

<script>
document.getElementById('navToggle')?.addEventListener('click', function() {
    document.querySelector('.nav-links').classList.toggle('nav-open');
});

document.querySelectorAll('.expand-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const card = this.closest('.flower-card');

```

---

### views\layout\header.php
**Description:** The common header template included at the top of pages (often contains the `<head>` tags and main navigation menu).

**Snippet:**
```php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Opulence in Bloom — Discover Nature's Rarest Treasures</title>
    <script src="https://code.iconify.design/iconify-icon/2.1.0/iconify-icon.min.js"></script>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="main-header">
    <nav class="navbar">
        <a href="<?= \App\Core\Auth::isLoggedIn() ? 'index.php?page=home' : 'index.php' ?>" class="nav-brand">
            <iconify-icon icon="fa6-solid:seedling"></iconify-icon> Opulence In Bloom

```

---

### views\layout\home.php
**Description:** The main homepage or landing page layout of the application.

**Snippet:**
```php
<div class="floral-bg floral-bg--home">
    <div class="floral-bg__image"></div>
    <div class="floral-bg__overlay"></div>
    <div class="floral-bg__vignette"></div>
    <div class="floral-bg__grain"></div>
    <div class="floral-bg__petals">
        <div class="petal"></div>
        <div class="petal"></div>
        <div class="petal"></div>
        <div class="petal"></div>
        <div class="petal"></div>
        <div class="petal"></div>
        <div class="petal"></div>
        <div class="petal"></div>
    </div>

```

---
