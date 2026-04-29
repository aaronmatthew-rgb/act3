<?php
/**
 * users.php
 * Admin-Only User Management Page
 * Smart Order Management System
 */
$pageTitle = 'User Management';
require_once '../includes/header.php';

// Only admin can access
if (!Auth::isAdmin()) {
    echo '<div class="alert-custom alert-error"><i class="bi bi-shield-fill-exclamation"></i> Access denied. Admins only.</div>';
    require_once '../includes/footer.php';
    exit();
}

require_once '../classes/User.php';
$userModel   = new User();
$currentUser = Auth::user();
$success = $error = '';

// ── CREATE ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role     = $_POST['role'] ?? 'staff';
    if (empty($name) || empty($email) || empty($password)) {
        $error = 'All fields are required.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        $userModel->create($name, $email, $password, $role)
            ? $success = 'User created successfully!'
            : $error   = 'Email already exists.';
    }
}

// ── UPDATE ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update') {
    $id    = (int)($_POST['id'] ?? 0);
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role  = $_POST['role'] ?? 'staff';
    if ($id && !empty($name) && !empty($email)) {
        $userModel->update($id, $name, $email, $role)
            ? $success = 'User updated!'
            : $error   = 'Update failed.';
    }
}

// ── DELETE ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id === $currentUser['id']) {
        $error = 'You cannot delete your own account.';
    } elseif ($id) {
        $userModel->delete($id)
            ? $success = 'User deleted.'
            : $error   = 'Delete failed.';
    }
}

$users = $userModel->getAll();
$editUser = null;
if (isset($_GET['edit'])) {
    $editUser = $userModel->findById((int)$_GET['edit']);
}
?>

<?php if ($success): ?><div class="alert-custom alert-success"><i class="bi bi-check-circle-fill"></i> <?= htmlspecialchars($success) ?></div><?php endif; ?>
<?php if ($error):   ?><div class="alert-custom alert-error"><i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="row g-4">
    <!-- Form -->
    <div class="col-lg-4">
        <div class="card-custom">
            <div class="card-header-custom">
                <span class="card-title"><?= $editUser ? '<i class="bi bi-pencil-fill" style="color:var(--accent)"></i> Edit User' : '<i class="bi bi-person-plus-fill" style="color:var(--accent2)"></i> Add User' ?></span>
            </div>
            <div class="card-body-custom">
                <form method="POST" action="">
                    <input type="hidden" name="action" value="<?= $editUser ? 'update' : 'create' ?>">
                    <?php if ($editUser): ?><input type="hidden" name="id" value="<?= $editUser['id'] ?>"><?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label-custom">Full Name *</label>
                        <input type="text" name="name" class="form-control-custom"
                               value="<?= htmlspecialchars($editUser['name'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom">Email *</label>
                        <input type="email" name="email" class="form-control-custom"
                               value="<?= htmlspecialchars($editUser['email'] ?? '') ?>" required>
                    </div>
                    <?php if (!$editUser): ?>
                    <div class="mb-3">
                        <label class="form-label-custom">Password *</label>
                        <input type="password" name="password" class="form-control-custom" placeholder="Min. 6 characters">
                    </div>
                    <?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label-custom">Role</label>
                        <select name="role" class="form-control-custom">
                            <option value="staff" <?= (($editUser['role'] ?? '') === 'staff') ? 'selected' : '' ?>>Staff</option>
                            <option value="admin" <?= (($editUser['role'] ?? '') === 'admin') ? 'selected' : '' ?>>Admin</option>
                        </select>
                    </div>
                    <div style="display:flex;gap:8px">
                        <button type="submit" class="btn-accent" style="flex:1;justify-content:center">
                            <i class="bi bi-<?= $editUser ? 'check-lg' : 'plus-lg' ?>"></i>
                            <?= $editUser ? 'Update' : 'Add User' ?>
                        </button>
                        <?php if ($editUser): ?>
                        <a href="users.php" class="btn-accent" style="background:var(--surface2);border:1px solid var(--border)">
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
                <span class="card-title"><i class="bi bi-person-badge-fill" style="color:var(--accent)"></i> System Users</span>
            </div>
            <div style="overflow-x:auto">
                <table class="table-dark-custom">
                    <thead>
                        <tr><th>#</th><th>Name</th><th>Email</th><th>Role</th><th>Joined</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                        <tr>
                            <td style="color:var(--muted);font-weight:700"><?= $u['id'] ?></td>
                            <td>
                                <div style="display:flex;align-items:center;gap:8px">
                                    <div style="width:28px;height:28px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--accent2));display:flex;align-items:center;justify-content:center;font-family:'Syne';font-weight:700;font-size:.7rem;color:#fff;flex-shrink:0">
                                        <?= strtoupper(substr($u['name'],0,2)) ?>
                                    </div>
                                    <?= htmlspecialchars($u['name']) ?>
                                    <?php if ($u['id'] == $currentUser['id']): ?>
                                    <span style="font-size:.65rem;color:var(--accent);background:rgba(79,142,247,.1);padding:2px 6px;border-radius:4px">You</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td style="font-size:.85rem"><?= htmlspecialchars($u['email']) ?></td>
                            <td><span class="badge-status badge-<?= $u['role'] ?>"><?= $u['role'] ?></span></td>
                            <td style="color:var(--muted);font-size:.8rem"><?= date('M j, Y', strtotime($u['created_at'])) ?></td>
                            <td>
                                <div style="display:flex;gap:6px">
                                    <a href="?edit=<?= $u['id'] ?>" class="btn-icon btn-edit"><i class="bi bi-pencil-fill"></i></a>
                                    <?php if ($u['id'] != $currentUser['id']): ?>
                                    <form method="POST" style="display:inline" onsubmit="return confirmDelete(this)">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                        <button type="submit" class="btn-icon btn-delete"><i class="bi bi-trash-fill"></i></button>
                                    </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
