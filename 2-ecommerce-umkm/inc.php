<?php require __DIR__.'/../shared/auth.php';
const KAT=['Makanan','Minuman','Fashion','Kerajinan'];
const IKON=['Makanan'=>'🍘','Minuman'=>'☕','Fashion'=>'👕','Kerajinan'=>'🧺'];
function rp($n){ return 'Rp '.number_format((float)$n,0,',','.'); }
function cart(){ return $_SESSION['cart']??[]; }
function nav(){ $n=['Katalog'=>'index.php','Keranjang ('.array_sum(cart()).')'=>'cart.php'];
 if(user()){ $n['Pesanan Saya']='pesanan.php'; if(user()['role']==='admin'){ $n['Kelola Produk']='admin.php'; $n['Kelola Pesanan']='admin_pesanan.php'; } } else { $n['Masuk']='login.php'; $n['Daftar']='register.php'; } return $n; }
function kartu($p){ $h="<div class='card'><div style='font-size:48px;text-align:center'>".(IKON[$p['kategori']]??'📦')."</div><small>".e($p['kategori'])."</small><h3>".e($p['nama'])."</h3><p>".e(mb_strimwidth($p['deskripsi'],0,70,'...'))."</p><strong>".rp($p['harga'])."</strong><br><small>Stok: ".(int)$p['stok']."</small><br>";
 $h.=$p['stok']>0?"<form method='post' action='cart.php'><input type='hidden' name='csrf' value='".csrf_token()."'><input type='hidden' name='aksi' value='add'><input type='hidden' name='id' value='".(int)$p['id']."'><button class='btn'>+ Keranjang</button></form>":"<span class='badge bad'>Habis</span>"; return $h."</div>"; }
// Rekomendasi: (1) co-occurrence "yang membeli ini juga membeli", (2) kategori yang sama, (3) terlaris
function rekomendasi($uid,$lim=4){ $pdo=db();
 $s=$pdo->prepare("SELECT DISTINCT i.produk_id FROM shop_item i JOIN shop_pesanan p ON p.id=i.pesanan_id WHERE p.user_id=? AND p.status<>'Dibatalkan'"); $s->execute([(int)$uid]);
 $beli=array_map('intval',$s->fetchAll(PDO::FETCH_COLUMN)); $ex=$beli?implode(',',$beli):'0'; $hasil=[];
 $add=function($rows) use(&$hasil,$lim){ foreach($rows as $r){ if(count($hasil)>=$lim) return; if(!isset($hasil[$r['id']])) $hasil[$r['id']]=$r; } };
 if($beli){
  $add($pdo->query("SELECT p.* FROM shop_item a JOIN shop_item b ON a.pesanan_id=b.pesanan_id AND b.produk_id<>a.produk_id JOIN shop_produk p ON p.id=b.produk_id WHERE a.produk_id IN ($ex) AND b.produk_id NOT IN ($ex) AND p.stok>0 GROUP BY p.id ORDER BY COUNT(*) DESC LIMIT $lim")->fetchAll());
  $add($pdo->query("SELECT * FROM shop_produk WHERE stok>0 AND id NOT IN ($ex) AND kategori IN (SELECT kategori FROM (SELECT DISTINCT kategori FROM shop_produk WHERE id IN ($ex)) k) ORDER BY id DESC LIMIT $lim")->fetchAll()); }
 $add($pdo->query("SELECT p.* FROM shop_produk p LEFT JOIN shop_item i ON i.produk_id=p.id WHERE p.stok>0 AND p.id NOT IN ($ex) GROUP BY p.id ORDER BY COALESCE(SUM(i.qty),0) DESC LIMIT $lim")->fetchAll());
 return array_values($hasil); }
