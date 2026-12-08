<?php require 'inc.php'; require_login(['mahasiswa','dosen']); $ok='';
if($_SERVER['REQUEST_METHOD']==='POST'){ csrf_check();
 $_POST['jenis']=in_array($_POST['jenis']??'',JENIS,true)?$_POST['jenis']:'Lainnya';
 db()->prepare("INSERT INTO sc_layanan(user_id,jenis,judul,deskripsi) VALUES(?,?,?,?)")->execute([user()['id'],$_POST['jenis'],trim($_POST['judul']),trim($_POST['deskripsi'])]);
 foreach(db()->query("SELECT id FROM sc_users WHERE role='admin'") as $a) notif($a['id'],'Layanan baru: '.trim($_POST['judul'])); $ok='Pengajuan terkirim.'; }
$title='Smart Campus Service'; $nav=nav(); include '../shared/layout/header.php'; ?>
<div class="card"><h2>Ajukan Layanan</h2><?php if($ok) echo "<div class='alert'>$ok</div>"; ?>
<form method="post"><input type="hidden" name="csrf" value="<?=csrf_token()?>">
<label>Jenis</label><select name="jenis"><?php foreach(JENIS as $j) echo "<option>".e($j)."</option>"; ?></select>
<label>Judul</label><input name="judul" required><label>Deskripsi</label><textarea name="deskripsi" rows="4" required></textarea>
<button class="btn">Kirim</button></form></div>
<?php include '../shared/layout/footer.php';
