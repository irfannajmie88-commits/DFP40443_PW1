<?php
/*
Full Name: IRFAN NAJMI BIN AFTA ASWADI
Student Reg. Number: 18DIT24F1086
Class: SW4_G1
Track & Group: SOFTWARE
Course: DFP40443 - FULL STACK DEVELOPMENT
Assessment: PRACTICAL WORK 1
Academic Session: Session II : 2026/2027
*/

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/data/courts.php';
$pageTitle = 'CourtBook - Court List';
require_once __DIR__ . '/includes/header.php';
?>
<h1 class="mb-3">Welcome to CourtBook</h1>
<p class="lead">View the available sports courts and make a booking.</p>
<div class="row g-3">
<?php foreach ($courts as $court): ?>
    <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($court['name']) ?></h5>
                <p class="card-text">Type: <?= htmlspecialchars($court['type']) ?></p>
                <p class="mb-1">Normal: RM<?= number_format($court['normalRate'], 2) ?>/hour</p>
                <p>Peak (17:00-22:00): RM<?= number_format($court['peakRate'], 2) ?>/hour</p>
                <a href="<?= !empty($_SESSION['user']) ? 'booking_form.php' : 'login.php' ?>" class="btn btn-primary">Book now</a>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
