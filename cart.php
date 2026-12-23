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
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove'])) {
    $removeIndex = filter_var($_POST['remove'], FILTER_VALIDATE_INT);
    if ($removeIndex !== false && isset($_SESSION['cart'][$removeIndex])) {
        array_splice($_SESSION['cart'], $removeIndex, 1);
    }
    header('Location: cart.php');
    exit;
}

$totalFee = 0.0;
foreach ($_SESSION['cart'] as $booking) {
    $totalFee += (float) $booking['fee'];
}
$pageTitle = 'My Cart';
require_once __DIR__ . '/includes/header.php';
?>
<h2 class="mb-3">My Booking Cart</h2>
<?php if (empty($_SESSION['cart'])): ?>
    <div class="alert alert-info">Your cart is empty. <a href="booking_form.php">Add a booking</a>.</div>
<?php else: ?>
<div class="table-responsive">
<table class="table table-bordered table-striped bg-white">
    <thead class="table-primary"><tr><th>#</th><th>Court</th><th>Date</th><th>Start</th><th>Hours</th><th>Fee</th><th>Action</th></tr></thead>
    <tbody>
    <?php foreach ($_SESSION['cart'] as $index => $booking): ?>
        <tr>
            <td><?= $index + 1 ?></td>
            <td><?= htmlspecialchars($booking['courtName']) ?></td>
            <td><?= htmlspecialchars($booking['bookingDate']) ?></td>
            <td><?= htmlspecialchars($booking['startTime']) ?></td>
            <td><?= (int) $booking['hours'] ?></td>
            <td>RM<?= number_format((float) $booking['fee'], 2) ?></td>
            <td><form method="POST"><button class="btn btn-sm btn-danger" name="remove" value="<?= $index ?>" type="submit">Remove</button></form></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot><tr><th colspan="5" class="text-end">Total fee</th><th colspan="2">RM<?= number_format($totalFee, 2) ?></th></tr></tfoot>
</table>
</div>
<?php endif; ?>
<a href="booking_form.php" class="btn btn-primary">Add Another Booking</a>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
