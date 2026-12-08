<?php require 'inc.php'; require_login(['admin','dosen']); $adm=user()['role']==='admin';
if($_SERVER['REQUEST_METHOD']==='POST'){ csrf_check(); $s=$_POST['status']??''; if(!in_array($s,STATUS,true)){ http_response_code(400); exit('Status tidak valid'); }
 if(!$adm && $s!=='Diproses'){ http_response_code(403); exit('Dosen hanya boleh memproses'); }
 $r=db()->prepare("SELECT user_id,judul,status FROM sc_layanan WHERE id=?"); $r->execute([(int)$_POST['id']]); $r=$r->fetch();
 if($r && !$adm && $r['status']!=='Diajukan'){ http_response_code(403); exit('Dosen hanya dapat memproses layanan berstatus Diajukan'); }
 if($r){ db()->prepare("UPDATE sc_layanan SET status=?,catatan=? WHERE id=?")->execute([$s,trim($_POST['catatan']),$_POST['id']]); notif($r['user_id'],"Status '{$r['judul']}' kini: $s"); } header('Location: kelola.php'); exit; }
$rows=db()->query("SELECT l.*,u.nama FROM sc_layanan l JOIN sc_users u ON u.id=l.user_id ORDER BY l.id DESC")->fetchAll();
$title='Smart Campus Service'; $nav=nav(); include '../shared/layout/header.php'; ?>
<div class="card"><h2>Kelola Layanan</h2><div class="table-wrap"><table><tr><th>Pemohon</th><th>Jenis</th><th>Judul</th><th>Status</th><th>Ubah</th></tr>
<?php foreach($rows as $r): ?><tr><td><?=e($r['nama'])?></td><td><?=e($r['jenis'])?></td><td><?=e($r['judul'])?><br><small><?=e($r['deskripsi'])?></small></td><td><?=badge($r['status'])?></td>
<td><form method="post"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><input type="hidden" name="id" value="<?=$r['id']?>">
<select name="status"><?php foreach($adm?STATUS:['Diproses'] as $s) echo "<option".($s==$r['status']?' selected':'').">$s</option>"; ?></select>
<input name="catatan" placeholder="Catatan" value="<?=e($r['catatan'])?>"><button class="btn"<?=(!$adm&&$r['status']!=='Diajukan')?' disabled title="Sudah ditangani"':''?>>Simpan</button></form></td></tr><?php endforeach; ?></table></div></div>
<?php include '../shared/layout/footer.php';
