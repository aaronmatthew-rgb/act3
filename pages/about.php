<?php
/**
 * about.php
 * About Project Page
 * Smart Order Management System
 */
$pageTitle = 'About Project';
require_once '../includes/header.php';
?>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-custom mb-4">
            <div class="card-header-custom">
                <span class="card-title"><i class="bi bi-info-circle-fill" style="color:var(--accent)"></i> Project Overview</span>
            </div>
            <div class="card-body-custom">
                <h2 style="font-family:'Syne',sans-serif;font-size:1.4rem;font-weight:800;margin-bottom:10px">Smart Order Management System</h2>
                <p style="color:var(--muted);line-height:1.7;margin-bottom:16px">
                    A web-based system designed to help small businesses track customers, orders, and staff accountability. Built with PHP OOP, MySQL relational databases, and Bootstrap UI.
                </p>
                <p style="color:var(--muted);line-height:1.7">
                    <strong style="color:var(--text)">Course:</strong> ITEL 203 – Web Systems and Technologies<br>
                    <strong style="color:var(--text)">Task:</strong> Group Performance Task #2 – Secure OOP PHP Web Application
                </p>
            </div>
        </div>

        <div class="card-custom mb-4">
            <div class="card-header-custom">
                <span class="card-title"><i class="bi bi-diagram-3-fill" style="color:var(--accent2)"></i> Database Schema</span>
            </div>
            <div class="card-body-custom">
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px">
                    <?php
                    $tables = [
                        ['users', 'bi-person-badge-fill', 'var(--accent)', ['id','name','email','password','role','created_at']],
                        ['customers', 'bi-people-fill', 'var(--accent2)', ['id','name','email','phone','address','created_by','created_at']],
                        ['orders', 'bi-cart-fill', 'var(--warn)', ['id','customer_id','product','quantity','price','status','created_by','created_at']],
                    ];
                    foreach ($tables as [$tname, $icon, $color, $cols]):
                    ?>
                    <div style="background:var(--surface2);border:1px solid var(--border);border-radius:10px;padding:14px">
                        <div style="color:<?=$color?>;margin-bottom:10px;font-family:'Syne',sans-serif;font-weight:700;font-size:.9rem">
                            <i class="bi <?=$icon?>"></i> <?=$tname?>
                        </div>
                        <?php foreach($cols as $col): ?>
                        <div style="font-size:.78rem;color:var(--muted);padding:3px 0;border-bottom:1px solid rgba(255,255,255,.03)">
                            <?= in_array($col,['id']) ? '<span style="color:var(--warn)">🔑 </span>' : '' ?>
                            <?= in_array($col,['created_by','customer_id']) ? '<span style="color:var(--accent)">🔗 </span>' : '' ?>
                            <?= $col ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card-custom mb-4">
            <div class="card-header-custom">
                <span class="card-title"><i class="bi bi-gear-fill" style="color:var(--accent)"></i> Tech Stack</span>
            </div>
            <div class="card-body-custom">
                <?php $stack = [
                    ['PHP (OOP)', 'bi-filetype-php', 'var(--accent)'],
                    ['MySQL / phpMyAdmin', 'bi-database-fill', 'var(--accent2)'],
                    ['Bootstrap 5', 'bi-bootstrap-fill', 'var(--warn)'],
                    ['HTML / CSS / JS', 'bi-code-slash', 'var(--text)'],
                    ['XAMPP / InfinityFree', 'bi-server', 'var(--accent)'],
                    ['GitHub', 'bi-github', 'var(--muted)'],
                ]; foreach ($stack as [$t, $i, $c]): ?>
                <div style="display:flex;align-items:center;gap:10px;padding:8px 0;border-bottom:1px solid var(--border)">
                    <i class="bi <?=$i?>" style="color:<?=$c?>;font-size:1.1rem;width:24px;text-align:center"></i>
                    <span style="font-size:.875rem"><?=$t?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="card-custom">
            <div class="card-header-custom">
                <span class="card-title"><i class="bi bi-check2-all" style="color:var(--accent2)"></i> Features</span>
            </div>
            <div class="card-body-custom">
                <?php $features = ['Session-based Auth','Password Hashing','Full CRUD Operations','Relational DB (3 Tables)','JOIN Queries','OOP Architecture','Bootstrap UI','Admin/Staff Roles','Input Validation','Session Protection']; ?>
                <?php foreach ($features as $f): ?>
                <div style="font-size:.82rem;color:var(--muted);padding:5px 0;display:flex;align-items:center;gap:7px">
                    <i class="bi bi-check-circle-fill" style="color:var(--accent2);font-size:.8rem"></i> <?=$f?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
