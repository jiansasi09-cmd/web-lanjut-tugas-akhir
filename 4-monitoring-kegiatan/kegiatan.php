<?php require 'inc.php'; require_login();
if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['hapus'])){ csrf_check(); $s=db()->prepare("SELECT * FROM mon_kegiatan WHERE id=?"); $s->execute([$_POST['hapus']]); $k=$s->fetch();
 if($k&&can_edit($k)){ foreach(db()->query("SELECT file FROM mon_dokumen WHERE kegiatan_id=".(int)$k['id']) as $d) @unlink(__DIR__.'/uploads/'.$d['file']);
  foreach(['mon_dokumen','mon_log'] as $t) db()->prepare("DELETE FROM $t WHERE kegiatan_id=?")->execute([$k['id']]); db()->prepare("DELETE FROM mon_kegiatan WHERE id=?")->execute([$k['id']]); }
 header('Location: kegiatan.php'); exit; }
$q=trim($_GET['q']??''); $j=$_GET['jenis']??''; $s=$_GET['status']??''; $rows=cari($q,$j,$s);
$title='Monitoring Kegiatan'; $nav=nav(); include '../shared/layout/header.php'; ?>
<div class="card"><h2>Data Kegiatan</h2><form method="get" class="grid"><input name="q" placeholder="Cari judul/PJ" value="<?=e($q)?>">
<select name="jenis"><option value="">Semua jenis</option><?php foreach(JENIS as $x) echo "<option".($x==$j?' selected':'').">$x</option>"; ?></select>
<select name="status"><option value="">Semua status</option><?php foreach(STATUS as $x) echo "<option".($x==$s?' selected':'').">$x</option>"; ?></select><button class="btn">Filter</button></form></div>
<div class="card"><div class="table-wrap"><table><tr><th>Judul</th><th>Jenis</th><th>PJ</th><th>Periode</th><th>Progres</th><th>Status</th><th>Dok</th><th>Aksi</th></tr>
<?php foreach($rows as $k): ?><tr><td><a href="detail.php?id=<?=$k['id']?>"><?=e($k['judul'])?></a></td><td><?=e($k['jenis'])?></td><td><?=e($k['pj'])?></td><td><?=e($k['tgl_mulai'])?> s/d <?=e($k['tgl_selesai'])?></td><td style="min-width:120px"><?=bar($k['progres'])?></td><td><?=badge_status($k['status'])?></td><td><?=(int)$k['ndok']?></td>
<td><?php if(can_edit($k)): ?><a class="btn" href="form.php?id=<?=$k['id']?>">Edit</a> <form method="post" style="display:inline"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><button class="btn red" name="hapus" value="<?=$k['id']?>" data-confirm="Hapus kegiatan beserta dokumennya?">Hapus</button></form><?php endif; ?></td></tr><?php endforeach; ?></table></div></div>
<?php bar_js(); include '../shared/layout/footer.php';
