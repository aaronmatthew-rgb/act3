<?php
/**
 * Customer.php
 * Entity Class for Customer Management
 * Smart Order Management System
 */
require_once __DIR__ . '/Database.php';

class Customer {
    private Database $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Get all customers with creator info (JOIN)
     */
    public function getAll(): array {
        return $this->db->fetchAll("
            SELECT c.*, u.name AS created_by_name
            FROM customers c
            JOIN users u ON c.created_by = u.id
            ORDER BY c.created_at DESC
        ");
    }

    /**
     * Get single customer by ID
     */
    public function getById(int $id): ?array {
        return $this->db->fetch("
            SELECT c.*, u.name AS created_by_name
            FROM customers c
            JOIN users u ON c.created_by = u.id
            WHERE c.id = ?
        ", [$id]);
    }

    /**
     * Create new customer
     */
    public function create(string $name, string $email, string $phone, string $address, int $userId): int {
        $this->db->query(
            "INSERT INTO customers (name, email, phone, address, created_by) VALUES (?, ?, ?, ?, ?)",
            [$name, $email, $phone, $address, $userId]
        );
        return (int) $this->db->lastInsertId();
    }

    /**
     * Update existing customer
     */
    public function update(int $id, string $name, string $email, string $phone, string $address): bool {
        try {
            $this->db->query(
                "UPDATE customers SET name = ?, email = ?, phone = ?, address = ? WHERE id = ?",
                [$name, $email, $phone, $address, $id]
            );
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Delete customer
     */
    public function delete(int $id): bool {
        try {
            $this->db->query("DELETE FROM customers WHERE id = ?", [$id]);
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Count total customers
     */
    public function count(): int {
        $row = $this->db->fetch("SELECT COUNT(*) AS total FROM customers");
        return (int) $row['total'];
    }
}
