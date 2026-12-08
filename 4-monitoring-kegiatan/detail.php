<?php require 'inc.php'; require_login(); $id=(int)($_GET['id']??0); $s=db()->prepare("SELECT * FROM mon_kegiatan WHERE id=?"); $s->execute([$id]); $k=$s->fetch(); if(!$k){ http_response_code(404); exit('Kegiatan tidak ditemukan'); }
$ed=can_edit($k); $msg='';
if($ed&&$_SERVER['REQUEST_METHOD']==='POST'){ csrf_check();
 if(isset($_POST['progres'])){ $msg=ubah_progres($k,(int)$_POST['progres'],trim($_POST['catatan']))?:'Progres diperbarui.'; }
 elseif(isset($_FILES['berkas'])){ $jn=in_array($_POST['jenis'],['Proposal','Laporan','Foto'],true)?$_POST['jenis']:'Laporan'; $msg=simpan_upload($_FILES['berkas'],$id,$jn)?:'Dokumen berhasil diunggah.'; }
 elseif(isset($_POST['hapus_dok'])){ $d=db()->prepare("SELECT * FROM mon_dokumen WHERE id=? AND kegiatan_id=?"); $d->execute([$_POST['hapus_dok'],$id]); if($d=$d->fetch()){ @unlink(__DIR__.'/uploads/'.$d['file']); db()->prepare("DELETE FROM mon_dokumen WHERE id=?")->execute([$d['id']]); $msg='Dokumen dihapus.'; } }
 $s->execute([$id]); $k=$s->fetch(); }
$docs=db()->prepare("SELECT * FROM mon_dokumen WHERE kegiatan_id=? ORDER BY id DESC"); $docs->execute([$id]); $docs=$docs->fetchAll();
$log=db()->prepare("SELECT * FROM mon_log WHERE kegiatan_id=? ORDER BY id"); $log->execute([$id]); $log=$log->fetchAll();
$title='Monitoring Kegiatan'; $nav=nav(); include '../shared/layout/header.php'; ?>
<?php if($msg) echo "<div class='alert'>".e($msg)."</div>"; ?>
<div class="card"><h2><?=e($k['judul'])?></h2><p><?=e($k['jenis'])?> · PJ: <?=e($k['pj'])?> · <?=e($k['lokasi'])?><br><?=e($k['tgl_mulai'])?> s/d <?=e($k['tgl_selesai'])?> · Anggaran <?=rp($k['anggaran'])?> · <?=badge_status($k['status'])?></p><p><?=nl2br(e($k['deskripsi']))?></p><?=bar($k['progres'])?></div>
<?php if($ed): ?><div class="grid"><div class="card"><h3>Update Progres</h3><form method="post"><input type="hidden" name="csrf" value="<?=csrf_token()?>">
<label>Progres: <span id="pv"><?=$k['progres']?></span>%</label><input type="range" name="progres" min="0" max="100" value="<?=$k['progres']?>" oninput="pv.textContent=this.value"><label>Catatan</label><input name="catatan"><button class="btn">Simpan Progres</button></form></div>
<div class="card"><h3>Unggah Dokumen</h3><form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?=csrf_token()?>">
<label>Jenis</label><select name="jenis"><option>Proposal</option><option>Laporan</option><option>Foto</option></select><label>File (PDF/DOC/DOCX/JPG/PNG, maks 5 MB)</label><input type="file" name="berkas" required><button class="btn">Unggah</button></form></div></div><?php endif; ?>
<div class="card"><h3>Dokumen</h3><div class="table-wrap"><table><tr><th>Jenis</th><th>Nama File</th><th>Ukuran</th><th>Diunggah</th><th>Aksi</th></tr>
<?php foreach($docs as $d): ?><tr><td><?=e($d['jenis'])?></td><td><?=e($d['nama_asli'])?></td><td><?=round($d['ukuran']/1024)?> KB</td><td><?=e($d['uploaded_at'])?></td><td><a class="btn" href="unduh.php?id=<?=$d['id']?>">Buka</a>
<?php if($ed): ?><form method="post" style="display:inline"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><button class="btn red" name="hapus_dok" value="<?=$d['id']?>" data-confirm="Hapus dokumen?">Hapus</button></form><?php endif; ?></td></tr><?php endforeach; if(!$docs) echo "<tr><td colspan='5'>Belum ada dokumen.</td></tr>"; ?></table></div></div>
<div class="card"><h3>Riwayat Progres</h3><?php foreach($log as $l) echo "<p>".e($l['created_at'])." — <strong>".(int)$l['progres']."%</strong> ".e($l['catatan'])."</p>"; if(!$log) echo "<p>Belum ada riwayat.</p>"; ?></div>
<?php bar_js(); include '../shared/layout/footer.php';
