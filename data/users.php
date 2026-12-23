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

// Test passwords are hashed with password_hash(). Do not use real passwords.
$users = [
    'student1@example.com' => [
        'name' => 'Student One',
        'password' => password_hash('court123', PASSWORD_DEFAULT)
    ],
    'student2@example.com' => [
        'name' => 'Student Two',
        'password' => password_hash('court456', PASSWORD_DEFAULT)
    ],
    'student3@example.com' => [
        'name' => 'Student Three',
        'password' => password_hash('court789', PASSWORD_DEFAULT)
    ],
];
