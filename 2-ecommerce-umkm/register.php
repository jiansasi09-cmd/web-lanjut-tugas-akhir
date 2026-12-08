<?php require 'inc.php'; $err='';
if($_SERVER['REQUEST_METHOD']==='POST'){ csrf_check(); $e=trim($_POST['email']);
 if(strlen($_POST['password'])<6) $err='Password minimal 6 karakter.'; else { try{ db()->prepare("INSERT INTO shop_users(nama,email,password,role) VALUES(?,?,?,'pembeli')")->execute([trim($_POST['nama']),$e,password_hash($_POST['password'],PASSWORD_DEFAULT)]); do_login('shop_users',$e,$_POST['password']); header('Location: index.php'); exit; }catch(PDOException $x){ $err='Email sudah terdaftar.'; } } }
$title='Pasar UMKM Lokal'; $nav=nav(); include '../shared/layout/header.php'; ?>
<div class="card" style="max-width:380px;margin:auto"><h2>Daftar</h2><?php if($err) echo "<div class='alert'>".e($err)."</div>"; ?>
<form method="post"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><label>Nama</label><input name="nama" required><label>Email</label><input name="email" type="email" required><label>Password</label><input name="password" type="password" required><button class="btn">Daftar</button></form></div>
<?php include '../shared/layout/footer.php';
