<?php require 'inc.php';
if($_SERVER['REQUEST_METHOD']==='POST'){ csrf_check(); $id=(int)$_POST['id']; $c=$_SESSION['cart']??[];
 $s=db()->prepare("SELECT stok FROM shop_produk WHERE id=?"); $s->execute([$id]); $stok=$s->fetchColumn();
 switch($_POST['aksi']??''){ case 'add': if($stok!==false&&$stok>0) $c[$id]=min((int)$stok,($c[$id]??0)+1); break; case 'set': if((int)$_POST['qty']>0&&$stok!==false) $c[$id]=min((int)$stok,(int)$_POST['qty']); else unset($c[$id]); break; case 'del': unset($c[$id]); }
 $_SESSION['cart']=$c; header('Location: cart.php'); exit; }
$items=[]; $total=0; if(cart()){ $ids=implode(',',array_map('intval',array_keys(cart()))); foreach(db()->query("SELECT * FROM shop_produk WHERE id IN ($ids)") as $p){ $p['qty']=min(cart()[$p['id']],max(1,$p['stok'])); $p['sub']=$p['qty']*$p['harga']; $total+=$p['sub']; $items[]=$p; } }
$title='Pasar UMKM Lokal'; $nav=nav(); include '../shared/layout/header.php'; ?>
<div class="card"><h2>Keranjang Belanja</h2>
<?php if(!$items): ?><p>Keranjang kosong. <a href="index.php">Lihat katalog</a></p><?php else: ?><div class="table-wrap"><table><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th></th></tr>
<?php foreach($items as $p): ?><tr><td><?=e($p['nama'])?></td><td><?=rp($p['harga'])?></td>
<td><form method="post" style="display:flex;gap:6px"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><input type="hidden" name="aksi" value="set"><input type="hidden" name="id" value="<?=$p['id']?>"><input type="number" name="qty" min="0" max="<?=$p['stok']?>" value="<?=$p['qty']?>" style="width:80px;margin:0"><button class="btn">Ubah</button></form></td>
<td><?=rp($p['sub'])?></td><td><form method="post"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><input type="hidden" name="aksi" value="del"><input type="hidden" name="id" value="<?=$p['id']?>"><button class="btn red">Hapus</button></form></td></tr><?php endforeach; ?></table></div>
<h3>Total: <?=rp($total)?></h3><a class="btn green" href="checkout.php">Checkout</a><?php endif; ?></div>
<?php include '../shared/layout/footer.php';
