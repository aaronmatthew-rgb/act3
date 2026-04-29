<?php
/**
 * reports.php
 * Reports Page - Displays JOIN query results
 * Shows: Order ID | Customer Name | Product | Created By
 * Smart Order Management System
 */
$pageTitle = 'Reports';
require_once '../includes/header.php';
require_once '../classes/Order.php';
require_once '../classes/Database.php';

$orderModel = new Order();
$db         = Database::getInstance();

// Main JOIN report (as per assignment requirements)
$joinReport = $db->fetchAll("
    SELECT
        o.id          AS `Order ID`,
        c.name        AS `Customer Name`,
        o.product     AS `Product`,
        o.quantity    AS `Quantity`,
        o.price       AS `Unit Price`,
        (o.quantity * o.price) AS `Total`,
        o.status      AS `Status`,
        u.name        AS `Created By`,
        u.role        AS `Staff Role`,
        o.created_at  AS `Date`
    FROM orders o
    JOIN customers c ON o.customer_id = c.id
    JOIN users     u ON o.created_by  = u.id
    ORDER BY o.created_at DESC
");

// Revenue per customer JOIN
$customerRevenue = $db->fetchAll("
    SELECT
        c.name                          AS customer,
        COUNT(o.id)                     AS total_orders,
        SUM(o.quantity * o.price)       AS total_spent
    FROM customers c
    LEFT JOIN orders o ON o.customer_id = c.id
    GROUP BY c.id, c.name
    ORDER BY total_spent DESC
");

// Orders per staff JOIN
$staffOrders = $db->fetchAll("
    SELECT
        u.name                AS staff_name,
        u.role,
        COUNT(o.id)           AS orders_handled
    FROM users u
    LEFT JOIN orders o ON o.created_by = u.id
    GROUP BY u.id, u.name, u.role
    ORDER BY orders_handled DESC
");
?>

<!-- Main JOIN Table (Assignment requirement) -->
<div class="card-custom mb-4">
    <div class="card-header-custom">
        <span class="card-title">
            <i class="bi bi-table" style="color:var(--accent)"></i>
            Transaction Report <span style="color:var(--muted);font-size:.75rem;font-weight:400">(JOIN: orders + customers + users)</span>
        </span>
    </div>
    <div style="overflow-x:auto">
        <table class="table-dark-custom">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer Name</th>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Unit Price</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Created By</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($joinReport)): ?>
                <tr><td colspan="9" style="text-align:center;color:var(--muted);padding:30px">No data found.</td></tr>
                <?php else: ?>
                <?php foreach ($joinReport as $row): ?>
                <tr>
                    <td><span style="font-family:'Syne',sans-serif;font-weight:700;color:var(--accent)">#<?= $row['Order ID'] ?></span></td>
                    <td style="font-weight:600"><?= htmlspecialchars($row['Customer Name']) ?></td>
                    <td><?= htmlspecialchars($row['Product']) ?></td>
                    <td><?= $row['Quantity'] ?></td>
                    <td>₱<?= number_format($row['Unit Price'], 2) ?></td>
                    <td style="font-weight:600;color:var(--accent2)">₱<?= number_format($row['Total'], 2) ?></td>
                    <td><span class="badge-status badge-<?= $row['Status'] ?>"><?= $row['Status'] ?></span></td>
                    <td><span style="color:var(--accent2)"><?= htmlspecialchars($row['Created By']) ?></span></td>
                    <td style="color:var(--muted);font-size:.8rem"><?= date('M j, Y', strtotime($row['Date'])) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="row g-4">
    <!-- Revenue per Customer -->
    <div class="col-md-6">
        <div class="card-custom">
            <div class="card-header-custom">
                <span class="card-title"><i class="bi bi-people-fill" style="color:var(--accent2)"></i> Revenue per Customer</span>
            </div>
            <div style="overflow-x:auto">
                <table class="table-dark-custom">
                    <thead>
                        <tr><th>Customer</th><th>Orders</th><th>Total Spent</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($customerRevenue as $row): ?>
                        <tr>
                            <td style="font-weight:600"><?= htmlspecialchars($row['customer']) ?></td>
                            <td><?= $row['total_orders'] ?></td>
                            <td style="color:var(--accent2);font-weight:600">₱<?= number_format($row['total_spent'] ?? 0, 2) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Orders per Staff -->
    <div class="col-md-6">
        <div class="card-custom">
            <div class="card-header-custom">
                <span class="card-title"><i class="bi bi-person-badge-fill" style="color:var(--accent)"></i> Orders per Staff</span>
            </div>
            <div style="overflow-x:auto">
                <table class="table-dark-custom">
                    <thead>
                        <tr><th>Staff</th><th>Role</th><th>Orders Handled</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($staffOrders as $row): ?>
                        <tr>
                            <td style="font-weight:600"><?= htmlspecialchars($row['staff_name']) ?></td>
                            <td><span class="badge-status badge-<?= $row['role'] ?>"><?= $row['role'] ?></span></td>
                            <td style="color:var(--accent);font-weight:700"><?= $row['orders_handled'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
