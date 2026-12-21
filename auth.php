<?php
// POST auth.php?action=register | login | logout ; GET auth.php?action=me
require 'config.php';
$action = $_GET['action'] ?? '';
$pdo = db();

if ($action === 'register') {
    $in = input();
    $name = trim($in['name'] ?? ''); $email = trim($in['email'] ?? ''); $pw = $in['password'] ?? '';
    if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pw) < 6)
        respond(['error' => 'Name, valid email and password (min 6 chars) required'], 422);
    $s = $pdo->prepare('SELECT id FROM students WHERE email=?'); $s->execute([$email]);
    if ($s->fetch()) respond(['error' => 'Email already registered'], 409);
    $s = $pdo->prepare('INSERT INTO students (name,email,password,course_id,semester,phone) VALUES (?,?,?,?,?,?)');
    $s->execute([$name, $email, password_hash($pw, PASSWORD_DEFAULT), $in['course_id'] ?? null, $in['semester'] ?? null, $in['phone'] ?? null]);
    respond(['message' => 'Registered successfully'], 201);
}

if ($action === 'login') {
    $in = input();
    $role = ($in['role'] ?? 'student') === 'admin' ? 'admin' : 'student';
    $table = $role === 'admin' ? 'admins' : 'students';
    $s = $pdo->prepare("SELECT * FROM $table WHERE email=?"); $s->execute([$in['email'] ?? '']);
    $u = $s->fetch();
    if (!$u || !password_verify($in['password'] ?? '', $u['password'])) respond(['error' => 'Invalid email or password'], 401);
    session_regenerate_id(true);
    $_SESSION['user'] = ['id' => (int)$u['id'], 'name' => $u['name'], 'role' => $role];
    respond(['message' => 'Login successful', 'user' => $_SESSION['user']]);
}

if ($action === 'logout') { session_destroy(); respond(['message' => 'Logged out']); }
if ($action === 'me') respond(require_login());
respond(['error' => 'Unknown action'], 400);
