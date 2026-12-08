<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}
header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
require_once __DIR__ . '/db.php';
// Kunci sesi per aplikasi (nama folder aplikasi) agar login di satu aplikasi tidak berlaku di aplikasi lain
function app_key(): string { return basename(dirname($_SERVER['SCRIPT_FILENAME'] ?? __FILE__)); }
function user() { return $_SESSION['auth'][app_key()] ?? null; }
function require_login(array $roles = []): void {
    if (!user()) { header('Location: login.php'); exit; }
    if ($roles && !in_array(user()['role'], $roles, true)) { http_response_code(403); exit('Akses ditolak'); }
}
// $table harus punya kolom: id, nama, email, password, role
function do_login(string $table, string $email, string $pass): bool {
    if (!preg_match('/^[a-z]+_users$/', $table)) return false;
    $st = db()->prepare("SELECT * FROM $table WHERE email = ?");
    $st->execute([$email]);
    $u = $st->fetch();
    if ($u && password_verify($pass, $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['auth'][app_key()] = ['id'=>$u['id'], 'nama'=>$u['nama'], 'role'=>$u['role']];
        return true;
    }
    return false;
}
function do_logout(): void { unset($_SESSION['auth'][app_key()]); session_regenerate_id(true); }
