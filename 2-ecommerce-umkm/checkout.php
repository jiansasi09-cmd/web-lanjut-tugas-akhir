<?php require 'inc.php'; require_login(); if(!cart()){ header('Location: cart.php'); exit; } $msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){ csrf_check(); $alamat=trim($_POST['alamat']); $metode=in_array($_POST['metode'],['Transfer Bank','E-Wallet','COD'])?$_POST['metode']:'COD';
 $pdo=db(); $pdo->beginTransaction(); try{ $total=0; $rows=[];
  foreach(cart() as $id=>$qty){ $s=$pdo->prepare("SELECT * FROM shop_produk WHERE id=? FOR UPDATE"); $s->execute([$id]); $p=$s->fetch(); if(!$p||$p['stok']<$qty) throw new Exception('Stok '.($p['nama']??'produk').' tidak cukup.'); $rows[]=[$p,$qty]; $total+=$p['harga']*$qty; }
  $pdo->prepare("INSERT INTO shop_pesanan(user_id,total,metode,alamat) VALUES(?,?,?,?)")->execute([user()['id'],$total,$metode,$alamat]); $oid=$pdo->lastInsertId();
  foreach($rows as [$p,$qty]){ $pdo->prepare("INSERT INTO shop_item(pesanan_id,produk_id,qty,harga) VALUES(?,?,?,?)")->execute([$oid,$p['id'],$qty,$p['harga']]); $pdo->prepare("UPDATE shop_produk SET stok=stok-? WHERE id=?")->execute([$qty,$p['id']]); }
  $pdo->commit(); unset($_SESSION['cart']); header("Location: bayar.php?id=$oid"); exit;
 }catch(Exception $x){ $pdo->rollBack(); $msg=$x->getMessage(); } }
$total=0; $ids=implode(',',array_map('intval',array_keys(cart()))); foreach(db()->query("SELECT id,harga FROM shop_produk WHERE id IN ($ids)") as $p) $total+=$p['harga']*cart()[$p['id']];
$title='Pasar UMKM Lokal'; $nav=nav(); include '../shared/layout/header.php'; ?>
<div class="card" style="max-width:520px;margin:auto"><h2>Checkout</h2><?php if($msg) echo "<div class='alert'>".e($msg)."</div>"; ?><p>Total: <strong><?=rp($total)?></strong></p>
<form method="post"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><label>Alamat pengiriman</label><textarea name="alamat" rows="3" required></textarea>
<label>Metode pembayaran</label><select name="metode"><option>Transfer Bank</option><option>E-Wallet</option><option>COD</option></select><button class="btn green">Buat Pesanan</button></form></div>
<?php include '../shared/layout/footer.php';
