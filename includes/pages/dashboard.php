<?php
/**
 * dashboard.php
 * Main Dashboard - Protected Page
 * Smart Order Management System
 */
$pageTitle = 'Dashboard';
require_once '../includes/header.php';
require_once '../classes/Customer.php';
require_once '../classes/Order.php';
require_once '../classes/User.php';

$customerModel = new Customer();
$orderModel    = new Order();
$userModel     = new User();

$totalCustomers  = $customerModel->count();
$totalOrders     = $orderModel->count();
$totalRevenue    = $orderModel->totalRevenue();
$pendingOrders   = $orderModel->countByStatus('pending');
$recentOrders    = array_slice($orderModel->getAll(), 0, 5);
?>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card blue">
            <div class="stat-icon blue"><i class="bi bi-people-fill"></i></div>
            <div class="stat-value"><?= $totalCustomers ?></div>
            <div class="stat-label">Total Customers</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card green">
            <div class="stat-icon green"><i class="bi bi-cart-fill"></i></div>
            <div class="stat-value"><?= $totalOrders ?></div>
            <div class="stat-label">Total Orders</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card yellow">
            <div class="stat-icon yellow"><i class="bi bi-clock-fill"></i></div>
            <div class="stat-value"><?= $pendingOrders ?></div>
            <div class="stat-label">Pending Orders</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card red">
            <div class="stat-icon red"><i class="bi bi-currency-dollar"></i></div>
            <div class="stat-value">₱<?= number_format($totalRevenue, 0) ?></div>
            <div class="stat-label">Total Revenue</div>
        </div>
    </div>
</div>

<!-- Recent Orders Table -->
<div class="card-custom">
    <div class="card-header-custom">
        <span class="card-title"><i class="bi bi-lightning-fill" style="color:var(--accent)"></i> Recent Orders</span>
        <a href="orders.php" class="btn-accent"><i class="bi bi-arrow-right"></i> View All</a>
    </div>
    <div style="overflow-x:auto">
        <table class="table-dark-custom">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer Name</th>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Created By</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentOrders)): ?>
                <tr><td colspan="8" style="text-align:center;color:var(--muted);padding:30px">No orders yet.</td></tr>
                <?php else: ?>
                <?php foreach ($recentOrders as $order): ?>
                <tr>
                    <td><span style="font-family:'Syne',sans-serif;font-weight:700;color:var(--accent)">#<?= $order['order_id'] ?></span></td>
                    <td><?= htmlspecialchars($order['customer_name']) ?></td>
                    <td><?= htmlspecialchars($order['product']) ?></td>
                    <td><?= $order['quantity'] ?></td>
                    <td>₱<?= number_format($order['price'], 2) ?></td>
                    <td><span class="badge-status badge-<?= $order['status'] ?>"><?= $order['status'] ?></span></td>
                    <td><span style="color:var(--accent2)"><?= htmlspecialchars($order['created_by']) ?></span></td>
                    <td style="color:var(--muted);font-size:.8rem"><?= date('M j, Y', strtotime($order['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
