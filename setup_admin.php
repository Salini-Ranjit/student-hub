<?php
// Run once in browser to create the first admin: http://localhost/student_hub/setup_admin.php
require 'config.php';
$pdo = db();
$s = $pdo->query('SELECT COUNT(*) c FROM admins')->fetch();
if ($s['c'] > 0) respond(['message' => 'Admin already exists.']);
$pdo->prepare('INSERT INTO admins (name,email,password) VALUES (?,?,?)')
    ->execute(['Admin', 'admin@studenthub.com', password_hash('admin123', PASSWORD_DEFAULT)]);
respond(['message' => 'Admin created: admin@studenthub.com / admin123']);
