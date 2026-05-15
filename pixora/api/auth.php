<?php
require_once __DIR__ . '/config.php';

/**
 * POST /api/auth.php   — Giriş yap
 *   body: { "username": "...", "password": "..." }
 *
 * GET  /api/auth.php    — Oturum kontrolü
 *
 * DELETE /api/auth.php  — Çıkış yap
 */

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    $body = getJsonBody();
    $user = trim($body['username'] ?? '');
    $pass = $body['password'] ?? '';

    if (!$user || !$pass) jsonError('Kullanıcı adı ve şifre gerekli');

    $db = getDB();
    $stmt = $db->prepare('SELECT id, password_hash FROM admin_users WHERE username = ? LIMIT 1');
    $stmt->execute([$user]);
    $row = $stmt->fetch();

    if (!$row || !password_verify($pass, $row['password_hash'])) {
        jsonError('Geçersiz kullanıcı adı veya şifre', 401);
    }

    $_SESSION['admin_id'] = $row['id'];
    $_SESSION['admin_user'] = $user;
    jsonResponse(['ok' => true, 'user' => $user]);
}

if ($method === 'GET') {
    $loggedIn = !empty($_SESSION['admin_id']);
    jsonResponse([
        'ok' => true,
        'loggedIn' => $loggedIn,
        'user' => $loggedIn ? ($_SESSION['admin_user'] ?? '') : null
    ]);
}

if ($method === 'DELETE') {
    session_destroy();
    jsonResponse(['ok' => true]);
}

jsonError('Method not allowed', 405);
