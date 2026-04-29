<?php
/**
 * Order.php
 * Transaction Class for Order Management
 * Smart Order Management System
 */
require_once __DIR__ . '/Database.php';

class Order {
    private Database $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Get all orders with customer and user info (JOIN - VERY IMPORTANT)
     * Shows: Order ID, Customer Name, Product, Created By
     */
    public function getAll(): array {
        return $this->db->fetchAll("
            SELECT
                o.id          AS order_id,
                c.name        AS customer_name,
                o.product,
                o.quantity,
                o.price,
                o.status,
                o.created_at,
                u.name        AS created_by,
                u.id          AS created_by_id,
                c.id          AS customer_id
            FROM orders o
            JOIN customers c ON o.customer_id = c.id
            JOIN users     u ON o.created_by  = u.id
            ORDER BY o.created_at DESC
        ");
    }

    /**
     * Get single order by ID with JOIN
     */
    public function getById(int $id): ?array {
        return $this->db->fetch("
            SELECT
                o.*,
                c.name  AS customer_name,
                u.name  AS created_by_name
            FROM orders o
            JOIN customers c ON o.customer_id = c.id
            JOIN users     u ON o.created_by  = u.id
            WHERE o.id = ?
        ", [$id]);
    }

    /**
     * Get orders by customer
     */
    public function getByCustomer(int $customerId): array {
        return $this->db->fetchAll("
            SELECT o.*, u.name AS created_by_name
            FROM orders o
            JOIN users u ON o.created_by = u.id
            WHERE o.customer_id = ?
            ORDER BY o.created_at DESC
        ", [$customerId]);
    }

    /**
     * Create new order
     */
    public function create(int $customerId, string $product, int $quantity, float $price, string $status, int $userId): int {
        $this->db->query(
            "INSERT INTO orders (customer_id, product, quantity, price, status, created_by) VALUES (?, ?, ?, ?, ?, ?)",
            [$customerId, $product, $quantity, $price, $status, $userId]
        );
        return (int) $this->db->lastInsertId();
    }

    /**
     * Update order
     */
    public function update(int $id, int $customerId, string $product, int $quantity, float $price, string $status): bool {
        try {
            $this->db->query(
                "UPDATE orders SET customer_id = ?, product = ?, quantity = ?, price = ?, status = ? WHERE id = ?",
                [$customerId, $product, $quantity, $price, $status, $id]
            );
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Delete order
     */
    public function delete(int $id): bool {
        try {
            $this->db->query("DELETE FROM orders WHERE id = ?", [$id]);
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Count total orders
     */
    public function count(): int {
        $row = $this->db->fetch("SELECT COUNT(*) AS total FROM orders");
        return (int) $row['total'];
    }

    /**
     * Get total revenue
     */
    public function totalRevenue(): float {
        $row = $this->db->fetch("SELECT SUM(price * quantity) AS total FROM orders WHERE status != 'cancelled'");
        return (float) ($row['total'] ?? 0);
    }

    /**
     * Count orders by status
     */
    public function countByStatus(string $status): int {
        $row = $this->db->fetch("SELECT COUNT(*) AS total FROM orders WHERE status = ?", [$status]);
        return (int) $row['total'];
    }
}
