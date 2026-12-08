<?php require 'inc.php'; require_login(); $s=db()->prepare("SELECT * FROM shop_pesanan WHERE user_id=? ORDER BY id DESC"); $s->execute([user()['id']]); $os=$s->fetchAll();
$it=db()->prepare("SELECT i.*,p.nama FROM shop_item i JOIN shop_produk p ON p.id=i.produk_id WHERE i.pesanan_id=?");
$title='Pasar UMKM Lokal'; $nav=nav(); include '../shared/layout/header.php'; ?>
<h2>Pesanan Saya</h2><?php foreach($os as $o): $it->execute([$o['id']]); ?>
<div class="card"><strong>#<?=$o['id']?></strong> · <?=e($o['created_at'])?> · <span class="badge"><?=e($o['status'])?></span> · <?=rp($o['total'])?>
<ul><?php foreach($it as $i) echo "<li>".e($i['nama'])." × ".(int)$i['qty']."</li>"; ?></ul>
<?php if($o['status']==='Menunggu Pembayaran') echo "<a class='btn green' href='bayar.php?id={$o['id']}'>Bayar</a>"; ?></div><?php endforeach; if(!$os) echo "<p>Belum ada pesanan.</p>"; ?>
<?php include '../shared/layout/footer.php';
