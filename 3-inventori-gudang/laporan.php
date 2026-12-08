<?php require 'inc.php'; require_login(); $sc=scope(); $cab=$sc?:($_GET['cabang']??'all'); $kons=$cab==='all';
$d1=$_GET['dari']??date('Y-m-01'); $d2=$_GET['sampai']??date('Y-m-d');
if($kons) $rows=db()->query("SELECT 'Konsolidasi' cabang,b.kode,b.nama,b.satuan,b.stok_min,COALESCE(SUM(s.qty),0) qty FROM inv_barang b LEFT JOIN inv_stok s ON s.barang_id=b.id GROUP BY b.id ORDER BY b.nama")->fetchAll();
else $rows=stok_rows((int)$cab);
if(isset($_GET['csv'])){ header('Content-Type: text/csv'); header('Content-Disposition: attachment; filename=laporan-stok.csv'); $o=fopen('php://output','w'); fwrite($o,"\xEF\xBB\xBF");
 fputcsv($o,['Cabang','Kode','Barang','Satuan','Stok','Stok Min']); foreach($rows as $r) fputcsv($o,[$r['cabang'],$r['kode'],$r['nama'],$r['satuan'],$r['qty'],$r['stok_min']]); exit; }
$rk=db()->prepare("SELECT c.nama,COUNT(t.id) n,COALESCE(SUM(IF(t.tipe='masuk',t.qty,0)),0) masuk,COALESCE(SUM(IF(t.tipe='keluar',t.qty,0)),0) keluar FROM inv_cabang c LEFT JOIN inv_transaksi t ON t.cabang_id=c.id AND DATE(t.created_at) BETWEEN ? AND ?".($kons?"":" WHERE c.id=".(int)$cab)." GROUP BY c.id ORDER BY c.nama");
$rk->execute([$d1,$d2]); $rk=$rk->fetchAll();
$title='Inventori & Gudang'; $nav=nav(); include '../shared/layout/header.php'; ?>
<div class="card"><h2>Laporan <?=$kons?'Konsolidasi (Semua Cabang)':'per Cabang'?></h2>
<form method="get"><?php if(!$sc): ?><label>Cabang</label><select name="cabang"><?php opts('inv_cabang',$cab,true); ?></select><?php endif; ?>
<label>Dari</label><input type="date" name="dari" value="<?=e($d1)?>"><label>Sampai</label><input type="date" name="sampai" value="<?=e($d2)?>">
<button class="btn">Tampilkan</button> <a class="btn green" href="?<?=e(http_build_query(['cabang'=>$cab,'csv'=>1]))?>">Ekspor Excel/CSV</a> <button type="button" class="btn" onclick="print()">Cetak / PDF</button></form></div>
<div class="card"><h3>Posisi Stok</h3><div class="table-wrap"><table><tr><th>Cabang</th><th>Kode</th><th>Barang</th><th>Stok</th><th>Min</th></tr>
<?php foreach($rows as $r) echo "<tr><td>".e($r['cabang'])."</td><td>".e($r['kode'])."</td><td>".e($r['nama'])."</td><td>".(int)$r['qty']." ".e($r['satuan'])."</td><td>".(int)$r['stok_min']."</td></tr>"; ?></table></div></div>
<div class="card"><h3>Rekap Transaksi <?=e($d1)?> s/d <?=e($d2)?></h3><div class="table-wrap"><table><tr><th>Cabang</th><th>Jumlah Transaksi</th><th>Total Masuk</th><th>Total Keluar</th></tr>
<?php foreach($rk as $r) echo "<tr><td>".e($r['nama'])."</td><td>".(int)$r['n']."</td><td>".(int)$r['masuk']."</td><td>".(int)$r['keluar']."</td></tr>"; ?></table></div></div>
<?php include '../shared/layout/footer.php';
