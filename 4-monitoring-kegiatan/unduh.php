<?php require 'inc.php'; require_login(); $s=db()->prepare("SELECT * FROM mon_dokumen WHERE id=?"); $s->execute([(int)($_GET['id']??0)]); $d=$s->fetch();
$path=$d?__DIR__.'/uploads/'.basename($d['file']):''; if(!$d||!is_file($path)){ http_response_code(404); exit('File tidak ditemukan'); }
$ext=strtolower(pathinfo($d['file'],PATHINFO_EXTENSION)); $mime=['pdf'=>'application/pdf','jpg'=>'image/jpeg','jpeg'=>'image/jpeg','png'=>'image/png','doc'=>'application/msword','docx'=>'application/vnd.openxmlformats-officedocument.wordprocessingml.document'][$ext]??'application/octet-stream';
header('Content-Type: '.$mime); header('X-Content-Type-Options: nosniff'); header('Content-Length: '.filesize($path));
header('Content-Disposition: '.(in_array($ext,['pdf','jpg','jpeg','png'])?'inline':'attachment').'; filename="'.str_replace('"','',$d['nama_asli']).'"'); readfile($path);
