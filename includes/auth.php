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

if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$lastActivity = $_SESSION['last_activity'] ?? time();

if (time() - $lastActivity > 600) {
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
    }

    session_destroy();
    header('Location: login.php?status=timeout');
    exit;
}

$_SESSION['last_activity'] = time();
