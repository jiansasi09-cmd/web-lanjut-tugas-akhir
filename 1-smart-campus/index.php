<?php require 'inc.php'; require_login(); $u=user(); $adm=in_array($u['role'],['admin','dosen']);
$w=$adm?'':' WHERE user_id='.(int)$u['id'];
$st=db()->query("SELECT status,COUNT(*) n FROM sc_layanan$w GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);
$tot=array_sum($st)?:1; $jn=db()->query("SELECT jenis,COUNT(*) n FROM sc_layanan$w GROUP BY jenis")->fetchAll(PDO::FETCH_KEY_PAIR); $title='Smart Campus Service'; $nav=nav(); include '../shared/layout/header.php'; ?>
<h2>Dashboard (<?=e(ucfirst($u['role']))?>)</h2>
<div class="grid"><?php foreach(['Diajukan','Diproses','Selesai','Ditolak'] as $s): $n=$st[$s]??0; ?>
<div class="card"><small><?=$s?></small><h1><?=$n?></h1><div class="bar"><div style="width:<?=round($n/$tot*100)?>%"></div></div></div><?php endforeach; ?></div>
<div class="card"><h3>Layanan per Jenis (total <?=array_sum($st)?>)</h3><?php foreach(JENIS as $j): $n=$jn[$j]??0; ?>
<p style="margin:8px 0 0"><?=e($j)?> <small>(<?=$n?>)</small></p><div class="bar"><div style="width:<?=round($n/$tot*100)?>%"></div></div><?php endforeach; ?></div>
<script>poll('api.php?aksi=notif',5000,d=>d.forEach(m=>toast(m)));</script>
<?php include '../shared/layout/footer.php';
