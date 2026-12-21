<?php
// ---- Common setup: CORS, session, DB, helper functions ----
session_start();
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if ($origin) {
    header("Access-Control-Allow-Origin: $origin");
    header('Access-Control-Allow-Credentials: true');
    header('Access-Control-Allow-Headers: Content-Type');
    header('Access-Control-Allow-Methods: GET,POST,PUT,DELETE,OPTIONS');
}
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') exit;
header('Content-Type: application/json; charset=utf-8');

function db() {
    static $pdo;
    if (!$pdo) {
        try {
            $pdo = new PDO('mysql:host=localhost;dbname=student_hub;charset=utf8mb4', 'root', '', [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (Exception $e) {
            respond(['error' => 'Database connection failed. Is MySQL running and database imported?'], 500);
        }
    }
    return $pdo;
}
function respond($data, $code = 200) { http_response_code($code); echo json_encode($data); exit; }
function input() { $j = json_decode(file_get_contents('php://input'), true); return is_array($j) ? $j : $_POST; }
function require_login() { if (empty($_SESSION['user'])) respond(['error' => 'Login required'], 401); return $_SESSION['user']; }
function require_admin() { $u = require_login(); if ($u['role'] !== 'admin') respond(['error' => 'Admin only'], 403); return $u; }
function pick($in, $fields) { $o = []; foreach ($fields as $f) if (isset($in[$f])) $o[$f] = $in[$f]; return $o; }

/**
 * Generic CRUD for one table.
 * GET (list / ?id=) -> any logged-in user (or admin if 'read_admin')
 * POST/PUT/DELETE   -> admin only (POST by student if 'student_create')
 */
function crud($table, $fields, $o = []) {
    $pdo = db();
    $m = $_SERVER['REQUEST_METHOD'];
    $id = $_GET['id'] ?? null;
    $cols = $o['select'] ?? '*';

    if ($m === 'GET') {
        isset($o['read_admin']) ? require_admin() : require_login();
        if ($id) {
            $s = $pdo->prepare("SELECT $cols FROM $table WHERE id=?");
            $s->execute([$id]);
            $r = $s->fetch();
            $r ? respond($r) : respond(['error' => 'Not found'], 404);
        }
        $where = []; $p = [];
        foreach (($o['filters'] ?? []) as $f) if (isset($_GET[$f])) { $where[] = "$f=?"; $p[] = $_GET[$f]; }
        $sql = "SELECT $cols FROM $table" . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY id DESC';
        $s = $pdo->prepare($sql); $s->execute($p);
        respond($s->fetchAll());
    }

    $in = input();
    if ($m === 'POST') {
        if (isset($o['no_create'])) respond(['error' => 'Not allowed'], 405);
        $u = isset($o['student_create']) ? require_login() : require_admin();
        $data = pick($in, $fields);
        foreach (array_diff($fields, $o['optional'] ?? []) as $f)
            if (!isset($data[$f]) || $data[$f] === '') respond(['error' => "$f is required"], 422);
        if (isset($o['student_create'])) $data['student_id'] = $u['id'];
        $c = array_keys($data);
        $s = $pdo->prepare("INSERT INTO $table (" . implode(',', $c) . ") VALUES (" . implode(',', array_fill(0, count($c), '?')) . ")");
        try { $s->execute(array_values($data)); } catch (PDOException $e) { respond(['error' => 'Invalid data (check foreign ids / duplicates)'], 422); }
        respond(['message' => 'Created', 'id' => $pdo->lastInsertId()], 201);
    }

    if ($m === 'PUT' || $m === 'DELETE') {
        require_admin();
        if (!$id) respond(['error' => 'id is required'], 422);
        if ($m === 'DELETE') {
            $s = $pdo->prepare("DELETE FROM $table WHERE id=?"); $s->execute([$id]);
            respond(['message' => 'Deleted']);
        }
        $data = pick($in, $fields);
        if (!$data) respond(['error' => 'Nothing to update'], 422);
        $set = implode(',', array_map(fn($c) => "$c=?", array_keys($data)));
        $s = $pdo->prepare("UPDATE $table SET $set WHERE id=?");
        try { $s->execute([...array_values($data), $id]); } catch (PDOException $e) { respond(['error' => 'Invalid data'], 422); }
        respond(['message' => 'Updated']);
    }
    respond(['error' => 'Method not allowed'], 405);
}
