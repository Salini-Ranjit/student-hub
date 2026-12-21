<?php
// GET search.php?q=dbms  -> searches notes, assignments, notices, events
require 'config.php';
require_login();
$q = trim($_GET['q'] ?? '');
if (strlen($q) < 2) respond(['error' => 'Enter at least 2 characters'], 422);
$like = "%$q%"; $pdo = db();
function find($pdo, $sql, $like) { $s = $pdo->prepare($sql); $s->execute([$like, $like]); return $s->fetchAll(); }
respond([
    'notes'       => find($pdo, 'SELECT * FROM notes WHERE title LIKE ? OR description LIKE ?', $like),
    'assignments' => find($pdo, 'SELECT * FROM assignments WHERE title LIKE ? OR description LIKE ?', $like),
    'notices'     => find($pdo, 'SELECT * FROM notices WHERE title LIKE ? OR body LIKE ?', $like),
    'events'      => find($pdo, 'SELECT * FROM events WHERE title LIKE ? OR description LIKE ?', $like),
]);
