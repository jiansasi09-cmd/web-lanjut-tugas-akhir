<?php require 'inc.php'; require_login();
$nb=db()->query("SELECT COUNT(*) FROM inv_barang")->fetchColumn(); $nc=db()->query("SELECT COUNT(*) FROM inv_cabang")->fetchColumn();
$ht=db()->query("SELECT COUNT(*) FROM inv_transaksi WHERE DATE(created_at)=CURDATE()")->fetchColumn();
$title='Inventori & Gudang'; $nav=nav(); include '../shared/layout/header.php'; ?>
<h2>Dashboard</h2>
<div class="grid"><div class="card"><small>Jenis Barang</small><h1><?=$nb?></h1></div><div class="card"><small>Cabang</small><h1><?=$nc?></h1></div>
<div class="card"><small>Transaksi Hari Ini</small><h1><?=$ht?></h1></div><div class="card"><small>Stok di Bawah Minimum</small><h1 id="jml">0</h1></div></div>
<div class="card"><h3>Peringatan Stok Minimum (real-time)</h3><div class="table-wrap"><table><tr><th>Cabang</th><th>Barang</th><th>Stok</th></tr><tbody id="kr"></tbody></table></div></div>
<script>
const esc=s=>String(s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
let seen=null;
poll('api.php?aksi=kritis',8000,d=>{
 document.getElementById('jml').textContent=d.length;
 document.getElementById('kr').innerHTML=d.map(r=>`<tr><td>${esc(r.cabang)}</td><td>${esc(r.nama)}</td><td><span class="badge bad">${r.qty} ${esc(r.satuan)} (min ${r.stok_min})</span></td></tr>`).join('')||'<tr><td colspan="3">Semua stok aman</td></tr>';
 const k=d.map(r=>r.cid+'-'+r.bid);
 if(seen===null){ if(d.length) toast('Peringatan: '+d.length+' barang di bawah stok minimum'); }
 else d.filter(r=>!seen.includes(r.cid+'-'+r.bid)).forEach(r=>toast('Stok menipis: '+r.nama+' ('+r.cabang+')'));
 seen=k; });
</script>
<?php include '../shared/layout/footer.php';
