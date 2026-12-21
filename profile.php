<?php
// GET = my profile, PUT = update my profile (name, phone, course_id, semester, optional new password)
require 'config.php';
$u = require_login();
if ($u['role'] !== 'student') respond(['error' => 'Students only'], 403);
$pdo = db();
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $in = input();
    $data = pick($in, ['name', 'phone', 'course_id', 'semester']);
    if (!empty($in['password'])) {
        if (strlen($in['password']) < 6) respond(['error' => 'Password min 6 chars'], 422);
        $data['password'] = password_hash($in['password'], PASSWORD_DEFAULT);
    }
    if (!$data) respond(['error' => 'Nothing to update'], 422);
    $set = implode(',', array_map(fn($c) => "$c=?", array_keys($data)));
    $pdo->prepare("UPDATE students SET $set WHERE id=?")->execute([...array_values($data), $u['id']]);
    respond(['message' => 'Profile updated']);
}
$s = $pdo->prepare('SELECT s.id,s.name,s.email,s.phone,s.semester,s.course_id,c.name AS course
                    FROM students s LEFT JOIN courses c ON c.id=s.course_id WHERE s.id=?');
$s->execute([$u['id']]);
respond($s->fetch());
