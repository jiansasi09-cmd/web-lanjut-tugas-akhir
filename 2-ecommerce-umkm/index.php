<?php require 'inc.php'; $q=trim($_GET['q']??''); $k=$_GET['kategori']??''; $o=$_GET['urut']??'terbaru';
$w=['1=1']; $a=[]; if($q!==''){ $w[]='(nama LIKE ? OR deskripsi LIKE ?)'; $a[]="%$q%"; $a[]="%$q%"; } if(in_array($k,KAT)){ $w[]='kategori=?'; $a[]=$k; }
$ord=['murah'=>'harga ASC','mahal'=>'harga DESC','terbaru'=>'id DESC'][$o]??'id DESC';
$s=db()->prepare("SELECT * FROM shop_produk WHERE ".implode(' AND ',$w)." ORDER BY $ord"); $s->execute($a); $prod=$s->fetchAll();
$rek=rekomendasi(user()['id']??0);
$title='Pasar UMKM Lokal'; $nav=nav(); include '../shared/layout/header.php'; ?>
<div class="card"><form method="get" class="grid"><input name="q" placeholder="Cari produk..." value="<?=e($q)?>">
<select name="kategori"><option value="">Semua kategori</option><?php foreach(KAT as $c) echo "<option".($c==$k?' selected':'').">".e($c)."</option>"; ?></select>
<select name="urut"><option value="terbaru">Terbaru</option><option value="murah"<?=$o=='murah'?' selected':''?>>Termurah</option><option value="mahal"<?=$o=='mahal'?' selected':''?>>Termahal</option></select>
<button class="btn">Cari</button></form></div>
<?php if($rek): ?><h2><?=user()?'Rekomendasi untuk Anda':'Produk Terlaris'?></h2><div class="grid"><?php foreach($rek as $p) echo kartu($p); ?></div><?php endif; ?>
<h2>Semua Produk (<?=count($prod)?>)</h2><div class="grid"><?php foreach($prod as $p) echo kartu($p); if(!$prod) echo "<p>Produk tidak ditemukan.</p>"; ?></div>
<?php include '../shared/layout/footer.php';
