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
        $error = $_SESSION['flash_error'] ?? '';
        $success = $_SESSION['flash_success'] ?? '';
        unset($_SESSION['flash_error'], $_SESSION['flash_success']);

        $this->render('views/auth/login.php', [
            'error'   => $error,
            'success' => $success
        ]);
    }

    public function login() {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            $_SESSION['flash_error'] = 'Please fill in all fields.';
            header('Location: index.php?page=login');
            exit;
        }

        $user = $this->userModel->findByUsername($username);

        if (!$user || !password_verify($password, $user->password)) {
            $_SESSION['flash_error'] = 'Invalid username or password.';
            header('Location: index.php?page=login');
            exit;
        }

        $_SESSION['user_id']     = $user->id;
        $_SESSION['user_name']   = $user->username;
        $_SESSION['user_email']  = $user->email;
        $_SESSION['user_role']   = $user->role;
        $_SESSION['user_avatar'] = $user->avatar ?? null;

        if ($user->role === 'admin') {
            header('Location: index.php?page=records');
        } else {
            header('Location: index.php?page=home');
        }
        exit;
    }

    public function registerForm() {
        $error = $_SESSION['flash_error'] ?? '';
        $success = $_SESSION['flash_success'] ?? '';
        unset($_SESSION['flash_error'], $_SESSION['flash_success']);

        $this->render('views/auth/register.php', [
            'error'   => $error,
            'success' => $success
        ]);
    }

    public function register() {
        $username = trim($_POST['username'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';
        $role     = $_POST['role'] ?? 'user';

        if (empty($username) || empty($email) || empty($password) || empty($confirm)) {
            $_SESSION['flash_error'] = 'All fields are required.';
            header('Location: index.php?page=register');
            exit;
        }

        if (strlen($username) < 3 || strlen($username) > 50) {
            $_SESSION['flash_error'] = 'Username must be 3-50 characters.';
            header('Location: index.php?page=register');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['flash_error'] = 'Please enter a valid email address.';
            header('Location: index.php?page=register');
            exit;
        }

        if (strlen($password) < 6) {
            $_SESSION['flash_error'] = 'Password must be at least 6 characters.';
            header('Location: index.php?page=register');
            exit;
        }

        if ($password !== $confirm) {
            $_SESSION['flash_error'] = 'Passwords do not match.';
            header('Location: index.php?page=register');
            exit;
        }

        if ($this->userModel->emailExists($email)) {
            $_SESSION['flash_error'] = 'Email already registered.';
            header('Location: index.php?page=register');
            exit;
        }

        if ($this->userModel->usernameExists($username)) {
            $_SESSION['flash_error'] = 'Username already taken.';
            header('Location: index.php?page=register');
            exit;
        }

        $adminKey = $_POST['admin_key'] ?? '';
        if ($role === 'admin' && $adminKey !== 'OpulenceAdmin2026') {
            $role = 'user'; 
        }

        $created = $this->userModel->create([
            'username' => $username,
            'email'    => $email,
            'password' => $password,
            'role'     => $role,
        ]);

        if ($created) {
            $_SESSION['flash_success'] = 'Account created successfully! Please log in.';
            header('Location: index.php?page=login');
        } else {
            $_SESSION['flash_error'] = 'Registration failed. Please try again.';
            header('Location: index.php?page=register');
        }
        exit;
    }

    public function logout() {
        session_unset();
        session_destroy();
        session_start();
        header('Location: index.php?page=intro');
        exit;
    }
}
?>
