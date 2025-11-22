<?php
// Outputs a bcrypt hash for the chosen password
$password = 'Admin@123';
echo password_hash($password, PASSWORD_BCRYPT) . PHP_EOL;


