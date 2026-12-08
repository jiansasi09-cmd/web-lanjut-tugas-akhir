<?php require 'inc.php'; require_login(); $k=[]; $msg='';
if(isset($_GET['id'])){ $s=db()->prepare("SELECT * FROM mon_kegiatan WHERE id=?"); $s->execute([(int)$_GET['id']]); $k=$s->fetch(); if(!$k||!can_edit($k)){ http_response_code(403); exit('Tidak diizinkan'); } }
if($_SERVER['REQUEST_METHOD']==='POST'){ csrf_check();
 $v=[trim($_POST['judul']),in_array($_POST['jenis'],JENIS,true)?$_POST['jenis']:JENIS[0],trim($_POST['pj']),trim($_POST['lokasi']),$_POST['tgl_mulai'],$_POST['tgl_selesai'],max(0,(int)$_POST['anggaran']),trim($_POST['deskripsi'])];
 if($v[5]<$v[4]) $msg='Tanggal selesai tidak boleh sebelum tanggal mulai.'; else {
  if($k){ $v[]=$k['id']; db()->prepare("UPDATE mon_kegiatan SET judul=?,jenis=?,pj=?,lokasi=?,tgl_mulai=?,tgl_selesai=?,anggaran=?,deskripsi=? WHERE id=?")->execute($v); $id=$k['id']; }
  else{ $v[]=user()['id']; db()->prepare("INSERT INTO mon_kegiatan(judul,jenis,pj,lokasi,tgl_mulai,tgl_selesai,anggaran,deskripsi,created_by) VALUES(?,?,?,?,?,?,?,?,?)")->execute($v); $id=db()->lastInsertId(); }
  header("Location: detail.php?id=$id"); exit; } $k=array_merge($k,$_POST); }
$title='Monitoring Kegiatan'; $nav=nav(); include '../shared/layout/header.php'; ?>
<div class="card" style="max-width:640px;margin:auto"><h2><?=isset($k['id'])?'Edit':'Tambah'?> Kegiatan</h2><?php if($msg) echo "<div class='alert'>".e($msg)."</div>"; ?>
<form method="post"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><label>Judul</label><input name="judul" value="<?=e($k['judul']??'')?>" required>
<label>Jenis</label><select name="jenis"><?php foreach(JENIS as $x) echo "<option".(($k['jenis']??'')==$x?' selected':'').">$x</option>"; ?></select>
<label>Penanggung jawab</label><input name="pj" value="<?=e($k['pj']??'')?>" required><label>Lokasi</label><input name="lokasi" value="<?=e($k['lokasi']??'')?>">
<label>Tanggal mulai</label><input type="date" name="tgl_mulai" value="<?=e($k['tgl_mulai']??'')?>" required><label>Tanggal selesai</label><input type="date" name="tgl_selesai" value="<?=e($k['tgl_selesai']??'')?>" required>
<label>Anggaran (Rp)</label><input type="number" name="anggaran" min="0" value="<?=e($k['anggaran']??0)?>"><label>Deskripsi</label><textarea name="deskripsi" rows="3"><?=e($k['deskripsi']??'')?></textarea><button class="btn">Simpan</button></form></div>
<?php include '../shared/layout/footer.php';
