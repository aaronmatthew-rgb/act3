<?php
/**
 * orders.php
 * Transaction Management Page - Full CRUD for Orders
 * Smart Order Management System
 */
$pageTitle = 'Orders';
require_once '../includes/header.php';
require_once '../classes/Order.php';
require_once '../classes/Customer.php';

$orderModel    = new Order();
$customerModel = new Customer();
$currentUser   = Auth::user();
$success = $error = '';

// ── CREATE ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create') {
    $customerId = (int)($_POST['customer_id'] ?? 0);
    $product    = trim($_POST['product'] ?? '');
    $quantity   = (int)($_POST['quantity'] ?? 1);
    $price      = (float)($_POST['price'] ?? 0);
    $status     = $_POST['status'] ?? 'pending';
    if (!$customerId || empty($product) || $price <= 0) {
        $error = 'Please fill in all required fields.';
    } else {
        $orderModel->create($customerId, $product, $quantity, $price, $status, $currentUser['id']);
        $success = 'Order created successfully!';
    }
}

// ── UPDATE ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update') {
    $id         = (int)($_POST['id'] ?? 0);
    $customerId = (int)($_POST['customer_id'] ?? 0);
    $product    = trim($_POST['product'] ?? '');
    $quantity   = (int)($_POST['quantity'] ?? 1);
    $price      = (float)($_POST['price'] ?? 0);
    $status     = $_POST['status'] ?? 'pending';
    if ($id && $customerId && !empty($product)) {
        $orderModel->update($id, $customerId, $product, $quantity, $price, $status)
            ? $success = 'Order updated!'
            : $error   = 'Update failed.';
    }
}

// ── DELETE ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id) {
        $orderModel->delete($id)
            ? $success = 'Order deleted.'
            : $error   = 'Delete failed.';
    }
}

$orders    = $orderModel->getAll();
$customers = $customerModel->getAll();
$editOrder = null;
if (isset($_GET['edit'])) {
    $editOrder = $orderModel->getById((int)$_GET['edit']);
}

$statuses = ['pending','processing','completed','cancelled'];
?>

<?php if ($success): ?><div class="alert-custom alert-success"><i class="bi bi-check-circle-fill"></i> <?= htmlspecialchars($success) ?></div><?php endif; ?>
<?php if ($error):   ?><div class="alert-custom alert-error"><i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="row g-4">
    <!-- Form -->
    <div class="col-lg-4">
        <div class="card-custom">
            <div class="card-header-custom">
                <span class="card-title">
                    <?= $editOrder ? '<i class="bi bi-pencil-fill" style="color:var(--accent)"></i> Edit Order' : '<i class="bi bi-cart-plus-fill" style="color:var(--accent2)"></i> New Order' ?>
                </span>
            </div>
            <div class="card-body-custom">
                <form method="POST" action="">
                    <input type="hidden" name="action" value="<?= $editOrder ? 'update' : 'create' ?>">
                    <?php if ($editOrder): ?>
                    <input type="hidden" name="id" value="<?= $editOrder['id'] ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label-custom">Customer *</label>
                        <select name="customer_id" class="form-control-custom" required>
                            <option value="">— Select Customer —</option>
                            <?php foreach ($customers as $c): ?>
                            <option value="<?= $c['id'] ?>"
                                <?= (isset($editOrder) && $editOrder['customer_id'] == $c['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom">Product *</label>
                        <input type="text" name="product" class="form-control-custom"
                               value="<?= htmlspecialchars($editOrder['product'] ?? '') ?>" required placeholder="e.g. Laptop Stand">
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label-custom">Quantity *</label>
                            <input type="number" name="quantity" class="form-control-custom" min="1"
                                   value="<?= $editOrder['quantity'] ?? 1 ?>" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label-custom">Price (₱) *</label>
                            <input type="number" name="price" class="form-control-custom" min="0" step="0.01"
                                   value="<?= $editOrder['price'] ?? '' ?>" required placeholder="0.00">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom">Status</label>
                        <select name="status" class="form-control-custom">
                            <?php foreach ($statuses as $s): ?>
                            <option value="<?= $s ?>" <?= (($editOrder['status'] ?? 'pending') === $s) ? 'selected' : '' ?>>
                                <?= ucfirst($s) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div style="display:flex;gap:8px">
                        <button type="submit" class="btn-accent" style="flex:1;justify-content:center">
                            <i class="bi bi-<?= $editOrder ? 'check-lg' : 'plus-lg' ?>"></i>
                            <?= $editOrder ? 'Update Order' : 'Create Order' ?>
                        </button>
                        <?php if ($editOrder): ?>
                        <a href="orders.php" class="btn-accent" style="background:var(--surface2);border:1px solid var(--border)">
                            <i class="bi bi-x-lg"></i>
                        </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="col-lg-8">
        <div class="card-custom">
            <div class="card-header-custom">
                <span class="card-title"><i class="bi bi-cart-fill" style="color:var(--accent)"></i> Order List
                    <span style="font-size:.75rem;color:var(--muted);font-family:'DM Sans';font-weight:400">(<?= count($orders) ?> total)</span>
                </span>
            </div>
            <div style="overflow-x:auto">
                <table class="table-dark-custom">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Product</th>
                            <th>Qty</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Created By</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($orders)): ?>
                        <tr><td colspan="8" style="text-align:center;color:var(--muted);padding:30px">No orders found.</td></tr>
                        <?php else: ?>
                        <?php foreach ($orders as $o): ?>
                        <tr>
                            <td><span style="font-family:'Syne',sans-serif;font-weight:700;color:var(--accent)">#<?= $o['order_id'] ?></span></td>
                            <td style="font-weight:600"><?= htmlspecialchars($o['customer_name']) ?></td>
                            <td style="font-size:.85rem"><?= htmlspecialchars($o['product']) ?></td>
                            <td><?= $o['quantity'] ?></td>
                            <td style="font-weight:600">₱<?= number_format($o['price'], 2) ?></td>
                            <td><span class="badge-status badge-<?= $o['status'] ?>"><?= $o['status'] ?></span></td>
                            <td><span style="color:var(--accent2);font-size:.82rem"><?= htmlspecialchars($o['created_by']) ?></span></td>
                            <td>
                                <div style="display:flex;gap:6px">
                                    <a href="?edit=<?= $o['order_id'] ?>" class="btn-icon btn-edit" title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    <form method="POST" style="display:inline" onsubmit="return confirmDelete(this)">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= $o['order_id'] ?>">
                                        <button type="submit" class="btn-icon btn-delete" title="Delete">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
