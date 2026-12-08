// Notifikasi toast sederhana: toast('Pesan')
function toast(msg){const t=document.createElement('div');t.className='toast';t.textContent=msg;document.body.appendChild(t);setTimeout(()=>t.remove(),4000);}
// Polling JSON tiap N detik: poll('api.php',5000,data=>{...})
function poll(url,ms,cb){const run=()=>fetch(url,{credentials:'same-origin'}).then(r=>r.ok?r.json():[]).then(cb).catch(()=>{});run();setInterval(run,ms);}
// Konfirmasi hapus: <a data-confirm="Yakin?">
document.addEventListener('click',e=>{const a=e.target.closest('[data-confirm]');if(a&&!confirm(a.dataset.confirm))e.preventDefault();});
