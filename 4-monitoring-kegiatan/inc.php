<?php require __DIR__.'/../shared/auth.php';
const JENIS=['Pelatihan','Penelitian','Pengabdian']; const STATUS=['Direncanakan','Berjalan','Selesai','Tertunda'];
function nav(){ return ['Dashboard'=>'index.php','Kegiatan'=>'kegiatan.php','Tambah'=>'form.php','Rekap & Ekspor'=>'rekap.php']; }
function can_edit($k){ return user()['role']==='admin'||(int)$k['created_by']===(int)user()['id']; }
function badge_status($s){ $c=['Selesai'=>'ok','Berjalan'=>'','Tertunda'=>'bad','Direncanakan'=>'warn'][$s]??''; return "<span class='badge $c'>".e($s)."</span>"; }
function bar($v){ $v=max(0,min(100,(int)$v)); return "<div class='bar'><div data-w='$v' style='width:$v%;transition:width 1s'></div></div><small>$v%</small>"; }
function bar_js(){ echo "<script>document.querySelectorAll('.bar>div[data-w]').forEach(b=>{b.style.width='0';requestAnimationFrame(()=>requestAnimationFrame(()=>b.style.width=b.dataset.w+'%'));});</script>"; }
function rp($n){ return 'Rp '.number_format((float)$n,0,',','.'); }
function cari($q,$j,$s,$d1='',$d2=''){ $w=['1=1'];$a=[];
 if($q!==''){$w[]='(k.judul LIKE ? OR k.pj LIKE ?)';$a[]="%$q%";$a[]="%$q%";} if(in_array($j,JENIS,true)){$w[]='k.jenis=?';$a[]=$j;} if(in_array($s,STATUS,true)){$w[]='k.status=?';$a[]=$s;}
 if($d1!==''){$w[]='k.tgl_mulai>=?';$a[]=$d1;} if($d2!==''){$w[]='k.tgl_mulai<=?';$a[]=$d2;}
 $st=db()->prepare("SELECT k.*,(SELECT COUNT(*) FROM mon_dokumen d WHERE d.kegiatan_id=k.id) ndok FROM mon_kegiatan k WHERE ".implode(' AND ',$w)." ORDER BY k.tgl_mulai DESC,k.id DESC"); $st->execute($a); return $st->fetchAll(); }
// Unit uji white box 1: validasi & simpan upload (V(G)=6)
function simpan_upload($f,$kid,$jenis){
 if(!isset($f['error'])||$f['error']!==UPLOAD_ERR_OK) return 'Upload gagal atau tidak ada file.';
 if($f['size']>5*1024*1024) return 'Ukuran file maksimal 5 MB.';
 $ext=strtolower(pathinfo($f['name'],PATHINFO_EXTENSION));
 if(!in_array($ext,['pdf','doc','docx','jpg','jpeg','png'],true)) return 'Tipe file tidak diizinkan.';
 if($jenis==='Foto'&&!in_array($ext,['jpg','jpeg','png'],true)) return 'Foto harus berformat JPG/PNG.';
 $nama=bin2hex(random_bytes(12)).'.'.$ext;
 if(!move_uploaded_file($f['tmp_name'],__DIR__.'/uploads/'.$nama)) return 'Gagal menyimpan file di server.';
 db()->prepare("INSERT INTO mon_dokumen(kegiatan_id,jenis,nama_asli,file,ukuran) VALUES(?,?,?,?,?)")->execute([$kid,$jenis,mb_substr(basename($f['name']),0,190),$nama,(int)$f['size']]); return null; }
// Unit uji white box 2: ubah progres (V(G)=6)
function ubah_progres($k,$p,$cat){
 if($p<0||$p>100) return 'Progres harus 0-100.';
 $st=$k['status']; if($p===100) $st='Selesai'; elseif($p>0&&$st==='Direncanakan') $st='Berjalan';
 db()->prepare("UPDATE mon_kegiatan SET progres=?,status=? WHERE id=?")->execute([$p,$st,$k['id']]);
 db()->prepare("INSERT INTO mon_log(kegiatan_id,progres,catatan) VALUES(?,?,?)")->execute([$k['id'],$p,$cat]); return null; }
function pdf_table($title,$sub,$cols,$rows,$file){ $f=__DIR__.'/../shared/lib/fpdf.php'; if(!file_exists($f)) exit('FPDF belum terpasang di shared/lib.'); require $f;
 $t=fn($s)=>(string)iconv('UTF-8','windows-1252//TRANSLIT//IGNORE',preg_replace('/\s+/',' ',(string)$s));
 $p=new FPDF('L','mm','A4'); $p->SetMargins(10,10,10); $p->SetAutoPageBreak(false); $p->AddPage();
 $head=function() use($p,$cols){ $p->SetFont('Arial','B',9); $p->SetFillColor(220,230,250); foreach($cols as $c) $p->Cell($c[1],8,$c[0],1,0,'L',true); $p->Ln(); $p->SetFont('Arial','',8); };
 $lines=function($w,$txt) use($p){ $n=1;$cur=''; foreach(explode(' ',$txt) as $word){ $try=$cur===''?$word:$cur.' '.$word; if($p->GetStringWidth($try)>$w-3&&$cur!==''){$n++;$cur=$word;}else $cur=$try; } return $n+(int)floor($p->GetStringWidth($cur)/max(1,$w-3)); };
 $p->SetFont('Arial','B',14); $p->Cell(0,10,$t($title),0,1,'C'); $p->SetFont('Arial','',8); $p->Cell(0,5,$t($sub),0,1,'C'); $p->Ln(2); $head();
 foreach($rows as $r){ $cells=array_map($t,$r); $n=1; foreach($cells as $i=>$c) $n=max($n,$lines($cols[$i][1],$c)); $h=$n*5+2;
  if($p->GetY()+$h>195){ $p->AddPage(); $head(); } $x=$p->GetX(); $y=$p->GetY();
  foreach($cells as $i=>$c){ $w=$cols[$i][1]; $p->Rect($x,$y,$w,$h); $p->SetXY($x,$y+1); $p->MultiCell($w,5,$c,0,'L'); $x+=$w; $p->SetXY($x,$y); } $p->SetXY(10,$y+$h); }
 $p->Output('I',$file); exit; }
