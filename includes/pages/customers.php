<?php
/**
 * customers.php
 * Entity Management Page - Full CRUD for Customers
 * Smart Order Management System
 */
$pageTitle = 'Customers';
require_once '../includes/header.php';
require_once '../classes/Customer.php';

$customerModel = new Customer();
$currentUser   = Auth::user();
$success = $error = '';

// ── CREATE ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    if (empty($name)) {
        $error = 'Customer name is required.';
    } else {
        $customerModel->create($name, $email, $phone, $address, $currentUser['id']);
        $success = 'Customer added successfully!';
    }
}

// ── UPDATE ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update') {
    $id      = (int)($_POST['id'] ?? 0);
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    if ($id && !empty($name)) {
        $customerModel->update($id, $name, $email, $phone, $address)
            ? $success = 'Customer updated successfully!'
            : $error   = 'Update failed. Please try again.';
    }
}

// ── DELETE ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id) {
        $customerModel->delete($id)
            ? $success = 'Customer deleted.'
            : $error   = 'Delete failed. Customer may have existing orders.';
    }
}

$customers = $customerModel->getAll();
$editCustomer = null;
if (isset($_GET['edit'])) {
    $editCustomer = $customerModel->getById((int)$_GET['edit']);
}
?>

<?php if ($success): ?><div class="alert-custom alert-success"><i class="bi bi-check-circle-fill"></i> <?= htmlspecialchars($success) ?></div><?php endif; ?>
<?php if ($error):   ?><div class="alert-custom alert-error"><i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="row g-4">
    <!-- Form -->
    <div class="col-lg-4">
        <div class="card-custom">
            <div class="card-header-custom">
                <span class="card-title">
                    <?= $editCustomer ? '<i class="bi bi-pencil-fill" style="color:var(--accent)"></i> Edit Customer' : '<i class="bi bi-person-plus-fill" style="color:var(--accent2)"></i> Add Customer' ?>
                </span>
            </div>
            <div class="card-body-custom">
                <form method="POST" action="">
                    <input type="hidden" name="action" value="<?= $editCustomer ? 'update' : 'create' ?>">
                    <?php if ($editCustomer): ?>
                    <input type="hidden" name="id" value="<?= $editCustomer['id'] ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label-custom">Full Name *</label>
                        <input type="text" name="name" class="form-control-custom"
                               value="<?= htmlspecialchars($editCustomer['name'] ?? '') ?>" required placeholder="e.g. Maria Santos">
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom">Email</label>
                        <input type="email" name="email" class="form-control-custom"
                               value="<?= htmlspecialchars($editCustomer['email'] ?? '') ?>" placeholder="email@example.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom">Phone</label>
                        <input type="text" name="phone" class="form-control-custom"
                               value="<?= htmlspecialchars($editCustomer['phone'] ?? '') ?>" placeholder="09XXXXXXXXX">
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom">Address</label>
                        <textarea name="address" class="form-control-custom" rows="3"
                                  placeholder="Street, City, Province"><?= htmlspecialchars($editCustomer['address'] ?? '') ?></textarea>
                    </div>
                    <div style="display:flex;gap:8px">
                        <button type="submit" class="btn-accent" style="flex:1;justify-content:center">
                            <i class="bi bi-<?= $editCustomer ? 'check-lg' : 'plus-lg' ?>"></i>
                            <?= $editCustomer ? 'Update' : 'Add Customer' ?>
                        </button>
                        <?php if ($editCustomer): ?>
                        <a href="customers.php" class="btn-accent" style="background:var(--surface2);border:1px solid var(--border)">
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
                <span class="card-title"><i class="bi bi-people-fill" style="color:var(--accent)"></i> Customer List
                    <span style="font-size:.75rem;color:var(--muted);font-family:'DM Sans';font-weight:400">(<?= count($customers) ?> total)</span>
                </span>
            </div>
            <div style="overflow-x:auto">
                <table class="table-dark-custom">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Added By</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($customers)): ?>
                        <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:30px">No customers found.</td></tr>
                        <?php else: ?>
                        <?php foreach ($customers as $c): ?>
                        <tr>
                            <td style="font-weight:700;color:var(--muted)"><?= $c['id'] ?></td>
                            <td>
                                <div style="font-weight:600"><?= htmlspecialchars($c['name']) ?></div>
                                <div style="font-size:.75rem;color:var(--muted)"><?= htmlspecialchars($c['address'] ?? '') ?></div>
                            </td>
                            <td style="font-size:.85rem"><?= htmlspecialchars($c['email'] ?? '—') ?></td>
                            <td style="font-size:.85rem"><?= htmlspecialchars($c['phone'] ?? '—') ?></td>
                            <td><span style="color:var(--accent2);font-size:.82rem"><?= htmlspecialchars($c['created_by_name']) ?></span></td>
                            <td>
                                <div style="display:flex;gap:6px">
                                    <a href="?edit=<?= $c['id'] ?>" class="btn-icon btn-edit" title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    <form method="POST" style="display:inline" onsubmit="return confirmDelete(this)">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= $c['id'] ?>">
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
