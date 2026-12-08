<?php require 'inc.php'; require_login(['admin']);
$M=['barang'=>['Barang','inv_barang',['kode'=>['Kode','text'],'nama'=>['Nama','text'],'kategori_id'=>['Kategori','ref','inv_kategori'],'satuan'=>['Satuan','text'],'stok_min'=>['Stok Minimum','number']]],
'kategori'=>['Kategori','inv_kategori',['nama'=>['Nama','text']]],
'supplier'=>['Supplier','inv_supplier',['nama'=>['Nama','text'],'telp'=>['Telepon','text'],'alamat'=>['Alamat','text']]],
'cabang'=>['Cabang','inv_cabang',['nama'=>['Nama','text'],'alamat'=>['Alamat','text']]]];
$t=$_GET['t']??'barang'; if(!isset($M[$t])) $t='barang'; [$ttl,$tbl,$F]=$M[$t]; $msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){ csrf_check(); try{
 if(isset($_POST['hapus'])){ db()->prepare("DELETE FROM $tbl WHERE id=?")->execute([$_POST['hapus']]); }
 else{ $v=[]; foreach($F as $k=>$_) $v[]=trim($_POST[$k]??'');
  if(!empty($_POST['id'])){ $set=implode(',',array_map(fn($k)=>"$k=?",array_keys($F))); $v[]=$_POST['id']; db()->prepare("UPDATE $tbl SET $set WHERE id=?")->execute($v); }
  else{ db()->prepare("INSERT INTO $tbl(".implode(',',array_keys($F)).") VALUES(".implode(',',array_fill(0,count($F),'?')).")")->execute($v); } }
 header("Location: master.php?t=$t"); exit; }catch(PDOException $x){ $msg='Gagal menyimpan/menghapus: data sedang dipakai atau kode sudah ada.'; } }
$edit=[]; if(isset($_GET['edit'])){ $s=db()->prepare("SELECT * FROM $tbl WHERE id=?"); $s->execute([$_GET['edit']]); $edit=$s->fetch()?:[]; }
$refs=[]; foreach($F as $k=>$f) if($f[1]==='ref') $refs[$k]=db()->query("SELECT id,nama FROM {$f[2]}")->fetchAll(PDO::FETCH_KEY_PAIR);
$rows=db()->query("SELECT * FROM $tbl ORDER BY id DESC")->fetchAll();
$title='Inventori & Gudang'; $nav=nav(); include '../shared/layout/header.php'; ?>
<div class="card"><h2>Master Data</h2><p><?php foreach($M as $k=>$m) echo "<a class='btn".($k==$t?'':' green')."' href='?t=$k'>{$m[0]}</a> "; ?></p>
<?php if($msg) echo "<div class='alert'>".e($msg)."</div>"; ?>
<form method="post"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><input type="hidden" name="id" value="<?=e($edit['id']??'')?>">
<?php foreach($F as $k=>$f): ?><label><?=$f[0]?></label>
<?php if($f[1]==='ref'): ?><select name="<?=$k?>"><?php opts($f[2],$edit[$k]??null); ?></select>
<?php else: ?><input name="<?=$k?>" type="<?=$f[1]?>" value="<?=e($edit[$k]??'')?>" required><?php endif; endforeach; ?>
<button class="btn"><?=$edit?'Update':'Tambah'?> <?=$ttl?></button></form></div>
<div class="card"><div class="table-wrap"><table><tr><?php foreach($F as $f) echo "<th>{$f[0]}</th>"; ?><th>Aksi</th></tr>
<?php foreach($rows as $r): ?><tr><?php foreach($F as $k=>$f) echo "<td>".e($f[1]==='ref'?($refs[$k][$r[$k]]??'-'):$r[$k])."</td>"; ?>
<td><a class="btn" href="?t=<?=$t?>&edit=<?=$r['id']?>">Edit</a>
<form method="post" style="display:inline"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><button class="btn red" name="hapus" value="<?=$r['id']?>" data-confirm="Hapus data ini?">Hapus</button></form></td></tr><?php endforeach; ?></table></div></div>
<?php include '../shared/layout/footer.php';
