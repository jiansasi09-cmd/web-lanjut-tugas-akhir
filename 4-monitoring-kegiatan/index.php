<?php require 'inc.php'; require_login(); $all=cari('','',''); $n=count($all);
$sel=fn($s)=>count(array_filter($all,fn($k)=>$k['status']===$s)); $avg=$n?round(array_sum(array_column($all,'progres'))/$n):0;
$lab=array_map(fn($k)=>mb_strimwidth($k['judul'],0,28,'…'),$all); $val=array_map(fn($k)=>(int)$k['progres'],$all);
$jn=array_map(fn($j)=>count(array_filter($all,fn($k)=>$k['jenis']===$j)),JENIS);
$title='Monitoring Kegiatan'; $nav=nav(); include '../shared/layout/header.php'; ?>
<h2>Dashboard</h2>
<div class="grid"><div class="card"><small>Total Kegiatan</small><h1><?=$n?></h1></div><div class="card"><small>Berjalan</small><h1><?=$sel('Berjalan')?></h1></div><div class="card"><small>Selesai</small><h1><?=$sel('Selesai')?></h1></div>
<div class="card"><small>Rata-rata Progres</small><h1><?=$avg?>%</h1><?=bar($avg)?></div></div>
<div class="grid"><div class="card"><h3>Progres per Kegiatan</h3><canvas id="c1"></canvas></div><div class="card"><h3>Kegiatan per Jenis</h3><canvas id="c2"></canvas></div></div>
<div class="card"><h3>Daftar Progres</h3><?php foreach($all as $k) echo "<p><a href='detail.php?id={$k['id']}'>".e($k['judul'])."</a> ".badge_status($k['status'])."</p>".bar($k['progres']); ?></div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
if(window.Chart){
 new Chart(document.getElementById('c1'),{type:'bar',data:{labels:<?=json_encode($lab,JSON_HEX_TAG|JSON_UNESCAPED_UNICODE)?>,datasets:[{label:'Progres (%)',data:<?=json_encode($val)?>,backgroundColor:'#2563eb'}]},options:{indexAxis:'y',scales:{x:{min:0,max:100}}}});
 new Chart(document.getElementById('c2'),{type:'doughnut',data:{labels:<?=json_encode(JENIS)?>,datasets:[{data:<?=json_encode($jn)?>,backgroundColor:['#2563eb','#16a34a','#d97706']}]}});
}
</script><?php bar_js(); include '../shared/layout/footer.php';
