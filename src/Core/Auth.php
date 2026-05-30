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
        if (!self::isLoggedIn()) return null;
        return (object)[
            'id'       => $_SESSION['user_id'],
            'username' => $_SESSION['user_name'],
            'email'    => $_SESSION['user_email'],
            'role'     => $_SESSION['user_role'],
            'avatar'   => $_SESSION['user_avatar'] ?? 'uploads/default-avatar.png',
        ];
    }

    public static function requireLogin() {
        if (!self::isLoggedIn()) {
            $_SESSION['flash_error'] = 'Please log in to access that page.';
            header('Location: index.php?page=login');
            exit;
        }
    }

    public static function requireAdmin() {
        self::requireLogin();
        if (!self::isAdmin()) {
            header('Location: index.php?page=unauthorized');
            exit;
        }
    }
}
?>
