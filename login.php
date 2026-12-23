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
require_once __DIR__ . '/data/users.php';

$error = '';
$notice = '';
if (($_GET['status'] ?? '') === 'timeout') {
    $notice = 'Your session ended because of 10 minutes of inactivity. Please log in again.';
}

$lockedUntil = (int) ($_SESSION['locked_until'] ?? 0);
if ($lockedUntil > 0 && time() >= $lockedUntil) {
    unset($_SESSION['locked_until'], $_SESSION['login_attempts']);
    $lockedUntil = 0;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (time() < $lockedUntil) {
        $remaining = $lockedUntil - time();
        $error = 'Login is temporarily blocked. Please wait ' . ceil($remaining / 60) . ' minute(s).';
    } else {
        $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
        $password = (string) ($_POST['password'] ?? '');
        $validUser = false;

        if ($email !== false && isset($users[$email]) && password_verify($password, $users[$email]['password'])) {
            $validUser = true;
        }

        if ($validUser) {
            unset($_SESSION['login_attempts'], $_SESSION['locked_until']);
            session_regenerate_id(true);
            $_SESSION['user'] = ['email' => $email, 'name' => $users[$email]['name']];
            $_SESSION['last_activity'] = time();
            header('Location: index.php');
            exit;
        } else {
            $_SESSION['login_attempts'] = (int) ($_SESSION['login_attempts'] ?? 0) + 1;
            if ($_SESSION['login_attempts'] >= 3) {
                $_SESSION['locked_until'] = time() + 300;
                $error = 'Too many failed attempts. Login is blocked for 5 minutes.';
            } else {
                $error = 'Invalid email or password.';
            }
        }
    }
}
$lockedUntil = (int) ($_SESSION['locked_until'] ?? 0);
if ($lockedUntil > time()) {
    $error = 'Login is temporarily blocked. Please wait ' . ceil(($lockedUntil - time()) / 60) . ' minute(s).';
}
$pageTitle = 'Login - CourtBook';
require_once __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center">
<div class="col-md-6 col-lg-5">
    <div class="card shadow-sm"><div class="card-body">
        <h2 class="mb-3">Student Login</h2>
        <?php if ($notice): ?><div class="alert alert-info"><?= htmlspecialchars($notice) ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button class="btn btn-primary w-100" type="submit" <?= ($lockedUntil > time()) ? 'disabled' : '' ?>>Login</button>
        </form>
        <hr>
        <p class="small mb-1"><strong>Test accounts</strong></p>
        <p class="small mb-0">student1@example.com / court123</p>
        <p class="small mb-0">student2@example.com / court456</p>
        <p class="small mb-0">student3@example.com / court789</p>
    </div></div>
</div></div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
