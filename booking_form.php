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
require_once __DIR__ . '/data/courts.php';
require_once __DIR__ . '/src/Booking/FeeCalculator.php';

use App\Booking\FeeCalculator;

$preferredCourt = $_COOKIE['preferred_court'] ?? '';
$errors = [];
$old = ['courtId' => $preferredCourt, 'bookingDate' => '', 'startTime' => '08:00', 'hours' => '1'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['courtId'] = trim($_POST['courtId'] ?? '');
    $old['bookingDate'] = trim($_POST['bookingDate'] ?? '');
    $old['startTime'] = trim($_POST['startTime'] ?? '');
    $old['hours'] = trim($_POST['hours'] ?? '');

    $dateValue = filter_var($old['bookingDate'], FILTER_VALIDATE_REGEXP, [
        'options' => ['regexp' => '/^\d{4}-\d{2}-\d{2}$/']
    ]);
    $hoursValue = filter_var($old['hours'], FILTER_VALIDATE_INT);

    if (!in_array($old['courtId'], array_column($courts, 'id'), true)) {
        $errors[] = 'Please select a valid court.';
    }
    if ($dateValue === false || $old['bookingDate'] < date('Y-m-d')) {
        $errors[] = 'Booking date must be today or a future date.';
    }
    if (!preg_match('/^(0[8-9]|1[0-9]|2[0-1]):00$/', $old['startTime'])) {
        $errors[] = 'Start time must be a full hour from 08:00 to 21:00.';
    }
    if ($hoursValue === false || $hoursValue < 1 || $hoursValue > 4) {
        $errors[] = 'Number of hours must be between 1 and 4.';
    } elseif (preg_match('/^\d{2}:00$/', $old['startTime']) && ((int) substr($old['startTime'], 0, 2) + $hoursValue > 22)) {
        $errors[] = 'Booking must end by 22:00.';
    }

    if (!$errors) {
        try {
            $calculator = new FeeCalculator($courts);
            $fee = $calculator->calculateBookingFee($old['courtId'], $old['startTime'], (int) $hoursValue);
            $selected = array_values(array_filter($courts, fn($court) => $court['id'] === $old['courtId']))[0];

            $_SESSION['cart'][] = [
                'courtId' => $selected['id'],
                'courtName' => $selected['name'],
                'bookingDate' => $old['bookingDate'],
                'startTime' => $old['startTime'],
                'hours' => (int) $hoursValue,
                'fee' => $fee
            ];

            setcookie('preferred_court', $old['courtId'], [
                'expires' => time() + (30 * 24 * 60 * 60),
                'path' => '/',
                'httponly' => true,
                'samesite' => 'Lax'
            ]);
            header('Location: cart.php');
            exit;
        } catch (InvalidArgumentException $exception) {
            $errors[] = 'Unable to calculate this booking. Please check your details.';
            error_log(date('[Y-m-d H:i:s] ') . $exception->getMessage() . PHP_EOL, 3, __DIR__ . '/logs/app.log');
        }
    }
}

$pageTitle = 'Book a Court';
require_once __DIR__ . '/includes/header.php';
?>
<h2 class="mb-3">Court Booking Form</h2>
<?php if ($errors): ?>
    <div class="alert alert-danger"><strong>Please correct these errors:</strong><ul class="mb-0">
    <?php foreach ($errors as $message): ?><li><?= htmlspecialchars($message) ?></li><?php endforeach; ?>
    </ul></div>
<?php endif; ?>
<form method="POST" class="card card-body shadow-sm">
    <div class="mb-3">
        <label class="form-label">Court</label>
        <select name="courtId" class="form-select" required>
            <option value="">Choose a court</option>
            <?php foreach ($courts as $court): ?>
                <option value="<?= htmlspecialchars($court['id']) ?>" <?= $old['courtId'] === $court['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($court['name'] . ' - ' . $court['type']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Booking date</label>
        <input type="date" name="bookingDate" class="form-control" value="<?= htmlspecialchars($old['bookingDate']) ?>" min="<?= date('Y-m-d') ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Start time</label>
        <select name="startTime" class="form-select" required>
            <?php for ($hour = 8; $hour <= 21; $hour++): $time = sprintf('%02d:00', $hour); ?>
                <option value="<?= $time ?>" <?= $old['startTime'] === $time ? 'selected' : '' ?>><?= $time ?></option>
            <?php endfor; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Number of hours (1-4)</label>
        <select name="hours" class="form-select" required>
            <?php for ($hour = 1; $hour <= 4; $hour++): ?>
                <option value="<?= $hour ?>" <?= $old['hours'] === (string) $hour ? 'selected' : '' ?>><?= $hour ?></option>
            <?php endfor; ?>
        </select>
    </div>
    <button class="btn btn-primary" type="submit">Add Booking to Cart</button>
</form>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
