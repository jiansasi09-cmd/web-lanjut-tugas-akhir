<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/db.php';
function user() { return $_SESSION['user'] ?? null; }
function require_login(array $roles = []): void {
    if (!user()) { header('Location: login.php'); exit; }
    if ($roles && !in_array(user()['role'], $roles, true)) { http_response_code(403); exit('Akses ditolak'); }
}
// $table harus punya kolom: id, nama, email, password, role
function do_login(string $table, string $email, string $pass): bool {
    $st = db()->prepare("SELECT * FROM $table WHERE email = ?");
    $st->execute([$email]);
    $u = $st->fetch();
    if ($u && password_verify($pass, $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id'=>$u['id'], 'nama'=>$u['nama'], 'role'=>$u['role']];
        return true;
    }
    return false;
}
function do_logout(): void { session_destroy(); }
