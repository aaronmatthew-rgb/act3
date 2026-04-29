<?php
/**
 * Auth.php / LoginController
 * Handles authentication logic with session management
 * Smart Order Management System
 */
require_once __DIR__ . '/User.php';

class Auth {
    private User $userModel;

    public function __construct() {
        $this->userModel = new User();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Login: validate credentials and create session
     */
    public function login(string $email, string $password): bool {
        $user = $this->userModel->findByEmail($email);
        if ($user && $this->userModel->verifyPassword($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['logged_in'] = true;
            return true;
        }
        return false;
    }

    /**
     * Logout: destroy session
     */
    public function logout(): void {
        session_unset();
        session_destroy();
        header('Location: ../login.php');
        exit();
    }

    /**
     * Check if user is authenticated
     */
    public static function check(): bool {
        if (session_status() === PHP_SESSION_NONE) session_start();
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }

    /**
     * Redirect to login if not authenticated
     */
    public static function requireLogin(string $redirect = '../login.php'): void {
        if (!self::check()) {
            header("Location: $redirect");
            exit();
        }
    }

    /**
     * Get current logged-in user data
     */
    public static function user(): array {
        if (session_status() === PHP_SESSION_NONE) session_start();
        return [
            'id'   => $_SESSION['user_id']   ?? 0,
            'name' => $_SESSION['user_name'] ?? '',
            'role' => $_SESSION['user_role'] ?? '',
        ];
    }

    /**
     * Check if current user is admin
     */
    public static function isAdmin(): bool {
        return self::user()['role'] === 'admin';
    }
}
