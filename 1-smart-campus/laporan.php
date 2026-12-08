<?php require 'inc.php'; require_login(); $adm=in_array(user()['role'],['admin','dosen']);
$q="SELECT l.*,u.nama FROM sc_layanan l JOIN sc_users u ON u.id=l.user_id".($adm?'':' WHERE l.user_id='.(int)user()['id'])." ORDER BY l.id DESC";
$rows=db()->query($q)->fetchAll(); $f=__DIR__.'/../shared/lib/fpdf.php';
if(file_exists($f)){ require $f; $t=fn($s,$n=200)=>(string)iconv('UTF-8','windows-1252//TRANSLIT//IGNORE',mb_strimwidth((string)$s,0,$n,'...'));
 $p=new FPDF('L'); $p->AddPage(); $p->SetFont('Arial','B',14); $p->Cell(0,10,'Laporan Layanan Kampus',0,1,'C');
 $p->SetFont('Arial','',9); $p->Cell(0,6,$t('Dicetak '.date('d-m-Y H:i').' oleh '.user()['nama'].' ('.user()['role'].') | Total '.count($rows).' layanan'),0,1,'C'); $p->Ln(2);
 $p->SetFont('Arial','B',9); foreach([['Tanggal',40],['Pemohon',45],['Jenis',40],['Judul',90],['Status',30]] as $c) $p->Cell($c[1],8,$c[0],1);
 $p->Ln(); $p->SetFont('Arial','',9);
 foreach($rows as $r){ $p->Cell(40,7,$r['created_at'],1); $p->Cell(45,7,$t($r['nama'],26),1); $p->Cell(40,7,$t($r['jenis']),1); $p->Cell(90,7,$t($r['judul'],55),1); $p->Cell(30,7,$t($r['status']),1); $p->Ln(); }
 $p->Output('I','laporan-layanan.pdf'); exit; }
$title='Smart Campus Service'; $nav=nav(); include '../shared/layout/header.php'; ?>
<p>FPDF belum dipasang, memakai mode cetak. <button class="btn" onclick="print()">Cetak / Simpan PDF</button></p>
<table><tr><th>Tanggal</th><th>Pemohon</th><th>Jenis</th><th>Judul</th><th>Status</th></tr>
<?php foreach($rows as $r) echo "<tr><td>".e($r['created_at'])."</td><td>".e($r['nama'])."</td><td>".e($r['jenis'])."</td><td>".e($r['judul'])."</td><td>".e($r['status'])."</td></tr>"; ?></table>
<?php include '../shared/layout/footer.php';
