<?php require 'inc.php'; require_login(); $st=db()->prepare("SELECT * FROM sc_layanan WHERE user_id=? ORDER BY id DESC"); $st->execute([user()['id']]);
$title='Smart Campus Service'; $nav=nav(); include '../shared/layout/header.php'; ?>
<div class="card"><h2>Tracking Layanan Saya</h2><div class="table-wrap"><table id="tb"><tr><th>Tanggal</th><th>Jenis</th><th>Judul</th><th>Status</th><th>Catatan</th></tr>
<?php foreach($st as $r): ?><tr><td><?=e($r['created_at'])?></td><td><?=e($r['jenis'])?></td><td><?=e($r['judul'])?></td><td><?=badge($r['status'])?></td><td><?=e($r['catatan'])?></td></tr><?php endforeach; ?></table></div></div>
<script>poll('api.php?aksi=notif',5000,d=>{if(d.length){d.forEach(m=>toast(m));setTimeout(()=>location.reload(),1500);}});</script>
<?php include '../shared/layout/footer.php';
