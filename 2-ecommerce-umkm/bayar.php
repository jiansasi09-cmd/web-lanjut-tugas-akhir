<?php require 'inc.php'; require_login(); $id=(int)($_GET['id']??0);
$s=db()->prepare("SELECT * FROM shop_pesanan WHERE id=? AND user_id=?"); $s->execute([$id,user()['id']]); $o=$s->fetch(); if(!$o){ http_response_code(404); exit('Pesanan tidak ditemukan'); }
if($_SERVER['REQUEST_METHOD']==='POST'){ csrf_check(); db()->prepare("UPDATE shop_pesanan SET status='Dibayar' WHERE id=? AND status='Menunggu Pembayaran'")->execute([$id]); header("Location: bayar.php?id=$id"); exit; }
$title='Pasar UMKM Lokal'; $nav=nav(); include '../shared/layout/header.php'; ?>
<div class="card" style="max-width:520px;margin:auto"><h2>Pesanan #<?=$o['id']?></h2><p>Total: <strong><?=rp($o['total'])?></strong><br>Metode: <?=e($o['metode'])?><br>Status: <span class="badge"><?=e($o['status'])?></span></p>
<?php if($o['status']==='Menunggu Pembayaran'): ?><p>Kode pembayaran (simulasi): <strong>8801<?=str_pad($o['id'],6,'0',STR_PAD_LEFT)?></strong></p>
<form method="post"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><button class="btn green">Simulasikan Pembayaran Berhasil</button></form>
<?php else: ?><div class="alert">Pembayaran tercatat. Terima kasih!</div><a class="btn" href="pesanan.php">Lihat Pesanan Saya</a><?php endif; ?></div>
<?php include '../shared/layout/footer.php';
