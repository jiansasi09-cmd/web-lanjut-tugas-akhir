<?php require 'inc.php'; require_login(['admin']); $msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){ csrf_check(); try{
 if(isset($_POST['hapus'])) db()->prepare("DELETE FROM shop_produk WHERE id=?")->execute([$_POST['hapus']]);
 else{ $v=[trim($_POST['nama']),in_array($_POST['kategori'],KAT)?$_POST['kategori']:KAT[0],trim($_POST['deskripsi']),max(0,(int)$_POST['harga']),max(0,(int)$_POST['stok'])];
  if(!empty($_POST['id'])){ $v[]=$_POST['id']; db()->prepare("UPDATE shop_produk SET nama=?,kategori=?,deskripsi=?,harga=?,stok=? WHERE id=?")->execute($v); }
  else db()->prepare("INSERT INTO shop_produk(nama,kategori,deskripsi,harga,stok) VALUES(?,?,?,?,?)")->execute($v); }
 header('Location: admin.php'); exit; }catch(PDOException $x){ $msg='Produk sudah pernah dipesan, tidak bisa dihapus. Set stok ke 0 saja.'; } }
$ed=[]; if(isset($_GET['edit'])){ $s=db()->prepare("SELECT * FROM shop_produk WHERE id=?"); $s->execute([$_GET['edit']]); $ed=$s->fetch()?:[]; }
$rows=db()->query("SELECT * FROM shop_produk ORDER BY id DESC")->fetchAll();
$title='Pasar UMKM Lokal'; $nav=nav(); include '../shared/layout/header.php'; ?>
<div class="card"><h2>Kelola Produk & Stok</h2><?php if($msg) echo "<div class='alert'>".e($msg)."</div>"; ?>
<form method="post"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><input type="hidden" name="id" value="<?=e($ed['id']??'')?>">
<label>Nama</label><input name="nama" value="<?=e($ed['nama']??'')?>" required><label>Kategori</label><select name="kategori"><?php foreach(KAT as $c) echo "<option".(($ed['kategori']??'')==$c?' selected':'').">$c</option>"; ?></select>
<label>Deskripsi</label><textarea name="deskripsi" rows="2"><?=e($ed['deskripsi']??'')?></textarea><label>Harga (Rp)</label><input type="number" name="harga" value="<?=e($ed['harga']??'')?>" required><label>Stok</label><input type="number" name="stok" value="<?=e($ed['stok']??'')?>" required>
<button class="btn"><?=$ed?'Update':'Tambah'?> Produk</button></form></div>
<div class="card"><div class="table-wrap"><table><tr><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
<?php foreach($rows as $r): ?><tr><td><?=e($r['nama'])?></td><td><?=e($r['kategori'])?></td><td><?=rp($r['harga'])?></td><td><?=(int)$r['stok']?></td><td><a class="btn" href="?edit=<?=$r['id']?>">Edit</a>
<form method="post" style="display:inline"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><button class="btn red" name="hapus" value="<?=$r['id']?>" data-confirm="Hapus produk?">Hapus</button></form></td></tr><?php endforeach; ?></table></div></div>
<?php include '../shared/layout/footer.php';
