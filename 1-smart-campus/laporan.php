<?php require 'inc.php'; require_login(); $adm=in_array(user()['role'],['admin','dosen']);
$q="SELECT l.*,u.nama FROM sc_layanan l JOIN sc_users u ON u.id=l.user_id".($adm?'':' WHERE l.user_id='.(int)user()['id'])." ORDER BY l.id DESC";
$rows=db()->query($q)->fetchAll(); $f=__DIR__.'/../shared/lib/fpdf.php';
if(file_exists($f)){ require $f;
 $t=fn($s)=>iconv('UTF-8','windows-1252//TRANSLIT//IGNORE',preg_replace('/\s+/',' ',(string)$s));
 $cols=[['Tanggal',28],['Pemohon',32],['Jenis',32],['Judul',70],['Deskripsi',85],['Status',25]];
 $p=new FPDF('L','mm','A4'); $p->SetMargins(10,10,10); $p->SetAutoPageBreak(false); $p->AddPage();
 $head=function() use($p,$cols){ $p->SetFont('Arial','B',9); $p->SetFillColor(220,230,250); foreach($cols as $c) $p->Cell($c[1],8,$c[0],1,0,'L',true); $p->Ln(); $p->SetFont('Arial','',8); };
 $lines=function($w,$txt) use($p){ $n=1;$cur=''; foreach(explode(' ',$txt) as $word){ $try=$cur===''?$word:$cur.' '.$word;
   if($p->GetStringWidth($try)>$w-3 && $cur!==''){ $n++; $cur=$word; } else $cur=$try; } return $n+(int)floor($p->GetStringWidth($cur)/max(1,$w-3)); };
 $p->SetFont('Arial','B',14); $p->Cell(0,10,'Laporan Layanan Kampus',0,1,'C'); $p->SetFont('Arial','',8);
 $p->Cell(0,5,'Dicetak: '.date('d-m-Y H:i').'   |   Total: '.count($rows).' pengajuan',0,1,'C'); $p->Ln(2); $head();
 foreach($rows as $r){
  $cells=[$r['created_at'],$r['nama'],$r['jenis'],$r['judul'],$r['deskripsi'],$r['status']]; $cells=array_map($t,$cells);
  $n=1; foreach($cells as $i=>$c) $n=max($n,$lines($cols[$i][1],$c)); $h=$n*5+2;
  if($p->GetY()+$h>195){ $p->AddPage(); $head(); }
  $x=$p->GetX(); $y=$p->GetY();
  foreach($cells as $i=>$c){ $w=$cols[$i][1]; $p->Rect($x,$y,$w,$h); $p->SetXY($x,$y+1); $p->MultiCell($w,5,$c,0,'L'); $x+=$w; $p->SetXY($x,$y); }
  $p->SetXY(10,$y+$h);
 }
 $p->Output('I','laporan-layanan.pdf'); exit; }
$title='Laporan'; include '../shared/layout/header.php'; ?>
<p>FPDF belum dipasang, memakai mode cetak. <button class="btn" onclick="print()">Cetak / Simpan PDF</button></p>
<table><tr><th>Tanggal</th><th>Pemohon</th><th>Jenis</th><th>Judul</th><th>Deskripsi</th><th>Status</th></tr>
<?php foreach($rows as $r) echo "<tr><td>".e($r['created_at'])."</td><td>".e($r['nama'])."</td><td>".e($r['jenis'])."</td><td>".e($r['judul'])."</td><td>".e($r['deskripsi'])."</td><td>".e($r['status'])."</td></tr>"; ?></table>
<?php include '../shared/layout/footer.php';
