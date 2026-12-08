<?php require 'inc.php'; require_login(); $sc=scope(); $msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){ csrf_check();
 $tipe=$_POST['tipe']==='keluar'?'keluar':'masuk'; $cab=(int)($sc?:$_POST['cabang_id']); $brg=(int)$_POST['barang_id']; $qty=(int)$_POST['qty']; $sup=$tipe==='masuk'&&$_POST['supplier_id']?(int)$_POST['supplier_id']:null;
 if($qty<=0){ $msg='Jumlah harus lebih dari 0.'; } else { $pdo=db(); $pdo->beginTransaction(); try{
  $pdo->prepare("INSERT IGNORE INTO inv_stok(cabang_id,barang_id,qty) VALUES(?,?,0)")->execute([$cab,$brg]);
  $s=$pdo->prepare("SELECT qty FROM inv_stok WHERE cabang_id=? AND barang_id=? FOR UPDATE"); $s->execute([$cab,$brg]); $cur=(int)$s->fetchColumn();
  if($tipe==='keluar'&&$cur<$qty) throw new Exception("Stok tidak cukup (tersedia $cur).");
  $new=$tipe==='masuk'?$cur+$qty:$cur-$qty;
  $pdo->prepare("UPDATE inv_stok SET qty=? WHERE cabang_id=? AND barang_id=?")->execute([$new,$cab,$brg]);
  $pdo->prepare("INSERT INTO inv_transaksi(tipe,cabang_id,barang_id,supplier_id,qty,keterangan,user_id) VALUES(?,?,?,?,?,?,?)")->execute([$tipe,$cab,$brg,$sup,$qty,trim($_POST['keterangan']),user()['id']]);
  $pdo->commit(); $msg="Transaksi $tipe berhasil. Stok sekarang: $new"; }catch(Exception $x){ $pdo->rollBack(); $msg=$x->getMessage(); } } }
$list=db()->query("SELECT t.*,c.nama cabang,b.nama barang FROM inv_transaksi t JOIN inv_cabang c ON c.id=t.cabang_id JOIN inv_barang b ON b.id=t.barang_id".($sc?" WHERE t.cabang_id=".(int)$sc:"")." ORDER BY t.id DESC LIMIT 20")->fetchAll();
$title='Inventori & Gudang'; $nav=nav(); include '../shared/layout/header.php'; ?>
<div class="card"><h2>Transaksi Barang</h2><?php if($msg) echo "<div class='alert'>".e($msg)."</div>"; ?>
<form method="post"><input type="hidden" name="csrf" value="<?=csrf_token()?>">
<label>Jenis</label><select name="tipe"><option value="masuk">Barang Masuk (receiving)</option><option value="keluar">Barang Keluar (picking/penjualan)</option></select>
<?php if(!$sc): ?><label>Cabang</label><select name="cabang_id"><?php opts('inv_cabang'); ?></select><?php endif; ?>
<label>Barang</label><select name="barang_id"><?php opts('inv_barang'); ?></select>
<label>Jumlah</label><input name="qty" type="number" min="1" required>
<label>Supplier (untuk barang masuk)</label><select name="supplier_id"><option value="">-</option><?php opts('inv_supplier'); ?></select>
<label>Keterangan</label><input name="keterangan"><button class="btn">Simpan</button></form></div>
<div class="card"><h3>20 Transaksi Terakhir</h3><div class="table-wrap"><table><tr><th>Waktu</th><th>Tipe</th><th>Cabang</th><th>Barang</th><th>Qty</th><th>Ket</th></tr>
<?php foreach($list as $r) echo "<tr><td>".e($r['created_at'])."</td><td><span class='badge ".($r['tipe']==='masuk'?'ok':'warn')."'>".e($r['tipe'])."</span></td><td>".e($r['cabang'])."</td><td>".e($r['barang'])."</td><td>".(int)$r['qty']."</td><td>".e($r['keterangan'])."</td></tr>"; ?></table></div></div>
<?php include '../shared/layout/footer.php';
