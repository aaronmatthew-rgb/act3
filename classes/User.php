<?php
/**
 * User.php
 * OOP User Class
 * Smart Order Management System
 */
require_once __DIR__ . '/Database.php';

class User {
    private Database $db;
    public int    $id;
    public string $name;
    public string $email;
    public string $role;
    public string $created_at;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Find user by email
     */
    public function findByEmail(string $email): ?array {
        return $this->db->fetch(
            "SELECT * FROM users WHERE email = ?",
            [$email]
        );
    }

    /**
     * Find user by ID
     */
    public function findById(int $id): ?array {
        return $this->db->fetch(
            "SELECT id, name, email, role, created_at FROM users WHERE id = ?",
            [$id]
        );
    }

    /**
     * Get all users
     */
    public function getAll(): array {
        return $this->db->fetchAll(
            "SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC"
        );
    }

    /**
     * Create a new user
     */
    public function create(string $name, string $email, string $password, string $role = 'staff'): bool {
        $hashed = password_hash($password, PASSWORD_BCRYPT);
        try {
            $this->db->query(
                "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)",
                [$name, $email, $hashed, $role]
            );
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Update user
     */
    public function update(int $id, string $name, string $email, string $role): bool {
        try {
            $this->db->query(
                "UPDATE users SET name = ?, email = ?, role = ? WHERE id = ?",
                [$name, $email, $role, $id]
            );
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Delete user
     */
    public function delete(int $id): bool {
        try {
            $this->db->query("DELETE FROM users WHERE id = ?", [$id]);
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Verify password
     */
    public function verifyPassword(string $plain, string $hashed): bool {
        return password_verify($plain, $hashed);
    }
}
