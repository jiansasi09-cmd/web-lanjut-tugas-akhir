<?php require 'inc.php'; require_login(); $sc=scope(); $cab=$sc?:($_GET['cabang']??'all');
$title='Inventori & Gudang'; $nav=nav(); include '../shared/layout/header.php'; ?>
<div class="card"><h2>Monitoring Stok</h2>
<?php if(!$sc): ?><form method="get"><select name="cabang" onchange="this.form.submit()"><?php opts('inv_cabang',$cab,true); ?></select></form><?php else: echo "<p>Cabang Anda: sesuai akun</p>"; endif; ?>
<div class="table-wrap"><table><tr><th>Cabang</th><th>Kode</th><th>Barang</th><th>Stok</th><th>Status</th></tr><tbody id="tb"></tbody></table></div>
<small>Diperbarui otomatis tiap 8 detik.</small></div>
<script>
const esc=s=>String(s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
poll('api.php?aksi=stok&cabang=<?=e($cab)?>',8000,d=>{document.getElementById('tb').innerHTML=d.map(r=>{const low=+r.qty<=+r.stok_min;
 return `<tr><td>${esc(r.cabang)}</td><td>${esc(r.kode)}</td><td>${esc(r.nama)}</td><td>${r.qty} ${esc(r.satuan)}</td><td><span class="badge ${low?'bad':'ok'}">${low?'Menipis':'Aman'}</span></td></tr>`}).join('');});
</script>
<?php include '../shared/layout/footer.php';
