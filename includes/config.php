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

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

date_default_timezone_set('Asia/Kuala_Lumpur');

define('APP_NAME', 'CourtBook');
define('NORMAL_RATE', 10);
define('PEAK_RATE', 15);

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
