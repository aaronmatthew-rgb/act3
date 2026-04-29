<?php
/**
 * developers.php
 * Developers Page - Group Members
 * Smart Order Management System
 */
$pageTitle = 'Developers';
require_once '../includes/header.php';

// ── EDIT THESE with your actual group members ──
$developers = [
    [
        'name'     => 'Lester Audije',
        'role'     => 'Full Stack Developer',
        'task'     => 'Authentication, Database Design, OOP Classes',
        'initials' => 'M1',
        'color'    => 'var(--accent)',
    ],
    [
        'name'     => 'Ropert Panergayo',
        'role'     => 'Backend Developer',
        'task'     => 'CRUD Operations, Order Management, Reports',
        'initials' => 'M2',
        'color'    => 'var(--accent2)',
    ],
    [
        'name'     => 'Aaron Mercado',
        'role'     => 'Frontend Developer',
        'task'     => 'UI/UX Design, Bootstrap Layout, Deployment',
        'initials' => 'M3',
        'color'    => 'var(--warn)',
    ],
];
?>

<div class="row g-4 mb-4">
    <?php foreach ($developers as $dev): ?>
    <div class="col-md-4">
        <div class="card-custom" style="text-align:center">
            <div class="card-body-custom" style="padding:32px 20px">
                <div style="width:72px;height:72px;border-radius:50%;background:linear-gradient(135deg,<?=$dev['color']?>,rgba(255,255,255,.1));display:flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;font-weight:800;font-size:1.4rem;color:#fff;margin:0 auto 16px;border:2px solid <?=$dev['color']?>">
                    <?= $dev['initials'] ?>
                </div>
                <h3 style="font-family:'Syne',sans-serif;font-size:1rem;font-weight:700;margin-bottom:4px"><?= htmlspecialchars($dev['name']) ?></h3>
                <div style="font-size:.8rem;color:<?=$dev['color']?>;font-weight:600;margin-bottom:12px;text-transform:uppercase;letter-spacing:.5px"><?= htmlspecialchars($dev['role']) ?></div>
                <p style="font-size:.82rem;color:var(--muted);line-height:1.6"><?= htmlspecialchars($dev['task']) ?></p>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="card-custom">
    <div class="card-header-custom">
        <span class="card-title"><i class="bi bi-journal-code" style="color:var(--accent)"></i> Project Info</span>
    </div>
    <div class="card-body-custom">
        <div class="row g-3">
            <?php $info = [
                ['Subject','ITEL 203 – Web Systems and Technologies'],
                ['Task','Group Performance Task #2'],
                ['System','Smart Order Management System'],
                ['Stack','PHP OOP · MySQL · Bootstrap 5'],
                ['Deployment','InfinityFree'],
                ['School Year','2025–2026'],
            ]; foreach ($info as [$label, $val]): ?>
            <div class="col-md-4">
                <div style="background:var(--surface2);border-radius:8px;padding:14px">
                    <div style="font-size:.7rem;text-transform:uppercase;letter-spacing:1px;color:var(--muted);font-weight:600;margin-bottom:4px"><?=$label?></div>
                    <div style="font-size:.875rem;font-weight:600"><?= htmlspecialchars($val) ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
