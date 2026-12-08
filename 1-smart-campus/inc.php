<?php
require __DIR__.'/../shared/auth.php';
const JENIS=['Surat Keterangan','Permohonan Data','Keluhan','Lainnya'];
const STATUS=['Diajukan','Diproses','Selesai','Ditolak'];
function nav(){ $r=user()['role']; $n=['Dashboard'=>'index.php'];
 if($r!=='admin'){ $n['Layanan Saya']='layanan.php'; $n['Ajukan']='ajukan.php'; }
 if(in_array($r,['admin','dosen'])) $n['Kelola']='kelola.php'; $n['Laporan PDF']='laporan.php'; return $n; }
function badge($s){ $c=['Diajukan'=>'warn','Diproses'=>'','Selesai'=>'ok','Ditolak'=>'bad'][$s]??''; return "<span class='badge $c'>".e($s)."</span>"; }
function notif($uid,$msg){ db()->prepare("INSERT INTO sc_notif(user_id,pesan) VALUES(?,?)")->execute([$uid,$msg]); }
