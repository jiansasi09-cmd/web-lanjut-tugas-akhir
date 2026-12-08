<?php require 'inc.php'; require_login(); $q=trim($_GET['q']??''); $j=$_GET['jenis']??''; $s=$_GET['status']??''; $d1=$_GET['dari']??''; $d2=$_GET['sampai']??'';
$rows=cari($q,$j,$s,$d1,$d2); $fmt=$_GET['fmt']??''; $cols=[['Judul',70],['Jenis',24],['PJ',36],['Periode',48],['Anggaran',28],['Progres',18],['Status',25],['Dok',15]];
$data=array_map(fn($k)=>[$k['judul'],$k['jenis'],$k['pj'],$k['tgl_mulai'].' s/d '.$k['tgl_selesai'],rp($k['anggaran']),$k['progres'].'%',$k['status'],$k['ndok']],$rows);
if($fmt==='pdf') pdf_table('Rekapitulasi Kegiatan','Dicetak '.date('d-m-Y H:i').' | Total '.count($rows).' kegiatan',$cols,$data,'rekap-kegiatan.pdf');
if($fmt==='xls'){ header('Content-Type: application/vnd.ms-excel; charset=utf-8'); header('Content-Disposition: attachment; filename=rekap-kegiatan.xls'); echo "\xEF\xBB\xBF<table border='1'><tr>"; foreach($cols as $c) echo "<th>".e($c[0])."</th>"; echo "</tr>";
 foreach($data as $r){ echo "<tr>"; foreach($r as $c) echo "<td>".e($c)."</td>"; echo "</tr>"; } echo "</table>"; exit; }
$tot=array_sum(array_column($rows,'anggaran')); $avg=$rows?round(array_sum(array_column($rows,'progres'))/count($rows)):0;
$qs=http_build_query(['q'=>$q,'jenis'=>$j,'status'=>$s,'dari'=>$d1,'sampai'=>$d2]);
$title='Monitoring Kegiatan'; $nav=nav(); include '../shared/layout/header.php'; ?>
<div class="card"><h2>Rekapitulasi & Ekspor</h2><form method="get" class="grid"><input name="q" placeholder="Cari" value="<?=e($q)?>">
<select name="jenis"><option value="">Semua jenis</option><?php foreach(JENIS as $x) echo "<option".($x==$j?' selected':'').">$x</option>"; ?></select>
<select name="status"><option value="">Semua status</option><?php foreach(STATUS as $x) echo "<option".($x==$s?' selected':'').">$x</option>"; ?></select>
<input type="date" name="dari" value="<?=e($d1)?>" title="Mulai dari"><input type="date" name="sampai" value="<?=e($d2)?>" title="Sampai"><button class="btn">Tampilkan</button></form>
<p><a class="btn green" href="?<?=e($qs)?>&fmt=pdf">Ekspor PDF</a> <a class="btn green" href="?<?=e($qs)?>&fmt=xls">Ekspor Excel</a></p></div>
<div class="grid"><div class="card"><small>Jumlah</small><h2><?=count($rows)?></h2></div><div class="card"><small>Total Anggaran</small><h2><?=rp($tot)?></h2></div><div class="card"><small>Rata-rata Progres</small><h2><?=$avg?>%</h2></div></div>
<div class="card"><div class="table-wrap"><table><tr><?php foreach($cols as $c) echo "<th>".e($c[0])."</th>"; ?></tr><?php foreach($data as $r){ echo "<tr>"; foreach($r as $c) echo "<td>".e($c)."</td>"; echo "</tr>"; } ?></table></div></div>
<?php include '../shared/layout/footer.php';
