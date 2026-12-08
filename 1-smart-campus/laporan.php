<?php require 'inc.php'; require_login(); $adm=in_array(user()['role'],['admin','dosen']);
$q="SELECT l.*,u.nama FROM sc_layanan l JOIN sc_users u ON u.id=l.user_id".($adm?'':' WHERE l.user_id='.(int)user()['id'])." ORDER BY l.id DESC";
$rows=db()->query($q)->fetchAll(); $f=__DIR__.'/../shared/lib/fpdf.php';
if(file_exists($f)){ require $f; $p=new FPDF('L'); $p->AddPage(); $p->SetFont('Arial','B',14); $p->Cell(0,10,'Laporan Layanan Kampus',0,1,'C');
 $p->SetFont('Arial','B',9); foreach([['Tanggal',40],['Pemohon',45],['Jenis',40],['Judul',90],['Status',30]] as $c) $p->Cell($c[1],8,$c[0],1);
 $p->Ln(); $p->SetFont('Arial','',9);
 foreach($rows as $r){ $p->Cell(40,7,$r['created_at'],1); $p->Cell(45,7,substr($r['nama'],0,24),1); $p->Cell(40,7,$r['jenis'],1); $p->Cell(90,7,substr($r['judul'],0,50),1); $p->Cell(30,7,$r['status'],1); $p->Ln(); }
 $p->Output('I','laporan-layanan.pdf'); exit; }
$title='Laporan'; include '../shared/layout/header.php'; ?>
<p>FPDF belum dipasang, memakai mode cetak. <button class="btn" onclick="print()">Cetak / Simpan PDF</button></p>
<table><tr><th>Tanggal</th><th>Pemohon</th><th>Jenis</th><th>Judul</th><th>Status</th></tr>
<?php foreach($rows as $r) echo "<tr><td>".e($r['created_at'])."</td><td>".e($r['nama'])."</td><td>".e($r['jenis'])."</td><td>".e($r['judul'])."</td><td>".e($r['status'])."</td></tr>"; ?></table>
<?php include '../shared/layout/footer.php';
