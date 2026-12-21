<?php
// GET dashboard.php -> counts + latest items for the dashboard screen
require 'config.php';
require_login();
$pdo = db();
$one = fn($sql) => $pdo->query($sql)->fetchColumn();
respond([
    'counts' => [
        'notes' => (int)$one('SELECT COUNT(*) FROM notes'),
        'assignments' => (int)$one('SELECT COUNT(*) FROM assignments'),
        'notices' => (int)$one('SELECT COUNT(*) FROM notices'),
        'events' => (int)$one('SELECT COUNT(*) FROM events'),
    ],
    'latest_notices'       => $pdo->query('SELECT * FROM notices ORDER BY id DESC LIMIT 5')->fetchAll(),
    'upcoming_assignments' => $pdo->query('SELECT * FROM assignments WHERE due_date >= CURDATE() ORDER BY due_date LIMIT 5')->fetchAll(),
    'upcoming_events'      => $pdo->query('SELECT * FROM events WHERE event_date >= CURDATE() ORDER BY event_date LIMIT 5')->fetchAll(),
]);
