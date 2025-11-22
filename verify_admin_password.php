<?php
$hash = '$2y$10$x3UXmUy/p4GGxZGIJK2PgeWQIE1ZFs6/s2VfF1ow.IATNLZRy82ha';
$passwords = [
    'admin','admin123','password','123456','12345678','123456789','1234','root',
    'Admin@123','admin@123','Admin123','Admin#123','Admin!123','Admin@1','Admin@2024','Admin@1234',
    'qwerty','letmein','administrator'
];
foreach ($passwords as $p) {
    if (password_verify($p, $hash)) {
        echo "MATCH: $p\n";
    }
}


