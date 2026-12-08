<?php require 'inc.php'; if(user()){ header('Location: index.php'); exit; } $err='';
if($_SERVER['REQUEST_METHOD']==='POST'){ csrf_check(); if(do_login('mon_users',trim($_POST['email']),$_POST['password'])){header('Location: index.php');exit;} $err='Email atau password salah'; }
$title='Monitoring Kegiatan'; include '../shared/layout/header.php'; ?>
<div class="card" style="max-width:380px;margin:auto"><h2>Masuk</h2><?php if($err) echo "<div class='alert'>".e($err)."</div>"; ?>
<form method="post"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><label>Email</label><input name="email" type="email" required><label>Password</label><input name="password" type="password" required><button class="btn">Masuk</button></form>
<p><small>Demo: admin@monitor.test (admin) / dosen@monitor.test (pelaksana). Password tiap akun berbeda (lihat dokumentasi).</small></p></div>
<?php include '../shared/layout/footer.php';
