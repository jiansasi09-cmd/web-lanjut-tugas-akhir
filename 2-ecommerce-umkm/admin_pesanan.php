<?php require 'inc.php'; require_login(['admin']); $ST=['Menunggu Pembayaran','Dibayar','Dikirim','Selesai','Dibatalkan'];
if($_SERVER['REQUEST_METHOD']==='POST'){ csrf_check(); $new=in_array($_POST['status'],$ST)?$_POST['status']:null; $id=(int)$_POST['id'];
 if($new){ $pdo=db(); $pdo->beginTransaction(); $s=$pdo->prepare("SELECT status FROM shop_pesanan WHERE id=? FOR UPDATE"); $s->execute([$id]); $old=$s->fetchColumn();
  if($old&&$old!==$new){ if($new==='Dibatalkan') $pdo->prepare("UPDATE shop_produk p JOIN shop_item i ON i.produk_id=p.id SET p.stok=p.stok+i.qty WHERE i.pesanan_id=?")->execute([$id]);
   if($old==='Dibatalkan') $pdo->prepare("UPDATE shop_produk p JOIN shop_item i ON i.produk_id=p.id SET p.stok=GREATEST(0,p.stok-i.qty) WHERE i.pesanan_id=?")->execute([$id]);
   $pdo->prepare("UPDATE shop_pesanan SET status=? WHERE id=?")->execute([$new,$id]); } $pdo->commit(); }
 header('Location: admin_pesanan.php'); exit; }
$rows=db()->query("SELECT o.*,u.nama FROM shop_pesanan o JOIN shop_users u ON u.id=o.user_id ORDER BY o.id DESC")->fetchAll();
$title='Pasar UMKM Lokal'; $nav=nav(); include '../shared/layout/header.php'; ?>
<div class="card"><h2>Kelola Pesanan</h2><div class="table-wrap"><table><tr><th>#</th><th>Pembeli</th><th>Total</th><th>Metode</th><th>Status</th></tr>
<?php foreach($rows as $r): ?><tr><td><?=$r['id']?></td><td><?=e($r['nama'])?></td><td><?=rp($r['total'])?></td><td><?=e($r['metode'])?></td><td><form method="post" style="display:flex;gap:6px"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><input type="hidden" name="id" value="<?=$r['id']?>">
<select name="status" style="margin:0"><?php foreach($ST as $s) echo "<option".($s==$r['status']?' selected':'').">$s</option>"; ?></select><button class="btn">Simpan</button></form></td></tr><?php endforeach; ?></table></div></div>
<?php include '../shared/layout/footer.php';
