<?php require 'inc.php'; header('Content-Type: application/json'); if(!user()){echo '[]';exit;}
$sc=scope(); $cab=$sc?:(($_GET['cabang']??'')!==''&&$_GET['cabang']!=='all'?(int)$_GET['cabang']:null);
$r=stok_rows($cab); if(($_GET['aksi']??'')==='kritis') $r=array_values(array_filter($r,fn($x)=>$x['qty']<=$x['stok_min']));
echo json_encode($r);
